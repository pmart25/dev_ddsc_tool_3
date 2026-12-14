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


/**
 * Class DataProtectionController
 * @package frontend\controllers
 */
class DataprotectionController extends Controller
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
                    'delete' => ['POST'],
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['view', 'index', 'delete'],
                        'roles' => ['listQuestionnaire'],
                        
                    ],
                    [
                        'allow' => true,
                        'actions' => ['update'],
                        'roles' => ['updateQuestionnaire'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['view', 'test' , 'download', 'from-template'],
                        'roles' => ['viewQuestionnaire'],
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

        if ( Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId'))   // 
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
        $dataProvider = $searchModel->searchDataProtection(Yii::$app->request->queryParams, $category);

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



        /*
        if (Yii::$app->user->can("restrictedadmin") && Yii::$app->session->get('companyID') )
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

        */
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
        

        $industries = array();
        if (isset($questionnaireModel->industries))
        {
            foreach ($questionnaireModel->industries as $industry){
                $industries[] = $industry->id;
            }
        }

           // Get questionnaire categories for form
           $questionnaireCategories = QuestionnaireCategories::find()->orderBy(['sort' => SORT_ASC])->asArray()->all();
           $questionnaireCategories = ArrayHelper::map($questionnaireCategories, 'id', 'title');
           
           // Get questionnaire Industries for form
           $questionnaireIndustries = Industries::find()->orderBy(['name' => SORT_ASC])->asArray()->all();
           $questionnaireIndustries = ArrayHelper::map($questionnaireIndustries, 'id', 'name');
   

        return $this->render('view', [
            'questionnaireModel' => $questionnaireModel,
            'questions' => ($questionnaireModel->template_id) ?
                Question::findQuestionsByQuestionnaireId($questionnaireModel->template_id, $questionnaireModel->id) :
                Question::findQuestionsByQuestionnaireId($questionnaireModel->id, $questionnaireModel->id),
            'videos' => $videos,
            'industries' => $industries,
            'questionnaireCategories' => $questionnaireCategories,
            'questionnaireIndustries' => $questionnaireIndustries,
            'files' => $files
        ]);
    }


    /*
        public function renderAjax($view, $data = null, $return = false)
        {

            $renderOutput = parent::renderAjax($view, $data, true);

            if (\Yii::$app->params['testing-env']) {
                return $renderOutput;
            } else {
                return $renderOutput;
            }
        }
    */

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
                    
                //if (!$questionnaireModel->save() || !$messageIntroductionModel->save()  || !$messageTitleModel->save()) {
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

        // Active navigation item
        Yii::$app->navigation->setActive($this->id . (string)$questionnaireModel->questionnaire_category_id);

       
        return $this->render('update', [
            'questionnaireModel' => $questionnaireModel,
            'messageTitleModel' => $messageTitleModel,
            'messageIntroductionModel' => $messageIntroductionModel,
            'questions' => Question::findQuestionsByQuestionnaireId($questionnaireID, $questionnaireModel->id),
            'videos' => $questionnaireModel->questionnaireVideos,
            'files' => $questionnaireModel->files,
            'industries' => $industries,
            'questionnaireCategories' => $questionnaireCategories,
            'questionnaireIndustries' => $questionnaireIndustries
        ]);
    }


        /**
     * Check if user is allowed to access view
     *
     * @param Questionnaire $questionnaireModel
     * @return bool
     */
    private function validateViewPermission(Questionnaire $questionnaireModel) : bool
    {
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
        if (Yii::$app->user->can('moderator') && !$questionnaireModel->isAvailableByAnswers()) {
            return false;
        }

        return true;
    }
	

}
