<?php

namespace frontend\controllers;

use Yii;
use yii\base\Exception;
use yii\data\ActiveDataProvider;
use yii\data\ArrayDataProvider;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use common\components\MailHelper;
use common\models\Company;
use common\models\User;
use common\models\UserSearch;
use common\models\ImportUsersForm;
use dosamigos\ckeditor\CKEditor;
use frontend\models\AjaxCalls;
use moonland\phpexcel\Excel;


/**
 * UsersController implements the CRUD actions for User model.
 */
class UsersController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'self-update' => ['POST'],
                    'delete' => ['POST'],
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index'],
                        'roles' => ['listUser'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['import', 'export'],
                        'roles' => ['createUser'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['newsletter'],
                        'roles' => ['sendNewsletter'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['download'],
                        'roles' => ['createUser'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['view', 'get-user-model-for-modal'],
                        'roles' => ['viewUser'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'invite', 'send-invitation', 'import-file-email'],
                        'roles' => ['createUser'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['update'],
                        'roles' => ['updateUser'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['self-update'],
                        'roles' => ['@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['delete', 'reactivate'],
                        'roles' => ['deleteUser'],
                    ],
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     * @throws \yii\web\BadRequestHttpException
     */
    public function beforeAction($action)
    {

        //multilanguage support
           Yii::$app->language =  User::getLanguage(Yii::$app->user->id);
        // Set active menu item
        Yii::$app->navigation->setActive($this->id);

        return parent::beforeAction($action);
    }

    /**
     * Lists all User models.
     * @return mixed
     */
    public function actionIndex()
    {

         //multilanguage support
         Yii::$app->language =  User::getLanguage(Yii::$app->user->id);
         
        // Predefine query
        $query = null;


        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $models1 = $searchModel->getDataExt();
      
    
        

        // Table contents based on role
        if (Yii::$app->user->can('superadmin') && !(( Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId'))) ) {
            // Superadmin can see all other superadmins (except himself) and admins
            Yii::info(" suder admin query called!");
            Yii::info(" changeIdentity: ".Yii::$app->user->can('changeIdentity'). " - getCompany: ".(int)Yii::$app->session->get('companyId'));
            $query = User::listQuerySuperadmin();
        } elseif (Yii::$app->user->can('moderator') || ((Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId'))) ) {
            // Moderator can see users of his companies
            Yii::info("moderator query called!");
            $query = User::listQueryModeratorCompanyUsers();
            
            //$companyId = Yii::$app->session->get('companyId');
            //$query = User::findUsersByCompanyId($companyId);
        } else {
            $companyId = Yii::$app->session->get('companyId');
            $query = User::findUsersByCompanyId($companyId);

        }

        //$companyId = Yii::$app->session->get('companyId');
        //$query = User::findUsersByCompanyId($companyId);


        if (empty($dataProvider)) {
            $dataProvider = new ArrayDataProvider([
                'allModels' => $query,
            
                'sort' => [
                    'attributes' => ['id', 'lastname', 'email'],
                ],
                'pagination' => [
                    'pageSize' => 10
                ]
            ]);

        }

        if (Yii::$app->session->get('companyId')) {
            $moderatorsNewsletter = User::listCompanyModeratorsWithNewsletter();
            $moderatorsNewsletter = ArrayHelper::map($moderatorsNewsletter, 'id', 'newsletter');
        }

        $assignableRoles = User::getAssignableRoles();
        $departments = ArrayHelper::map(User::getDepartments(), 'id', 'name');

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
            'userModel' => new User(['scenario' => User::SCENARIO_CREATE]),
            'userSearchModel' => new UserSearch,
            'assignableRoles' => $assignableRoles,
            'departments' => $departments,
            'moderatorsNewsletter' => isset($moderatorsNewsletter)?$moderatorsNewsletter:array(),
            'modelFile' => new ImportUsersForm()
        ]);
    }
    
    /**
     * User list file from Moderator to send in Email to Administrator
     * @return mixed
     */
    public function actionImportFileEmail()
    {
        $model = new ImportUsersForm();
        $model->scenario = ImportUsersForm::SCENARIO_IMPORT_FILE_EMAIL;
        
        // Set redirect target
        if (!empty(Yii::$app->request->referrer)) {
            $redirect = Yii::$app->request->referrer;
        } else {
            $redirect = Url::home();
        }
        
        // Get user
        if (!$user = User::findIdentity(Yii::$app->user->id)) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Der Benutzer wurde nicht gefunden.'));
            return $this->redirect($redirect);
        }
        
        
        // Get user
        if (!Yii::$app->session->get('companyId') || !$company = Company::findIdentity((int)Yii::$app->session->get('companyId'))) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Der Benutzer wurde nicht gefunden.'));
            return $this->redirect($redirect);
        }
        
        // Check permission
        if (!(Yii::$app->user->can('createUser'))) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Sie besitzen nicht Berechtigung.'));
            return $this->redirect($redirect);
        }
        
        if (!Yii::$app->request->isPost)
        {
            return $this->redirect($redirect);

        }

        // load the file and upload
        $model->file = UploadedFile::getInstance($model, 'file');

        if ($model->upload($company->id))
        {
            // Get the file and data

            $file = '../../uploads/user-import/' . $company->id . '.' . $model->file->extension;

        

            if (file_exists($file) && $user->sendUserlistMail($company, $model->file->extension))
            {
                // send Email to administrator with this info
                Yii::$app->session->setFlash('success', Yii::t('app', 'Vielen Dank, dass Sie uns eine Benutzerliste geschickt haben. Wir werden die Benutzer so schnell wie möglich hochladen.'));
            }
        }

        return $this->redirect($redirect);
    }
    
    
        /**
     * Export Users from Database into Excel file to user models.
     * @param int $id by $company id
     * @return mixed
     */
    public function actionExport(int $id)
    {
    		// This functionality is only for superadmin
        if (!Yii::$app->user->can('superadmin'))
            return $this->redirect(['questionnaires/index']);

        // get all the users under this company
        $allUsers = User::listCompanyAllUsersById($id);

        header('Content-disposition: attachment; filename=UsersList.xlsx');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Expires: 0');
        header('Cache-Control: no-cache');

        Excel::export(
            [
                'models' => $allUsers,
                'columns' => [
                    'id',
                    [
                        'attribute' => 'email',
                        'value' => static function (User $model) {
                            return $model->getDecryptedEmail();
                        },
                    ],
                    [
                        'attribute' => 'salutation',
                        'value' => static function (User $model) {
                            return User::SALUTATIONS[$model->salutation];
                        },
                    ],
                    [
                        'attribute' => 'firstname',
                        'value' => static function (User $model) {
                            return $model->getDecryptedFirstname();
                        },
                    ],
                    [
                        'attribute' => 'lastname',
                        'value' => static function (User $model) {
                            return $model->getDecryptedLastname();
                        },
                    ],
                    [
                        'attribute' => 'created_at',
                        'value' => static function (User $model) {
                            return $model->created_at;
                        },
                    ],
                    [
                        'attribute' => 'department_id',
                        'value' => static function (User $model) {
                            return $model->getDepartment()->one()?->name ?: '';
                        },
                    ],
                    [
                        'attribute' => 'executive',
                        'value' => static function (User $model) {
                            return $model->executive ? 'Ja' : 'Nein';
                        },
                    ],
                    [
                        'attribute' => 'position',
                        'value' => static function (User $model) {
                            return $model->position;
                        },
                    ],
                    [
                        'attribute' => 'newsletter',
                        'value' => static function (User $model) {
                            return $model->newsletter ? 'Ja' : 'Nein';
                        },
                    ],
                    'invitation_time',
                    [
                        'attribute' => 'role',
                        'value' => static function (User $model) {
                            return Yii::t('app', $model->getFirstRole()->description);
                        },
                    ],
                ],
            ]
        );
    }
    
    /**
     * Import Users from CSV or Excel file to user models.
     * @return mixed
     */
    public function actionImport()
    {
        // This functionality is only for superadmin
        if (!Yii::$app->user->can('superadmin'))
        {
            return $this->redirect(['questionnaires/index']);
        }
            
        // Predefine query
        $query = null;
        $usersSaved = [];
        $usersNotSaved = [];
        $model = new ImportUsersForm();
        $model->scenario = ImportUsersForm::SCENARIO_IMPORT;
        $companiesModel = new Company();
        // Get companies List for form
        $companies = Company::find()->orderBy(['name' => SORT_ASC])->asArray()->all();
        $companies = ArrayHelper::map($companies, 'id', 'name');


       
        if (Yii::$app->user->can('superadmin'))
        {
            if (Yii::$app->request->isPost)
            {
                $rows = Yii::$app->request->post();

               

                

                $companyID = $rows['Company']['id'];
                // get the company ID from the form post data and load that company from ID

               

                if (!$company = Company::findIdentity((int)$companyID))
                {
                 
                    return false;
                }

                // load the file and upload
                $model->file = UploadedFile::getInstance($model, 'file');
                $model->name = $rows['ImportUsersForm']['name'];
                $model->email = $rows['ImportUsersForm']['email'];

                if ($model->upload($company->id))
                {

                    //Yii::info("inside  upload list!");
                    // Get the file and data
                    $file = '../../uploads/user-import/'.$company->id.'.'.$model->file->extension;

                    if (file_exists($file))
                    {

                        //Yii::info("inside file exist!");
                        $rows = Excel::import($file, ['getOnlySheet' => 'Mitarbeiterliste']);

                        if (\is_array($rows) && !empty($rows))
                        {

                            //Yii::info("inside is array and not empty");
                            //Yii::info($rows);
                            foreach (\array_slice($rows, 1) as $index => $row)
                            {
                               
                                //Yii::info("inside rown number");

                                $rowNumber = $index + 2;

                                if (!isset($row['* Anrede'], $row['* Vorname'], $row['* Nachname'], $row['* Email-Adresse'], $row['* Rolle']))
                                {
                                    //Yii::info("problem is line!");
                                    $usersNotSaved[] = "Erforderliches Feld fehlt in Zeile {$rowNumber}";
                                    continue;
                                }

                                $salutation = $row['* Anrede'];
                                $firstName = $row['* Vorname'];
                                $lastName = $row['* Nachname'];
                                $email = $row['* Email-Adresse'];
                                $role = $row['* Rolle'];
                                $phone = $row['Telefon'];
                                $departmentId = $row['Abteilung'];
                                $executive = $row['Führungskraft'];
                                $position = $row['Position'];

                                //Yii::info("inside load salutation".$salutation." firt name: ".$firstName." last Name: ".$lastName." email:".$email." role: ".$role." phone: ".$phone."  depId: ".$departmentId." executive: ".$executive." postion: ".$position);

                                if (\in_array('', [$salutation, $firstName, $lastName, $email, $role], true))
                                {
                                    //Yii::info("inside error field");
                                    $usersNotSaved[] = "Erforderliches Feld fehlt in Zeile {$rowNumber}";
                                    continue;
                                }

                                $modelUser = new User();
                                $modelUser->scenario = User::SCENARIO_INVITE;

                                $data['User'] = [
                                    'salutation' => $salutation === 'Herr' ? 2 : 3,
                                    'firstname' => $firstName,
                                    'lastname' => $lastName,
                                    'email' => strtolower($email),
                                    'role' => strtolower($role),
                                    'phone' => (string)$phone,
                                    'department_id' => $departmentId,
                                    'executive' => $executive === 'Ja' ? 1 : 0,
                                    'position' => $position,
                                ];


                                if ($modelUser->load($data) && $modelUser->importInviteUser($company->id, $model))
                                {
                                    $usersSaved[] = "{$firstName} {$lastName} erfolgreich eingeladen<br>";
                                }
                                else
                                {
                                    $errors = $modelUser->getErrorSummary(true);
                                    $errorList = implode(', ', $errors);

                                    $usersNotSaved[] = "{$firstName} {$lastName} konnte nicht eingeladen werden: {$errorList}";
                                }
                            }
                        }
                    }
                    else
                    {
                        $usersNotSaved[] = 'Datei wurde nicht gefunden.';
                    }
                } else {

                    //echo "<p> problems with upload file</p>";
                    Yii::$app->session->setFlash('error', Yii::t('app', 'Problems with File.'));
                }



            }
            else
            {
                //echo "<p> Is not a post</p>";
                Yii::$app->session->setFlash('error', Yii::t('app', 'Is not a Post.'));
            }
        }
            
        return $this->render('_import', [
            'model' => $model,
            'companiesModel' => $companiesModel,
            'companies' => $companies,
            'usersNotSaved' => $usersNotSaved,
            'usersSaved' => $usersSaved,
        ]);
    }
    
    /**
     * @param $fullpath
     *
     * @return bool|string
     * @throws NotFoundHttpException
     */
    public function downloadFile($fullpath)
    {
        if(!empty($fullpath)){
            //header("Content-type:application/pdf"); //for pdf file
            //header('Content-Type:text/plain; charset=ISO-8859-15');
            //if you want to read text file using text/plain header
            header('Content-Disposition: attachment; filename="'.basename($fullpath).'"');
            header('Content-type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Length: ' . filesize($fullpath));
            header('Content-Transfer-Encoding: binary');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            readfile($fullpath);
            Yii::$app->end();
        }
    }
    
    /**
     *
     * @return bool|string
     * @throws NotFoundHttpException
     */
    public function actionDownload()
    {
        $path = "../../uploads/downloads/Vorlage-Mitarbeiter-Import.xlsx";
        $this->downloadFile($path);
    }
    
    /**
     * @param $idToUpdate
     *
     * @return bool|string
     * @throws NotFoundHttpException
     */
    public function actionGetUserModelForModal($idToUpdate)
    {
        if (!Yii::$app->request->isAjax) {
            return false;
        }

        $model = $this->findModel($idToUpdate);
        $model->scenario = User::SCENARIO_UPDATE;

        // Decrypt user data for display
        $model->email     = $model->getDecryptedEmail();
        $model->firstname = $model->getDecryptedFirstname();
        $model->lastname  = $model->getDecryptedLastname();
        $model->phone     = $model->getDecryptedPhone();

        // get user role
        $auth = Yii::$app->authManager;
        $roles = $auth->getRolesByUser($model->id);
        $userRole = reset($roles);
        if ($userRole) {
            $model->role = $userRole->name;
        }

        $assignableRoles = User::getAssignableRoles();
        $departments = ArrayHelper::map(User::getDepartments(), 'id', 'name');

        return $this->renderAjax("_form", [
            'model' => $model,
            'action' => '/users/update',
            'userFormTitle' => Yii::t('app', "Mitarbeiter bearbeiten"),
            'userFormSave' => Yii::t('app', "Änderungen speichern"),
            'assignableRoles' => $assignableRoles,
            'departments' => $departments
        ]);
    }

    /**
     * ajax call to invite user
     *
     * @return string|null
     * @throws \Exception
     * @throws \Throwable
     */
    public function actionInvite()
    {
        // Ensure ajax
        if (!Yii::$app->request->isAjax) {
            return null;
        }
        
        // Create new user model
        $model = new User();
        $model->scenario = User::SCENARIO_INVITE;

        if ($model->load(Yii::$app->request->post()) && $model->inviteUser()) {
            return AjaxCalls::returnMessage(
                Yii::t(
                    'users',
                    "Mitarbeiter {$model->getDecryptedEmail()} wurde erfolgreich eingeladen"
                ),
                Yii::t('app', "Mitarbeiter erfolgreich eingeladen")
            );
        } else {
            return AjaxCalls::returnError($model->getErrorSummary(true));
        }
    }

    /**
     * @param int $id
     * @return Response
     */
    public function actionSendInvitation(int $id) : Response
    {
        // Set redirect target
        if (!empty(Yii::$app->request->referrer)) {
            $redirect = Yii::$app->request->referrer;
        } else {
            $redirect = Url::home();
        }

        // Get user
        if (!$user = User::findIdentity($id)) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Der Benutzer wurde nicht gefunden.'));
            return $this->redirect($redirect);
        }

        // Check permission
        if (!(Yii::$app->user->can('admin') || $user->isSameCompany(Yii::$app->user->id))) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Sie besitzen nicht Berechtigung.'));
            return $this->redirect($redirect);
        }

        // Prepare user for invitation
        try {
            // Generate token if none is avilable
            if (empty($user->auth_key)) {
                $user->generateAuthKey();
            }

            // Reset user invitation time
            $user->invitation_time = date('Y-m-d H:i:s');

            // Save user changes
            if (!$user->save(false)) {
                Yii::$app->session->setFlash('error', Yii::t('app', 'Es ist ein Fehler aufgetreten.'));
                return $this->redirect($redirect);
            }
        } catch (\Exception $e) {
            Yii::error($e->getMessage());

            Yii::$app->session->setFlash('error', Yii::t('app', 'Es ist ein Fehler aufgetreten.'));
            return $this->redirect($redirect);
        }

        // Try to send the invitation mail
        if ($user->sendInvitationMail(Yii::$app->user->can('admin'))) {
            // Succeeded
            Yii::$app->session->setFlash('success', Yii::t('app', 'Die Einladung wurde erfolgreich gesendet.'));
        } else {
            // Failed
            Yii::$app->session->setFlash('error', Yii::t(
                'app',
                "Die Einladung konnte nicht an {0} gesendet werden.",
                [ $user->getDecryptedEmail() ]
            ));
        }

        return $this->redirect($redirect);
    }

    /**
     * Updates an existing User model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     * @throws Exception
     * @throws \yii\db\Exception
     * @throws \Exception
     */
    public function actionUpdate()
    {
        if (!Yii::$app->request->isAjax) {
            return false;
        }

        // Get post data
        $postData = Yii::$app->request->post();

        // Get user
        $model = User::findOne(ArrayHelper::getValue($postData, 'User.id'));

        // Ensure form scenario
        $model->scenario = User::SCENARIO_UPDATE;

        // Load post data into model
        if ($model->load(Yii::$app->request->post())) {
            // Validate post data
            if (!$model->validate()) {
                return AjaxCalls::returnError($model->getErrorSummary(true));
            }

            // Begin with transaction
            $transaction = Yii::$app->db->beginTransaction();

            // Encrypt user data
            $model->encryptUserData();

            // Save user data
            if (!$model->save(false)) {
                // Failed, roll back
                $transaction->rollBack();

                // Show error
                return AjaxCalls::returnError(Yii::t('app', 'Es ist ein Speicherfehler aufgetreten.'));
            }

            // Check if the user is allowed to assign this role
            if (!ArrayHelper::getValue(User::getAssignableRoles(), $model->role)) {
                // Failed, roll back
                $transaction->rollBack();

                // Show error
                return AjaxCalls::returnError(
                    Yii::t('app', 'Sie haben nicht die Berechtigung, diese Rolle zuzuweisen.')
                );
            }

            // Reset roles assignment
            if (!$model->resetRoles()) {
                // Failed, roll back
                $transaction->rollBack();

                // Show error
                return AjaxCalls::returnError(Yii::t('app', 'Es ist ein Speicherfehler aufgetreten.'));
            }

            // Assign new role
            if (!$model->assignRole($model->role)) {
                // Failed, roll back
                $transaction->rollBack();

                // Show error
                return AjaxCalls::returnError(Yii::t('app', 'Die ausgewählte Rolle konnte nicht zugeweisen werden.'));
            }

            // All updates were successful
            $transaction->commit();
            return AjaxCalls::RESPONSE_SUCCESS;
        }

        return AjaxCalls::returnError(Yii::t('app', 'Es ist ein Speicherfehler aufgetreten.'));
    }

    /**
     * Updates an existing User model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     * @throws Exception
     * @throws \Exception
     */
    public function actionSelfUpdate()
    {
        if (!Yii::$app->request->isAjax) {
            return false;
        }

        // Get post data
        $postData = Yii::$app->request->post();

        // Get user
        $model = User::findIdentity(Yii::$app->user->id);

        // Ensure form scenario
        $model->scenario = User::SCENARIO_SELF_UPDATE;

        // Load post data into model
        if ($model->load($postData)) {
            // Validate post data
            if (!$model->validate()) {
                return AjaxCalls::returnError($model->getErrorSummary(true));
            }

            // Encrypt user data
            $model->encryptUserData();

            // Set password
            if (!empty($model->password)) {
                $model->setPassword($model->password);
            }

            // Save user data
            if (!$model->save(false)) {
                // Show error
                return AjaxCalls::returnError(Yii::t('app', 'Es ist ein Speicherfehler aufgetreten.'));
            }

            // All updates were successful
            return AjaxCalls::RESPONSE_SUCCESS;
        }

        return AjaxCalls::returnError(Yii::t('app', 'Es ist ein Speicherfehler aufgetreten.'));
    }

    /**
     * Deletes an existing User model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function actionDelete()
    {
        if (!Yii::$app->request->isAjax) {
            return false;
        }

        Yii::$app->response->format = Response::FORMAT_JSON;

        // TODO: Refactor
        /*$deleted = $this->findModel(Yii::$app->request->post()["idToDelete"])->delete();
        return [
            "deleted" => $deleted
        ];*/
        
        // Change in User deletion and now set status to 0 only
        $model = $this->findModel(Yii::$app->request->post()["idToDelete"]);
        
        // check if already status is deleted then permanently delete this user data
        if ($model->status == 0)
        {
            // TODO: Refactor
            $deleted = $this->findModel(Yii::$app->request->post()["idToDelete"])->delete();
            return [
                "deleted" => $deleted
            ];
        }
        
        // If this is active user then change status to delete user
        $model->status = User::STATUS_DELETED;
        // Save user data
        if (!$model->save(false)) {
            // Show error
            return [
                "deleted" => false
            ];
        }
        // show success
        return [
            "deleted" => 1
        ];
        
        
    }

    public function actionReactivate()
    {
        if (!Yii::$app->request->isAjax) {
            return false;
        }

        Yii::$app->response->format = Response::FORMAT_JSON;

        $user = $this->findModel(Yii::$app->request->post()['idToDelete']);

        if ($user->status === User::STATUS_ACTIVE)
        {
            return [
                'reactivated' => false
            ];
        }

        $user->status = User::STATUS_ACTIVE;

        if (!$user->save(false)) {
            return [
                'reactivated' => false
            ];
        }

        return [
            'reactivated' => 1
        ];
    }

    /**
     * Finds the User model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return User the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = User::findOne(["id" => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
    
    /**
     * Newsletter for Moderators
     * @return mixed
     */
    public function actionNewsletter()
    {
        // Table contents based on role
        if (!Yii::$app->user->can('superadmin')) {
            // Superadmin only can send Newsletter to Mederators
            return $this->redirect(['site/index']);
        }
        $emailSubject = '';
        $emailBody = '';
        $SendTotal = 0;
        $moderatorsList = User::listModerator();
        $files = UploadedFile::getInstancesByName('files');
        
        if($request = Yii::$app->request->post())
        {
            if (!array_key_exists('newsletter-subject', $request) || $request['newsletter-subject']=='') {
                
                Yii::$app->session->setFlash('error', Yii::t('app', 'Bitte E-Mail-Betreff eingeben'));
                return $this->redirect(['users/newsletter']);
            }
            $emailSubject = $request['newsletter-subject'];
			
            if (!array_key_exists('newsletter-body', $request) || $request['newsletter-body']=='') {
                
                Yii::$app->session->setFlash('error', Yii::t('app', 'Bitte geben Sie Email body ein'));
                return $this->redirect(['users/newsletter']);
            }
            $emailBody = $request['newsletter-body'];
            
            if (array_key_exists('send-test', $request) && $request['send-test']==1) {
                
                if(User::sendModeratorNewsletterMail($emailSubject, $emailBody, attachments: $files)){
                    
                    Yii::$app->session->setFlash('success', Yii::t('app', 'Die Newsletter Test E-Mail wurde erfolgreich gesendet.'));
                }
                
            }
            
            if (array_key_exists('send-moderators', $request) && $request['send-moderators']==1) {
                foreach ($moderatorsList as $moderator){
                    
                    if(User::sendModeratorNewsletterMail($emailSubject, $emailBody, $moderator, $files)){
						$SendTotal++;
                    }
                }
                if($SendTotal > 0)
                    Yii::$app->session->setFlash('success', Yii::t('app', 'Die Newsletter wurde erfolgreich an '.$SendTotal.' moderators gesendet.'));
                    
            }
            
        }
        
        
        return $this->render('newsletter', [
            'moderatorsList' => $moderatorsList,
            'emailSubject' => $emailSubject,
            'emailBody' => $emailBody,
            
        ]);
    }
}
