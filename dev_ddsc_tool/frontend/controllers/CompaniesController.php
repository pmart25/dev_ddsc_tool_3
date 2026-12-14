<?php

namespace frontend\controllers;

use common\models\CompanySearch;
use common\models\User;
use frontend\models\AjaxCalls;
use Yii;
use common\models\Company;
use common\models\gii\Industries;
use common\models\gii\UsersHasCompanies;
use common\models\gii\CompaniesQuestionnairesFinish;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\filters\VerbFilter;
use mikehaertl\pdftk\XfdfFile;
use mikehaertl\pdftk\Pdf;
use yii\web\UploadedFile;
use common\models\UploadCompanyPdf;
use common\components\MindmapFile;
use common\components\HtmlFile;


/**
 * CompaniesController implements the CRUD actions for Company model.
 */
class CompaniesController extends Controller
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
                    'create' => ['POST'],
                    'update' => ['POST'],
                    'delete' => ['POST'],
                    'upload-pdf' => ['POST'],
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index'],
                        'roles' => ['listCompany'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['view', 'get-company-model-for-modal', 'get-company-mindmap', 'get-company-mindmap-debug', 'get-company-html'],
                        'roles' => ['viewCompany'],
                    ],
					[
                        'allow' => true,
                        'actions' => ['finish'],
                        'roles' => ['finishQuestionnaire'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['download-pdf', 'av-download'],
                        'roles' => ['finishQuestionnaire'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['upload-pdf'],
                        'roles' => ['listQuestionnaire'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'admin-av-download'],
                        'roles' => ['createCompany'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['update'],
                        'roles' => ['updateCompany'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['delete'],
                        'roles' => ['deleteCompany'],
                    ],
					[
                        'allow' => true,
                        'actions' => ['inactive'],
                        'roles' => ['inactiveCompany'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['activate'],
                        'roles' => ['inactiveCompany'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['assign'],
                        'roles' => ['assignCompany'],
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
        if (Yii::$app->user->id){
            Yii::$app->language =  User::getLanguage(Yii::$app->user->id);
        } else {
            //or you may want to set lang session, this is just a sample
            
            Yii::$app->language = 'de';
        }
        
        // Set active menu item
        Yii::$app->navigation->setActive($this->id);

        return parent::beforeAction($action);
    }

    /**
     * Lists all Company models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new CompanySearch();
        
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        
        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
            'industries' => ArrayHelper::map(Company::getIndustries(), 'id', 'name'),
            'departments' => ArrayHelper::map(User::getDepartments(), 'id', 'name'),
            'contactPerson' => new User(['scenario' => User::SCENARIO_INVITE_MODERATOR]),
            'companyModel' => new Company(),
			'modelFile' => new UploadCompanyPdf,
        ]);
    }
    /**
     * Upload user company Pdf file and also send Email to admin
     * @return mixed
     */
    public function actionUploadPdf()
    {
        $model = new UploadCompanyPdf;

        // Get user
        if (!$user = User::findIdentity(Yii::$app->user->id)) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Der Benutzer wurde nicht gefunden.'));
            return $this->goHome();
        }


        // Get user
        if (!Yii::$app->session->get('companyId') || !$company = Company::findIdentity((int)Yii::$app->session->get('companyId'))) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Der Benutzer wurde nicht gefunden.'));
            return $this->goHome();
        }

        if(Yii::$app->request->isPost)
        {
            // load the file and upload
            $model->file = UploadedFile::getInstance($model,'file');

            if ($model->upload($company->id))
            {
                // Get the file and data

                $file = '../../uploads/companies-pdf/users-uploads/'.$company->id.'.pdf';


               // if(file_exists($file) && $user->sendUserlistMail($company))
                if(file_exists($file))
                {
                    // send Email to administrator with this info
                    Yii::$app->session->setFlash('success', Yii::t('app', 'Vielen Dank, Sie haben den AV-Vertrag erfolgreich hochgeladen.'));
                }

                return $this->goHome();

            }else
                return $this->goHome();


        }


    }
    /**
     * Download PDF file.
     * @return mixed
     */
    public function actionDownloadPdf()
    {
        if (Yii::$app->session->get('companyId')) {
            $company = Company::findIdentity((int)Yii::$app->session->get('companyId'));
        }else{
            // Nope, send him home
            Yii::$app->session->setFlash('error', Yii::t('app', 'Firma ist nicht ausgew�hlt.'));
            return $this->goHome();
        }

        $origin = '../../uploads/companies-pdf/origin.pdf';
        $out_pdf = '../../uploads/companies-pdf/'.$company->id.'.pdf';

        $out_xfdf = '../../uploads/companies-pdf/d.xfdf';

        /**
         * create xfdf file
         */
        $xfdf = new XfdfFile([
            'Firma' => $company->name,
            'Stra#C3#9Fe, Hausnummer' => $company->street.' '.$company->street_number,
            'PLZ, Ort' => $company->zip_code.' '.$company->city,
            'Datum' => date('d.m.Y'),
            'Partei' => $company->name,
        ]);
        $xfdf->saveAs($out_xfdf);


        //$pdf = new Pdf($origin);
        $pdf = new Pdf($origin, [
            'command' => '/usr/bin/java -jar /usr/share/pdftk/pdftk.jar',
            'useExec' => true,
        ]);
        //$pdf->tempDir = '';

        /**
         * fills the form
         */
        $pdf->fillForm($out_xfdf)->needAppearances();

        /**
         * saves or throws an error
         */
        if (!$pdf->saveAs($out_pdf)) {
            $error = $pdf->getError();
            echo $error;
        }

        $this->downloadFile($out_pdf);
        return $this->goHome();


    }
    /**
     * Download Company AV-Contract If uploded
     */
    public function actionAvDownload()
    {
        if (Yii::$app->session->get('companyId')) {
            $company = Company::findIdentity((int)Yii::$app->session->get('companyId'));
        }else{
            // Nope, send him home
            Yii::$app->session->setFlash('error', Yii::t('app', 'Firma ist nicht ausgew�hlt.'));
            return $this->goHome();
        }

        $file = '../../uploads/companies-pdf/users-uploads/'.$company->id.'.pdf';


        if(!file_exists($file))
        {
            // if file not jet uploaded then get out
            Yii::$app->session->setFlash('error', Yii::t('app', 'Bitte laden Sie zuerst einen AV-Vertrag hoch.'));
            return $this->goHome();
        }

        $this->downloadFile($file);
    }
	    /**
     * Download Company AV-Contract If uploded
	 * @param int $id by company id
     */
    public function actionAdminAvDownload(int $id)
    {
        if ($id) {
            $company = Company::findIdentity($id);
        }else{
            // Nope, send him home
            Yii::$app->session->setFlash('error', Yii::t('app', 'Firma ist nicht ausgew�hlt.'));
            return $this->goHome();
        }

        $file = '../../uploads/companies-pdf/users-uploads/'.$company->id.'.pdf';


        if(!file_exists($file))
        {
            // if file not jet uploaded then get out
            Yii::$app->session->setFlash('error', Yii::t('app', 'Bitte laden Sie zuerst einen AV-Vertrag hoch.'));
            return $this->goHome();
        }

        $this->downloadFile($file);
    }
    /**
     * @param $fullpath
     *
     */
    public function downloadFile($fullpath)
    {
        if(!empty($fullpath)){
            //header("Content-type:application/pdf"); //for pdf file
            //header('Content-Type:text/plain; charset=ISO-8859-15');
            //if you want to read text file using text/plain header
            header('Content-Disposition: attachment; filename="'.basename($fullpath).'"');
            header("Content-type:application/pdf");
            header('Content-Length: ' . filesize($fullpath));
            header('Content-Transfer-Encoding: binary');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            readfile($fullpath);
            //Yii::app()->end();
        }
        return true;
    }
    /**
     * Lists all Company models.
     * @param int $id by $user id
     * @return mixed
     */
    public function actionAssign(int $id)
    {
        // Load user
        if (!$userModel = User::findIdentity($id)) {
            return $this->goHome();
        }
        
        $companies = array();
        $userToCompanies =  Company::getUsertoCompanies($id);
        
        if (isset($userToCompanies) && !empty($userToCompanies)) {
            
            foreach ($userToCompanies as $userToCompany)
                $companies[$userToCompany['company_id']] = $userToCompany['company_id'];
        }
        
        // Get post data
        $postData = Yii::$app->request->post();

        if (!empty($postData) && isset($postData['companies'])) {

            $listCompanies = $postData['companies'];
            
            if (!empty($listCompanies)) {
  
               UsersHasCompanies::deleteAll('user_id ='.$id);
                
                foreach ($listCompanies as $companyId)
                {
                    $CompanyExist =
                    UsersHasCompanies::find()
                    ->where(['AND',['=','user_id', $id],['=','company_id', $companyId]])
                    ->asArray()
                    ->one();
                    
                    if (!$CompanyExist) {
                        
                        if (!User::assignCompanyToUser($companyId, $id)) {
                            // Nope, send him away
                            Yii::$app->session->setFlash('error', Yii::t('app', 'Beim Speichern von Unternehmen ist ein Fehler aufgetreten.'));
                        }
                    }
                }
            }


        }
        
        
        
        $searchModel = new Company();
        
        $dataProvider = $this->searchcompany(Yii::$app->request->queryParams);
        
        
        if ($dataProvider->getCount() > 0)
        {
            $searchCompanies = ArrayHelper::map($dataProvider->getModels(), 'id', 'name');

           // print_r($searchCompanies);
            
            if (!empty($companies)) {
                
                foreach ($searchCompanies as $key=>$value) {
                    
                    if (array_key_exists($key, $companies))
                        unset($companies[$key]);
                }
            }
            
        }

        return $this->render('assign', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
            'companies' => $companies,
            'userModel' => $userModel
        ]);
    }

    /**
     * Create active data provider with filtered view from search model
     *
     * @param $params
     * @return ActiveDataProvider
     */
    public function searchcompany($params)
    {
        // Build query based on admin user role
        $query = null;
        // $query = Company::find()->with('industry');
        $query = Company::find()
        ->alias('c')
        ->leftJoin(
            Industries::tableName() . ' i',
            'i.id = c.industry_id'
            );
        
        // Filter by params
        if (!empty($params))
        {
            $companyName = Yii::$app->getRequest()->getQueryParam('Company');
            if(isset($companyName) && is_array($companyName))
            {
                // Filter by company name
                if(isset($companyName['name']))
                    $query->andFilterWhere(['like', 'c.name', $companyName['name']]);
                    
                // Filter by industry name
                if(isset($companyName['industry_id']))
                    $query->andFilterWhere(['like', 'i.name', $companyName['industry_id']]);
            }
            
        }
        
        // Create the data provider for the table
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10000
            ]
        ]);
        
        return $dataProvider;
    }

    /**
     * Create a comnpany and invite the contact person with role moderator
     *
     * @return string
     * @throws \Throwable
     * @throws \yii\db\Exception
     */
    public function actionCreate()
    {
        // Ensure this is an ajax request
        if (!Yii::$app->request->isAjax) {
            return AjaxCalls::returnError(Yii::t('app', 'Zugriff nicht gestattet'), AjaxCalls::ERROR_FORBIDDEN);
        }

        // Create new moderator and company
        $companyModel = new Company();
        $userModel = new User(['scenario' => User::SCENARIO_INVITE_MODERATOR]);

        // Load data into models
        if ($companyModel->load(Yii::$app->request->post()) && $userModel->load(Yii::$app->request->post())) {
            // This user will be a moderator
            $userModel->role = User::ROLE_MODERATOR;

            // Validate company and moderator
            if (!$companyModel->validate() || !$userModel->validate()) {
                return AjaxCalls::returnError(array_merge(
                    $companyModel->getErrorSummary(true),
                    $userModel->getErrorSummary(true)
                ));
            }

            // Begin with a transaction
            $transaction = Yii::$app->db->beginTransaction();

            // Try to save the company
            try {
                // Try to invite the user
                if ($companyModel->save(false) && $userModel->inviteUser(true, $companyModel->id))
                {
                    // Commit the transaction
                    $transaction->commit();

                    return AjaxCalls::returnMessage(
                        Yii::t(
                            "companies",
                            "Unternehmen $companyModel->name wurde erfolgreich angelegt"
                        ),
                        Yii::t("companies", "Unternehmen erfolgreich angelegt")
                    );
                }
            } catch (\Exception $e) {
                // Log error
                Yii::error($e->getMessage());
            }

            // Rollback transaction, there seemed to be an error
            $transaction->rollBack();
        }

        // Saving somehow failed
        return AjaxCalls::returnError(Yii::t('app', 'Es ist ein Fehler aufgetreten'));
    }

    /**
     * Update company and the contact person of role moderator
     *
     * @return string
     * @throws \yii\db\Exception
     */
    public function actionUpdate()
    {
        $postData = Yii::$app->request->post();
        
        // Get the company
        if (!$companyModel = Company::findIdentity(intval(ArrayHelper::getValue($postData, 'Company.id')))) {
            return AjaxCalls::returnError(Yii::t('app', 'Das Unternehmen wurde nicht gefunden.'));
        }

        // Get the contact person aka the moderator
        if (!$userModel = User::findIdentity(intval(ArrayHelper::getValue($postData, 'User.id')))) {
            return AjaxCalls::returnError(Yii::t('app', 'Der Benutzer wurde nicht gefunden.'));
        }

        // Set user scenario
        $userModel->scenario = User::SCENARIO_UPDATE_MODERATOR;
        
        // Load data into models
        if ($companyModel->load(Yii::$app->request->post()) && $userModel->load(Yii::$app->request->post())) {
            // Validate company and moderator
            if (!$companyModel->validate() || !$userModel->validate()) {
                return AjaxCalls::returnError(array_merge(
                    $companyModel->getErrorSummary(true),
                    $userModel->getErrorSummary(true)
                ));
            }

            // Begin with a transaction
            $transaction = Yii::$app->db->beginTransaction();

            // Try to save the company
            try {
                if ($companyModel->save(false)) {
                    // Encrypt the user data
                    $userModel->encryptUserData();

                    // Try to invite the user
                    if ($userModel->save(false)) {
                        // Commit the transaction
                        $transaction->commit();

                        return AjaxCalls::RESPONSE_SUCCESS;
                    }
                }
            } catch (\Exception $e) {
                Yii::error($e->getMessage());
            }

            // Rollback transaction, there seemed to be an error
            $transaction->rollBack();
        }

        // Saving somehow failed
        return AjaxCalls::returnError(Yii::t('app', 'Es ist ein Fehler aufgetreten'));
    }

    /**
     * Delete a company
     *
     * @return string
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function actionDelete()
    {
        $postData = Yii::$app->request->post();

        // Get company id from post
        $companyId = intval(ArrayHelper::getValue($postData, 'idToDelete'));

        // Find the company
        if ($companyId <= 0 || !$company = Company::findIdentity(intval($companyId))) {
            return AjaxCalls::returnError(Yii::t('app', 'Wir konnten das Unternehmen nicht finden.'));
        }
		
		// get all the users under this company
        $allUsers = User::listCompanyAllUsers($companyId);

        // Try to delete the company
        if (!$company->delete()) {
            return AjaxCalls::returnError(Yii::t('app', 'Es ist ein Fehler aufgetreten.'));
        }else{
            // delete all users of this company
            if (count($allUsers)) {
                foreach ($allUsers as $user)
                {   // try to find and delete user
                    if (($delete = User::findOne(["id" => $user['id']])) !== null) {
                        $delete->delete();
                    }
                }
            
            }
        }

        return AjaxCalls::RESPONSE_SUCCESS;
    }
	
	/**
     * Inactive a company
     *
     * @return string
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function actionInactive()
    {
        $postData = Yii::$app->request->post();
        
        // Get company id from post
        $companyId = intval(ArrayHelper::getValue($postData, 'idToDelete'));
        
        // Find the company
        if ($companyId <= 0 || !$company = Company::findIdentity(intval($companyId))) {
            return AjaxCalls::returnError(Yii::t('app', 'Wir konnten das Unternehmen nicht finden.'));
        }
        
        // get all the users under this company
        $allUsers = User::listCompanyAllUsers($companyId);
        
        // Try to delete the company
        $company->status = Company::INTERNAL_STATUS_INACTIVE;
        if (!$company->update(true)) {
            return AjaxCalls::returnError(Yii::t('app', 'Es ist ein Fehler aufgetreten.'));
        }else{
            // delete all users of this company
            if (count($allUsers)) {
                foreach ($allUsers as $user)
                {   // try to find and delete user
                    if (($userInactive = User::findOne(["id" => $user['id']])) !== null) {
                        $userInactive->status = User::STATUS_DELETED;
                        $userInactive->update(true);
                    }
                }
                
            }
        }
        
        return AjaxCalls::RESPONSE_SUCCESS;
    }
    /**
     * Activate a company
     *
     * @return string
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function actionActivate()
    {
        $postData = Yii::$app->request->post();
        
        // Get company id from post
        $companyId = intval(ArrayHelper::getValue($postData, 'idToDelete'));
        
        // Find the company
        if ($companyId <= 0 || !$company = Company::findIdentity(intval($companyId))) {
            return AjaxCalls::returnError(Yii::t('app', 'Wir konnten das Unternehmen nicht finden.'));
        }
        
        // get all the users under this company
        $allUsers = User::listCompanyAllUsers($companyId);
        
        // Try to delete the company
        $company->status = Company::INTERNAL_STATUS_ACTIVE;
        if (!$company->update(true)) {
            return AjaxCalls::returnError(Yii::t('app', 'Es ist ein Fehler aufgetreten.'));
        }else{
            // delete all users of this company
            if (count($allUsers)) {
                foreach ($allUsers as $user)
                {   // try to find and delete user
                    if (($userInactive = User::findOne(["id" => $user['id']])) !== null) {
                        $userInactive->status = User::STATUS_ACTIVE;
                        $userInactive->update(true);
                    }
                }
                
            }
        }
        
        return AjaxCalls::RESPONSE_SUCCESS;
    }

    /**
     * @param int $idToUpdate
     *
     * @return bool|string
     */
    public function actionGetCompanyModelForModal(int $idToUpdate)
    {
        if (!Yii::$app->request->isAjax) {
            return false;
        }

        $industries = ArrayHelper::map(Company::getIndustries(), 'id', 'name');
        $departments = ArrayHelper::map(User::getDepartments(), 'id', 'name');

        // Get contact person
        $contactPerson = User::getModeratorByCompanyId($idToUpdate);
        $contactPerson->decryptUserData();

        return $this->renderAjax("_form", [
            'model' => Company::findIdentity(intval($idToUpdate)),
            'action' => '/companies/update',
            'companyFormSave' => Yii::t('app', "Unternehmen bearbeiten!"),
            'industries' => $industries,
            'departments' => $departments,
            'contactPerson' => $contactPerson
        ]);
    }


         /**
     * @param int $company id
     *
     * @return bool|string
     */
    public function actionGetCompanyHtml($id)
    {
        

        $darkmode = 0;


       $contentHtml = HtmlFile::generateHtmlTextFile($id, $darkmode);
       return Yii::$app->response->sendContentAsFile($contentHtml ,  "OutputAnswers_".$id.".html" );


       /* 
        return $this->render('mindmap', [
            'id' => $id,
          
        ]);
       */



    }


     /**
     * @param int $company id
     *
     * @return bool|string
     */
    public function actionGetCompanyMindmap($id, $darkmode)
    {
        

        


       $contentMm = MindmapFile::generateMindmapTextFile($id, 0, $darkmode);
       return Yii::$app->response->sendContentAsFile($contentMm ,  "mindmap.mm" );


       /* 
        return $this->render('mindmap', [
            'id' => $id,
          
        ]);
       */



    }


	/**
     * Check if the given user  company is finished their questionnaire
     *
     * @return bool
     */
    public function actionFinish()
    {
        if (!Yii::$app->user->can('finishQuestionnaire')) {
            return $this->goHome();
        }
        
        // Load company
        if (!$company = Company::findIdentity((int)Yii::$app->session->get('companyId'))) {
            // Nope, send him away
            Yii::$app->session->setFlash('error', Yii::t('app', 'Sie durften diesen Fragebogen nicht beantworten.'));
            return $this->goHome();
        }
        
        // Load user
        if (!$user = User::findIdentity(Yii::$app->user->id)) {
            // Nope, send him away
            Yii::$app->session->setFlash('error', Yii::t('app', 'Sie durften diesen Fragebogen nicht beantworten.'));
            return $this->goHome();
        }
        
        if(Yii::$app->request->post())
        {
            // save the data
            if (Company::companyQuestionnairesFinish()) {
                Yii::$app->session->setFlash('success', Yii::t('app', 'Vielen Dank! Ihre Antworten werden jetzt durch unser Beratungsteam geprüft und ausgewertet.

             '));
            }
        }
        return $this->goHome();
    }


}
