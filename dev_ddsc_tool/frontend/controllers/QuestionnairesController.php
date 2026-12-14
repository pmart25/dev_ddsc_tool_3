<?php

namespace frontend\controllers;

use common\models\AnswerField;
use common\models\QuestionnaireCategory;
use frontend\components\QuestionnairesTable;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\filters\VerbFilter;
use common\models\Company;
use common\models\gii\Industries;
use common\models\User;
use common\models\Questionnaire;
use common\models\Question;
use common\models\gii\QuestionnairesHasIndustries;
use common\models\gii\QuestionnaireCategories;
use common\models\gii\QuestionnairesHasUsers;
use frontend\models\AjaxCalls;
use frontend\models\SourceMessage;
use frontend\models\Message;
use Dompdf\Options;
use Dompdf\Dompdf;
use yii\web\UploadedFile;
use common\models\UploadCompanyPdf;
use yii\helpers\VarDumper;
use common\models\Answer;

/**
 * QuestionnairesController implements the CRUD actions for Questionnaire model.
 */
class QuestionnairesController extends Controller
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
                    'assign-user' => ['POST'],
                    'delete' => ['POST'],
                    'get-related-questionnaires' => ['POST']
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'script'],
                        'roles' => ['listQuestionnaire'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['view', 'download', 'from-template', 'debug'],
                        'roles' => ['viewQuestionnaire'],
                    ],
					[
                        'allow' => true,
                        'actions' => ['help'],
                        'roles' => ['helpQuestionnaire'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'duplicate'],
                        'roles' => ['createQuestionnaire'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['update'],
                        'roles' => ['updateQuestionnaire'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['assign-user'],
                        'roles' => ['assignQuestionnaire']
                    ],
                    [
                        'allow' => true,
                        'actions' => ['delete'],
                        'roles' => ['deleteQuestionnaire'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['get-related-questionnaires'],
                        'roles' => ['createQuestionnaire', 'updateQuestionnaire']
                    ],
                    [
                        'allow' => true,
                        'actions' => ['customer-view', 'reset-customer-view'],
                        'roles' => ['changeIdentity'],
                    ],
                ],
            ],
        ];
    }


    
    public function beforeAction($action) {
        
        if (Yii::$app->user->id){
            Yii::$app->language =  User::getLanguage(Yii::$app->user->id);
        } else {
            //or you may want to set lang session, this is just a sample
            
            Yii::$app->language = 'de';
        }
        return parent::beforeAction($action);
    }


    /**
     * Lists all Questionnaire models.
     *
     * @param int $category Filter list by category id
     *
     * @return mixed
     */
    public function actionIndex(int $category = 0)
    {

         //multilanguage support
         Yii::$app->language =  User::getLanguage(Yii::$app->user->id);

         
        // restricted admin setting sessions
        if (Yii::$app->user->can("restrictedadmin") && Yii::$app->session->get('companyID') )
            Yii::$app->session->set('companyId', Yii::$app->session->get('companyID'));
            
            // restricted admin must select company first
        if (Yii::$app->user->can("restrictedadmin") && !Yii::$app->session->get('companyId') ) {
            
            Yii::$app->session->setFlash('error', Yii::t('app', 'Bitte wählen Sie zuerst ein Unternehmen aus. Sonst wissen wir ja nicht, was für Daten wir anzeigen sollen...'));
            return $this->goBack();
        }

        // Check if category exists
        $categoryModel = null;
        if ($category > 0 && !$categoryModel = QuestionnaireCategory::findOne(['id' => $category])) {
            return $this->redirect([ 'index' ]);
        }

        if ($category > 0) {
            // Activate menu item; $this->id refers to the controller name
            Yii::$app->navigation->setActive($this->id . (string)$category);
        } else {
            // Activate menu item
            Yii::$app->navigation->setActive($this->id);
        }

        // Get data for table
        $searchModel = new QuestionnairesTable();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $category);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
            'categoryModel' => $categoryModel,
            'modelFile' => new UploadCompanyPdf,
        ]);
    }

    /**
     * Displays a single Questionnaire model.
     * @param integer $id
     * @return mixed
     */
    public function actionView(int $id)
    {
        
         //multilanguage support
         Yii::$app->language =  User::getLanguage(Yii::$app->user->id);
        
        // Load questionnaire
        if (!$questionnaireModel = Questionnaire::findById($id)) {
            return $this->goHome();
        }
        
        if (Yii::$app->user->can("restrictedadmin") && Yii::$app->session->get('companyID') )
            Yii::$app->session->set('companyId', Yii::$app->session->get('companyID'));

        if ( Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId'))    
        Yii::$app->session->set('companyId', Yii::$app->session->get('companyID'));


        // Validate permission
        if (!$this->validateViewPermission($questionnaireModel)) {
            // Nope, send him away
            Yii::$app->session->setFlash('error', Yii::t('app', 'Sie wurden diesem Fragebogen nicht zugewiesen.'));
            return $this->goBack();
        }

        // Redirect to view for company-switched admins
        if (!Yii::$app->session->get('companyId')) {
            return $this->redirect([ 'update', 'id' => $id ]);
        }

        // Set videos and files
        $videos = $questionnaireModel->questionnaireVideos;
        $files = $questionnaireModel->files;

        // Get data from template questionnaire
        if ($questionnaireModel->template_id) {
            $questionnaireTemplate = Questionnaire::findTemplateById($questionnaireModel->template_id);
			
			if ($questionnaireTemplate)
            {
                // Load template data into questionnaire for output
                $questionnaireModel->questionnaire_category_id = $questionnaireTemplate->questionnaire_category_id;

                // if this questionnaire is derived from Template
                if ($questionnaireModel->introduction == '')
                    $questionnaireModel->introduction = $questionnaireTemplate->introduction;

                $videos = array_merge($questionnaireTemplate->questionnaireVideos, $videos);
                $files = array_merge($questionnaireTemplate->files, $files);
            }
        }
        // Active navigation item
        Yii::$app->navigation->setActive($this->id . (string)$questionnaireModel->questionnaire_category_id);
        
    

        return $this->render('view', [
            'questionnaireModel' => $questionnaireModel,
            'questions' => ($questionnaireModel->template_id) ?
                Question::findQuestionsByQuestionnaireId2($questionnaireModel->template_id, $questionnaireModel->id) :
                Question::findQuestionsByQuestionnaireId2($questionnaireModel->id, $questionnaireModel->id),
            'videos' => $videos,
            'files' => $files
        ]);
    }


 
    /**
     * Exports the Questionnaire as PDF
     * @param integer $id
     * @return mixed bla
     */
    public function actionDownload(int $id)
    {
        $this->layout = false;

        // Load questionnaire
        if (!$questionnaireModel = Questionnaire::findById($id)) {
            return $this->goHome();
        }

        // Check if user is authorized by previous checks
        if (!$this->validateViewPermission($questionnaireModel)) {
            // Nope, send him home
            Yii::$app->session->setFlash('error', Yii::t('app', 'Sie wurden diesem Fragebogen nicht zugewiesen.'));
            return $this->goHome();
        }

        // Load questions
        if ($questionnaireModel->template_id) {
            $questions = Question::findQuestionsByQuestionnaireId(
                $questionnaireModel->template_id,
                $questionnaireModel->id
            );
        } else {
            $questions = Question::findQuestionsByQuestionnaireId(
                $questionnaireModel->id,
                $questionnaireModel->id
            );
        }

        // Check if there are any questions
        if (empty($questions)) {
            return $this->goHome();
        }

        // Render pdf layout
        $view = $this->render('viewPdf', [
            'user' => User::findIdentity(Yii::$app->user->id),
            'company' => Company::findIdentity((int)Yii::$app->session->get('companyId')),
            'questionnaireModel' => $questionnaireModel,
            'questions' => $questions
        ]);

        // Create pdf object
        $pdf = new Dompdf();

        // Load pdf layout into pdf object
        $pdf->loadHtml($view);

        // Setup pdf
        $pdf->setPaper('A4');
        $pdf->setOptions(new Options([
            'isRemoteEnabled' => true,
            'isHtml5ParserEnabled' => true
        ]));

        // Render the HTML as PDF
        $pdf->render();
        $pdf->stream($questionnaireModel->title);

        exit;
    }

    /**
     * Creates a new Questionnaire model.
     * If creation is successful, the browser will be redirected to the 'update' page.
     * @return mixed
     * @throws \yii\db\Exception
     */
    public function actionCreate()
    {
        $questionnaireModel = new Questionnaire();

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            
            if ($questionnaireModel->load(Yii::$app->request->post())) {

                $questionnaireModel->saveFiles = ArrayHelper::getValue($post, 'saveFile');
                
                if (isset($post['Questionnaire']['saveIndustries']))
                    $questionnaireModel->saveIndustries = $post['Questionnaire']['saveIndustries'];
                
                if (isset($post['Questionnaire']['saveVideos']))
                    $questionnaireModel->saveVideos = $post['Questionnaire']['saveVideos'];
                    
                if ($questionnaireModel->save()) {
                    return $this->redirect(['update', 'id' => $questionnaireModel->id]);
                }else{
                    return AjaxCalls::returnError($questionnaireModel->errors);
                }

            } else {
                return AjaxCalls::returnError($questionnaireModel->errors);
            }
        }

        // Get questionnaire categories for form
        $questionnaireCategories = QuestionnaireCategories::find()->orderBy(['sort' => SORT_ASC])->asArray()->all();
        $questionnaireCategories = ArrayHelper::map($questionnaireCategories, 'id', 'title');
        
        // Get questionnaire Industries for form
        $questionnaireIndustries = Industries::find()->orderBy(['name' => SORT_ASC])->asArray()->all();
        $questionnaireIndustries = ArrayHelper::map($questionnaireIndustries, 'id', 'name');

        // Active navigation item
        Yii::$app->navigation->setActive($this->id);

        return $this->render('create', [
            'questionnaireModel' => $questionnaireModel,
            'questionnaireCategories' => $questionnaireCategories,
            'questionnaireIndustries' => $questionnaireIndustries
        ]);
    }

    /**
     * Updates an existing Questionnaire model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate(int $id)
    {

         //multilanguage support
         Yii::$app->language =  User::getLanguage(Yii::$app->user->id);
         
        if (!$questionnaireModel = Questionnaire::findById($id)) {
            return $this->redirect([ 'index' ]);
        }

        // Switch admin automatically into user view when accessing a template-based questionnaire
        if ($questionnaireModel->template_id) {
            Yii::$app->session->set('companyId', $questionnaireModel->company_id);
        }

        // Redirect to view for company-switched admins
        if (Yii::$app->session->get('companyId')) {
            return $this->redirect([ 'view', 'id' => $id ]);
        }



        $translationCategoryTitle = SourceMessage::getTranslationCategory( $id, "questionnaire", "title" );
        $translationCategoryIntroduction = SourceMessage::getTranslationCategory( $id, "questionnaire", "introduction" );

        //$sourceMessageTitle = SourceMessage::findMessage ($questionnaireModel->title);
        $sourceMessageTitle = SourceMessage::find()->where([ "category" => $translationCategoryTitle])->one();
        if (isset($sourceMessageTitle)) {
            $messageTitleModel = Message::findIdentity($sourceMessageTitle->id);
            } else {
                $sourceMessageTitle = new SourceMessage;
                $sourceMessageTitle->category = $translationCategoryTitle;
                $sourceMessageTitle->message = "";
                $messageTitleModel = new Message;
                $messageTitleModel->translation = "";
            } 




        //$sourceMessageIntroduction = SourceMessage::findMessage ($questionnaireModel->introduction);

        $sourceMessageIntroduction = SourceMessage::find()->where([ "category" => $translationCategoryIntroduction])->one();
        if (isset($sourceMessageIntroduction)) {
            $messageIntroductionModel = Message::findIdentity($sourceMessageIntroduction->id);
       
            } else {
                $sourceMessageIntroduction = new SourceMessage;
                $sourceMessageIntroduction->category = $translationCategoryIntroduction;
                $sourceMessageIntroduction->message = "";
                $messageIntroductionModel = new Message;
                $messageIntroductionModel->translation = "";
            }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
         

            //$messageTitleModel->load($post);
            //$messageIntroductionModel->load($post);
            if ($questionnaireModel->load($post)) {
                // Load files from post
                $questionnaireModel->saveFiles = ArrayHelper::getValue($post, 'saveFile');

                
                if (isset($post['Questionnaire']['title'])) {

                    $sourceMessageTitle->message = $post['Questionnaire']['title'];
                    $sourceMessageTitle->save();
                }

                if (isset($post['Questionnaire']['introduction'])) {
                    $sourceMessageIntroduction->message = $post['Questionnaire']['introduction'];
                    $sourceMessageIntroduction->save();
                }

                if (isset($post['Questionnaire']['saveIndustries']))
                    $questionnaireModel->saveIndustries = $post['Questionnaire']['saveIndustries'];


 

                if (isset($post['Questionnaire']['saveVideos']))
                    $questionnaireModel->saveVideos = $post['Questionnaire']['saveVideos'];
                
                 
                if (isset($_POST['Message'][1]['translation'])){

                //title
                    $sourceMessageTitle = SourceMessage::find()->where([ "category" => $translationCategoryTitle])->one();
                    $messageTitleModel->id = $sourceMessageTitle->id;
                    $messageTitleModel->translation = $post['Message'][1]['translation']; 
                    $messageTitleModel->language = "en"; 
                    $messageTitleModel->save();
                 } 
               
               
                if (isset($_POST['Message'][2]['translation'])){

                // introduction
                    $sourceMessageIntroduction = SourceMessage::find()->where([ "category" => $translationCategoryIntroduction])->one();
                    $messageIntroductionModel->id = $sourceMessageIntroduction->id;
                    $messageIntroductionModel->translation = $post['Message'][2]['translation']; 
                    $messageIntroductionModel->language = "en";   
                    $messageIntroductionModel->save();
                  } 
                    
                
                if (!$questionnaireModel->save() ) {
                    return AjaxCalls::returnError($questionnaireModel->errors);
                } else {
                    return AjaxCalls::returnMessage(
                        Yii::t('app', "Der Eintrag wurde erfolgreich gespeichert"),
                        Yii::t('app', "Update erfolgreich")
                    );
                }
            }


     

        }

		// Special Questionnaire if it is created by Admin from any Template. Then get questions by Temp Id
        if ($questionnaireModel->template_id != '' && $questionnaireModel->questionnaire_category_id == ''
		    && $questionnaireModel->company_id == '' && Yii::$app->user->can("createQuestion")) {
                
            $questionnaireID = $questionnaireModel->template_id;
        }else{
            
            $questionnaireID = $questionnaireModel->id;
        }

        // Get questionnaire categories for form
        $questionnaireCategories = QuestionnaireCategories::find()->orderBy(['sort' => SORT_ASC])->asArray()->all();
        $questionnaireCategories = ArrayHelper::map($questionnaireCategories, 'id', 'title');
        
        // Get questionnaire Industries for form
        $questionnaireIndustries = Industries::find()->orderBy(['name' => SORT_ASC])->asArray()->all();
        $questionnaireIndustries = ArrayHelper::map($questionnaireIndustries, 'id', 'name');

        $industries = array();
        if (isset($questionnaireModel->industries))
        {
            foreach ($questionnaireModel->industries as $industry){
                $industries[] = $industry->id;
            }
        }

        //Yii::info("calling findQuestionsByQuestionnaireId inside update: questionnaireID: ".$questionnaireID."   -- questionnaireMode->id: ".$questionnaireModel->id);
        Question::findQuestionsByQuestionnaireId2($questionnaireID, $questionnaireModel->id);

        // Active navigation item
        Yii::$app->navigation->setActive($this->id . (string)$questionnaireModel->questionnaire_category_id);

     
        return $this->render('update', [
            'questionnaireModel' => $questionnaireModel,
            'messageTitleModel' => $messageTitleModel,
            'messageIntroductionModel' => $messageIntroductionModel,
            'questions' => Question::findQuestionsByQuestionnaireId2($questionnaireID, $questionnaireModel->id),
            'videos' => $questionnaireModel->questionnaireVideos,
            'files' => $questionnaireModel->files,
            'industries' => $industries,
            'questionnaireCategories' => $questionnaireCategories,
            'questionnaireIndustries' => $questionnaireIndustries
        ]);
    }

    /**
     * Duplicates an existing Questionnaire model with dependencies.
     *
     * @param integer $id
     * @return mixed
     * @throws \yii\db\Exception
     */
    public function actionDuplicate(int $id)
    {
        if (!$questionnaireModel = Questionnaire::findById($id)) {
            return $this->redirect([ 'index' ]);
        }

        if ($duplicate = $questionnaireModel->duplicate()) {
            return $this->redirect(['update', 'id' => $duplicate->id]);
        } else {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Es ist ein Fehler aufgetreten.'));
            return $this->redirect(['index']);
        }
    }

    /**
     * Show form and assign user to questionnaire on post
     *
     * @param int $id Questionnaire id
     *
     * @return string
     * @throws \Throwable
     */
    public function actionAssignUser(int $id) : string
    {
        $this->layout = false;
        $post = Yii::$app->request->post();

        // Get questionnaire
        if (!$questionnaireModel = Questionnaire::findById($id)) {
            return AjaxCalls::returnError(Yii::t('app', 'Der Fragebogen wurde nicht gefunden.'));
        }

        // Check if user is authorized by previous checks
        if (!$this->validateViewPermission($questionnaireModel)) {
            // Nope, send him home
            Yii::$app->session->setFlash('error', Yii::t('app', 'Sie wurden diesem Fragebogen nicht zugewiesen.'));
            return $this->goHome();
        }

        // Get current users company
        if (!$companyId = Yii::$app->session->get('companyId')) {
            return AjaxCalls::returnError(Yii::t('app', 'Wir konnten Ihr Unternehmen nicht finden.'));
        }

        // Find questionnaire assignment
        if (!$assignmentModel = Questionnaire::findQuestionnaireAssignmentByCompanyId($id, $companyId)) {
            $assignmentModel = new QuestionnairesHasUsers();
        }

        // Find assign-able users
        if (!$assignableUsers = User::findUsersByCompanyId($companyId)) {
            return AjaxCalls::returnError(Yii::t('app', 'Wir konnten keine zuweisbaren Mitarbeiter finden.'));
        }

        // Prepare assign-able users array for input
        $assignableUsersPrepared = [];
        $assignableUsersPrepared[-1] = Yii::t('app', "Zuweisen löschen");
        foreach ($assignableUsers as $assignableUser) {
            $assignableUsersPrepared[$assignableUser->id] = $assignableUser->getDecryptedFirstname()
                                                            . ' '
                                                            . $assignableUser->getDecryptedLastname();
        }

        // Save
        if (ArrayHelper::getValue($post, 'save') == 1) {
            // Delete old assignments
            Questionnaire::deleteQuestionnaireAssignments($questionnaireModel->id, $companyId);

            // Create new assignments
            $assignmentModel = new QuestionnairesHasUsers();

            // Load data
            if ($assignmentModel->load($post) && $assignmentModel->users_id > 0) {
                // Check if this user can assign the submitted user
                if (!ArrayHelper::getValue($assignableUsersPrepared, $assignmentModel->users_id)) {
                    return AjaxCalls::returnError(Yii::t(
                        'app',
                        'Sie haben nicht Berechtigung, diesen Benutzer zuzuweisen.'
                    ));
                }

                // Make date field database conform
                try {
                    if (!empty($assignmentModel->due_date)) {
                        $assignmentModel->due_date = Yii::$app->formatter->asDate(
                            $assignmentModel->due_date,
                            'php:Y-m-d'
                        );
                    }
                } catch (\Exception $e) {
                    Yii::error($e->getMessage());
                    return AjaxCalls::returnError(
                        Yii::t('app', 'Das Fälligkeitsdatum ist ungültig.')
                    );
                }

                // Ensure relation type and questionnaire
                $assignmentModel->relation_type = Questionnaire::ASSIGNMENT_TYPE_EDITOR;
                $assignmentModel->questionnaires_id = $questionnaireModel->id;

                // Try to save the assignment
                try {
                    if (!$assignmentModel->save()) {
                        return AjaxCalls::returnError($assignmentModel->getErrorSummary(true));
                    }
					
					// Send invitation mail
                    if (!Questionnaire::sendAssignMail($assignmentModel, $questionnaireModel)) {
                        return AjaxCalls::returnError(Yii::t('app', 'E-Mail kann nicht an diesen zugewiesenen Benutzer gesendet werden.'));
                    }
					
                } catch (\Exception $e) {
                    Yii::error("Error while saving assignment. The error was: {$e->getMessage()}");
                    return AjaxCalls::returnError(Yii::t('app', 'Es ist ein Fehler aufgetreten'));
                }

                // Yep, saving was successful
                return AjaxCalls::RESPONSE_SUCCESS;
            }
        }

        // Format date for output
        if ($assignmentModel->due_date) {
            $assignmentModel->due_date = Yii::$app->formatter->asDate($assignmentModel->due_date);
        }

        return $this->renderAjax('assignUser', [
            'questionnaireModel' => $questionnaireModel,
            'assignmentModel' => $assignmentModel,
            'assignableUsers' => $assignableUsersPrepared
        ]);
    }

    /**
     * Create or update company-own questionnaire
     *
     * @param int $id Questionnaire id when updating an existing
     * @param int $tid Template id when creating a new questionnaire
     * @return string|\yii\web\Response
     * @throws \yii\db\Exception
     */
    public function actionFromTemplate(int $id = 0, int $tid = 0)
    {
        $this->layout = false;
        if (Yii::$app->session->get('companyId')) {
            $companyId = (int)Yii::$app->session->get('companyId');
        }else {
            $companyId = null;
        }
        $questionnaire = null;

        // Check if template exists
        if ($id > 0) {
            // Find the questionnaire
            $questionnaire = Questionnaire::findById($id);
        } elseif ($tid > 0) {
            // Find the template
            if (!$questionnaireTemplate = Questionnaire::findTemplateById($tid)) {
                // Nope, show error  message
                return AjaxCalls::returnError(Yii::t('app', 'Der angeforderte Fragebogen wurde nicht gefunden.'));
            }
			
			// status if set to Off when Admin create this questionnaire
            if ($companyId == null && Yii::$app->user->can('superadmin')) {
                $statusQ = Questionnaire::PUB_STATUS_DRAFT;
            }else{
                $statusQ = Questionnaire::PUB_STATUS_PUBLISHED;
            }

            // Create new questionnaire
            $questionnaire = new Questionnaire([
                'scenario' => Questionnaire::SCENARIO_FROM_TEMPLATE,
                'title' => $questionnaireTemplate->title,
                'company_id' => $companyId,
                'template_id' => $questionnaireTemplate->id,
				'complete_email' => $questionnaireTemplate->complete_email,
                'status' => $statusQ
            ]);
        }

        // Check if found questionnaire and company id matches
        if (!$questionnaire || $questionnaire->company_id !== $companyId) {
            return AjaxCalls::returnError(Yii::t('app', 'Der angeforderte Fragebogen wurde nicht gefunden.'));
        }

        // Check if is save request
        if (Yii::$app->request->isPost && $questionnaire->load(Yii::$app->request->post())) {
            // Try to save
            if (!$questionnaire->save()) {
                // Failed
                return AjaxCalls::returnError($questionnaire->getErrorSummary(true));
            }

            // Success, redirect to detail page
            return $this->redirect(['view', 'id' => $questionnaire->id]);
        }

        // Return form
        return $this->render('createFromTemplate', [
            'questionnaireModel' => $questionnaire
        ]);
    }

    /**
     * Deletes an existing Questionnaire model.
     *
     * @param integer $id
     * @return mixed
     * @throws \Throwable
     */
    public function actionDelete(int $id)
    {
        // Get questionnaire
        if (!$questionnaireModel = Questionnaire::findById($id)) {
            return $this->redirect([ 'index' ]);
        }

        // Check if user has the permission to archive this questionnaire
        $companyId = Yii::$app->session->get('companyId');
        if (!Yii::$app->user->can('updateQuestionnaire') && $questionnaireModel->company_id !== $companyId) {
            Yii::$app->session->addFlash(
                'error',
                Yii::t('app', 'Sie haben nicht die Berechtigung, diesen Fragebögen zu löschen.')
            );
            return $this->goBack();
        }

        // Try to save
        if (Questionnaire::archiveAll([ 'id' => $questionnaireModel->id ])) {
            // Check if questionnaire is template
            if ($questionnaireModel->is_template) {
                // Get all questionnaires of this template
                Questionnaire::archiveAll([ 'template_id' => $questionnaireModel->id ]);
            }

            // Succeeded
            return AjaxCalls::RESPONSE_SUCCESS;
        } else {
            // Build the error message
            $errorMessage = Yii::t('app', 'Es ist ein Fehler aufgetreten');
            if (ArrayHelper::getValue($questionnaireModel->getErrorSummary(true), 0)) {
                $errorMessage .= ': ' . ArrayHelper::getValue($questionnaireModel->getErrorSummary(true), 0);
            }

            // Show error message
            Yii::$app->session->addFlash('error', $errorMessage);

            // Go back
            return $this->goBack();
        }
    }

    /**
     * Start the customer view for the given company
     *
     * @param $companyId
     * @return \yii\web\Response
     */
    public function actionCustomerView($companyId)
    {
        Yii::$app->session->set('companyId', $companyId);
        Yii::$app->session->set('companyID', $companyId);

        // Save the referrer
        $referrer = Yii::$app->request->getReferrer();
        Yii::$app->session->set('customer-view-referrer', $referrer);

        return $this->redirect('index');
    }

    /**
     * End the customer view
     *
     * @return \yii\web\Response
     */
    public function actionResetCustomerView()
    {
        Yii::$app->session->remove('companyId');
        Yii::$app->session->remove('companyID');

        // Go back to the referrer from where the customer view was started
        $referrer = Yii::$app->session->get('customer-view-referrer');
        if (!empty($referrer)) {
            return $this->redirect($referrer);
        }

        return $this->redirect('/companies/index');
    }

    /**
     * Check if user is allowed to access view
     *
     * @param Questionnaire $questionnaireModel
     * @return bool
     */
    private function validateViewPermission(Questionnaire $questionnaireModel) : bool
    {
        Yii::info("calling validate View Permission");
        // Block templates for normal users
        if ($questionnaireModel->is_template && Yii::$app->session->get('companyId')) {
            return false;
        }

        // Check this questionnaire is not owned by another company
        if ($questionnaireModel->company_id !== null &&
            $questionnaireModel->company_id !== (int)Yii::$app->session->get('companyId')
        ) {
            return false;
        }

        // Ensure users can only access this questionnaire when they are assigned
        if (Yii::$app->user->can('user') &&
            !Questionnaire::isUserAssigned($questionnaireModel->id, Yii::$app->user->id)
        ) {
            return false;
        }

        // Check if answer/questionnaire rules are blocking this questionnaire
        if (Yii::$app->user->can('moderator') && !$questionnaireModel->isAvailableByAnswers2()) {
            return false;
        }

        return true;
    }
	
	    /**
     * User send email to the administrator for help
     * @return bool|string
     */
    public function actionHelp()
    {
        if($request = Yii::$app->request->post())
        {
            if (!array_key_exists('questionnaireID', $request)) {
                return $this->goBack();
            }
            // get user help text
            if (!array_key_exists('helpemail', $request) || $request['helpemail']=='') {
                return $this->goBack();
            }
			// get user telepehone
			$helpphone = NULL;
            if (array_key_exists('helpphone', $request) || $request['helpphone']!='') {
                $helpphone = $request['helpphone'];
            }
            // Load questionnaire
            if (!$questionnaireModel = Questionnaire::findById($request['questionnaireID'])) {
                return $this->goHome();
            }
            
            // Validate permission
            if (!$this->validateViewPermission($questionnaireModel)) {
                // Nope, send him away
                Yii::$app->session->setFlash('error', Yii::t('app', 'Sie wurden diesem Fragebogen nicht zugewiesen.'));
                return $this->goBack();
            }
            
            // Load company
            if (!$company = Company::findIdentity((int)Yii::$app->session->get('companyId'))) {
                // Nope, send him away
                Yii::$app->session->setFlash('error', Yii::t('app', 'Sie wurden diesem Fragebogen nicht zugewiesen.'));
                return $this->goHome();
            }
           
            // Load user
            if (!$user = User::findIdentity(Yii::$app->user->id)) {
                // Nope, send him away
                Yii::$app->session->setFlash('error', Yii::t('app', 'Sie wurden diesem Fragebogen nicht zugewiesen.'));
                return $this->goHome();
            }
            
            // Send help mail
            if (!Questionnaire::sendhelpMail($questionnaireModel, $request['helpemail'], $helpphone)) {
                Yii::$app->session->setFlash('error', Yii::t('app', 'Beim Versenden der E-Mail ist ein Fehler aufgetreten.'));
            }
            
                // view this questionnaire again
            Yii::$app->session->setFlash('success', 'Vielen Dank für Ihre Anfrage! Unser Beratungs-Team wird sich baldmöglichst darum kümmern.');
           return $this->redirect('/questionnaires/'.$questionnaireModel->id);
        
        }else{
            return $this->goHome();
        }
    }




    
     /**
     *  get all the answer by questionnaire id and company
     *
     * @param $question id
     * @return object
     */
    public static function getAnswersByQuestionnaireId($answerGroup, $questionnaire_id )
    {

 
          
                // Extract fields
                
                $answerFields = AnswerField::find()->where([ "answer_group_id" => $answerGroup->id, "archived" => "0"])->all();
                $hasAnswers = false;

            
        

                foreach ($answerFields as $key => $answerField) {

                    //check if it has a company -> then load answers, by company Id
                    //$answers = \yii\helpers\ArrayHelper::toArray($answerField->answers);
                    //$translationCategoryAnswerField = SourceMessage::getTranslationCategory( $question->id, "question", "answer_field_".$key );
                    //$answerField->title = Yii::t($translationCategoryAnswerField,  $answerField->title );

                    if(!empty($answerField->user_upload_info )) {
                        //$translationCategoryAnswerFieldUserUploadInfo = SourceMessage::getTranslationCategory( $question->id, "question", "user_upload_info_".$key );
                        //$answerField->user_upload_info = Yii::t($translationCategoryAnswerFieldUserUploadInfo,  $answerField->user_upload_info );
                    }
                
                    if( $answerField->archived == 0 )
                    {
                        $answerField = $answerField;
                    }

                

                if ( (int)Yii::$app->session->get('companyId') )
                {
                    
                    //echo "<p> company ID is present </p>";
                        
                        //check if answer has a answer from  this questionnaire and this company
                    
                        /*  old approach
                        $answers = Answer::find()
                        ->orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' => $questionnaire_id , 'company_id' => Yii::$app->session->get('companyId')])
                        //->orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' =>  $questionnaire_id , 'company_id' => NULL ])
                        ->asArray()->all();
                        */
                        

                        //check questionnaire 
                        //   if template_id not null

                        $questionnaireModel = Questionnaire::find()->where([ 'id' => $questionnaire_id])->one();
                        
                        //echo "<p> answer field id: ".$answerField->id."</p>";

                    if ( is_null($questionnaireModel->template_id)) {  //stand alone questionnaires
                        //echo "<p> inside no template id</p>";
                            $answers = Answer::find()
                            ->orWhere([ 'answer_field_id' => $answerField->id , 'company_id' => Yii::$app->session->get('companyId')])
                            ->asArray()->all();

                            
                    } else {                                          //derived questionnaires
                        //  echo "<p> inside with template id</p>";


                            $answers = Answer::find()
                            ->orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' => $questionnaire_id ,'company_id' => Yii::$app->session->get('companyId')])
                            ->asArray()->all();
                        
                    }

                    
                        
                        
                        if ( !$answers && !$hasAnswers )   //answers from default answers
                        {
                            //echo "<p> inside no answers</p>";
                            $answers = Answer::find()
                            ->orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' => $questionnaire_id , 'company_id' => Yii::$app->session->get('companyId')])
                            ->orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' => $questionnaire_id , 'company_id' => NULL])
                            ->all();

                        }
                        

                        //Yii::info(Answer::find()->where([ 'answer_field_id' => $answerField->id , 'company_id' => Yii::$app->session->get('companyId')])->createCommand()->getRawSql());
                        array_walk_recursive($answers, function ($item, $key) use (&$hasAnswers) {
                            if ($key === 'is_answered' && (int)$item === 1) {
                                $hasAnswers = true;
                            }
                        });   
                    //var_dump($answers);
                    foreach ($answers as $answer)
                    {
                        //echo "<p> answers id: ".$answer['id']." answers_field_id: ".$answer['answer_field_id']."  is_answered:".$answer['is_answered']." </p>"; 
                    }
                    
                } else {

                    //echo "<p> company ID is NOT present </p>";
                    $answers = [];
                }
                    

                
                


                    




                }


        $options = [ 'answerFields' => $answerFields, 'showDefaults' => !$hasAnswers, 'answers' => $answers, 'questionnaire_id' => $questionnaire_id ];

        return $options;

    }
     
   
}

