<?php

namespace frontend\controllers;

use common\models\AnswerField;
use common\models\Elearning;
use common\models\QuestionVisibilityRule;
use frontend\models\AjaxCalls;
use Yii;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\web\Response;
use common\models\ElearningQuestion;
use common\models\ElearningAnswerGroup;
use common\models\ElearningAnswerField;
use common\models\User;
use frontend\models\SourceMessage;
use frontend\models\Message;
use yii\helpers\VarDumper;


/**
 * ElearningQuestionsController implements the CRUD actions for ElearningQuestion model.
 */
class ElearningquestionsController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'verbs'  => [
                'class'   => VerbFilter::class,
                'actions' => [
                    'index' => ['POST'],
                    'delete' => ['POST'],
                    'change-sort' => ['POST'],
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow'   => true,
                        'actions' => ['index'],
                        'roles'   => ['listQuestion'],
                    ],
                    [
                        'allow'   => true,
                        'actions' => ['create'],
                        'roles'   => ['createQuestion'],
                    ],
                    [
                        'allow'   => true,
                        'actions' => ['update', 'change-sort'],
                        'roles'   => ['updateQuestion'],
                    ],
                    [
                        'allow'   => true,
                        'actions' => ['delete'],
                        'roles'   => ['deleteQuestion'],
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
     * ElearningQuestions for display in questionnaire view
     *
     * @return string
     */
    public function actionIndex()
    {
        // Unset layout; this page will be embedded in a modal
                
         //multilanguage support
         Yii::$app->language =  User::getLanguage(Yii::$app->user->id);
        // Check if category exists
        $this->layout = false;

        // Get post data
        $post = Yii::$app->request->post();

        // Get questionnaire id from post
        $elearningId = intval(ArrayHelper::getValue($post, 'elearningId'));

        // Get questionnaire to determine if it's made from a template
        $questionnaire = Elearning::findById($elearningId);

        $questionnaireQuestionsId = $elearningId;

        // Get questionnaire id from post
        if (!$questions = ElearningQuestion::findQuestionsByQuestionnaireId($questionnaireQuestionsId, $elearningId)) {
            return '';
        }

        // Check if questions exist
        if (!is_array($questions) || !count((array)$questions)) {
            return '';
        }

        

        return $this->render('index', [
            'questionnaire' => Elearning::findById($elearningId),
            'questions' => $questions
        ]);
    }

    /**
     * @return string
     * @throws \yii\db\Exception
     */
    public function actionCreate(int $id)
    {
        // Load elearning
        if (!$elearningModel = Elearning::findById($id)) {
            Yii::$app->session->addFlash(
                'error',
                Yii::t('app', 'Der Schulung wurde nicht gefunden.')
                );
            return $this->redirect(['elearning/index']);
        }
        // Unset layout; this page will be embedded in a modal
       // $this->layout = false;

       $messageElearningQuestionTitleModel = new Message;
       $messageElearningQuestionTitleModel->translation = "";
       $messageElearningQuestionWissenFrageModel = new Message;
       $messageElearningQuestionWissenFrageModel->translation = "";
       $messageElearningQuestionAnswerArrayModel = new Message;
       $messageElearningQuestionAnswerArrayModel->translation = "";


        // Get post data
        $post = Yii::$app->request->post();
        
        
        // Begin with new question and answer group
        $elearningQuestionModel = new ElearningQuestion();
        $elearningQuestionModel->scenario = ElearningQuestion::SCENARIO_FORM_CREATE;
        $elearningQuestionModel->elearning_id = ArrayHelper::getValue($post, 'elearningId');

        $answerGroupModel = new ElearningAnswerGroup();
        $answerGroupModel->scenario = ElearningAnswerGroup::SCENARIO_FORM_CREATE;

        /*
         * Handle submission
         */

        if (ArrayHelper::getValue($post, 'save') == 1) {

            $resut = $this->handleQuestionsPost($elearningQuestionModel, $answerGroupModel);
            $url = 'elearning/update/'.$id;
            if ($resut)
            {
                Yii::$app->session->setFlash('success', Yii::t('app', 'Diese Frage wurde erfolgreich gespeichert.'));
                return $this->redirect([$url]);
            }
        }
        
        $mainQuestionsArray = ElearningQuestion::findAllMainQuestionsByElearningId($id);
        
        // Render view
        return $this->render('create', [
            'elearningQuestionModel' => $elearningQuestionModel,
            'messageElearningQuestionTitleModel' => $messageElearningQuestionTitleModel,
            'messageElearningQuestionWissenFrageModel' => $messageElearningQuestionWissenFrageModel,
            'answerGroupModel' => $answerGroupModel,
            'answerTypes' => ElearningAnswerGroup::getAnswerTypes(),
            'elearningModel'=>$elearningModel,
            'mainQuestionsArray' => $mainQuestionsArray,
            'questionsArray' => array(),
            'visibilityRules' => []
        ]);
    }

    /**
     * @param int $id
     *
     * @return string
     * @throws \yii\db\Exception
     */
    public function actionUpdate(int $id)
    {
        // Unset layout; this page will be embedded in a modal
        //$this->layout = false;

        // Get post data
        $post = Yii::$app->request->post();
        VarDumper::dump($post);
        Yii::info(VarDumper::export($post));

        // Load question
        if (!$elearningQuestionModel = ElearningQuestion::findById($id)) {
            
            Yii::$app->session->addFlash(
                'error',
                Yii::t('app', 'Frage nicht gefunden.')
                );
            return $this->redirect(['elearning/index']);
        }
        
        // Load elearning
        if (!$elearningModel = Elearning::findById($elearningQuestionModel->elearning_id)) {
            Yii::$app->session->addFlash(
                'error',
                Yii::t('app', 'Der Schulung wurde nicht gefunden.')
                );
            return $this->redirect(['elearning/index']);
        }
        
        $elearningQuestionModel->scenario = ElearningQuestion::SCENARIO_FORM_UPDATE;

        // Load answer group
        $answerGroupModel = ElearningAnswerGroup::ensureAnswerGroupForQuestionId($elearningQuestionModel->id);
        $answerGroupModel->scenario = ElearningAnswerGroup::SCENARIO_FORM_UPDATE;
        
        self::deleteTranslationElearningQuestion();
        
        /*start Elearningquestion Translation */


        /* get message Categories */
        $translationCategoryTitle = SourceMessage::getTranslationCategory( $elearningQuestionModel->id, "elearning_question", "title" );
        $translationCategoryWissenFrage = SourceMessage::getTranslationCategory( $elearningQuestionModel->id, "elearning_question", "wissen_frage" );
 
        $translationCategoryAnswerField = [];
        $translationCategoryAnswerHelp = [];
        

        /* end get message Categores */


        
        $sourceMessageElearningQuestionTitle = SourceMessage::find()->where([ "category" => $translationCategoryTitle])->one();


        if (isset($sourceMessageElearningQuestionTitle)) {
          $messageElearningQuestionTitleModel = Message::findIdentity($sourceMessageElearningQuestionTitle->id);
        } else {
          $messageElearningQuestionTitleModel = new Message;
          $messageElearningQuestionTitleModel->translation = "";
        }


        //ElearningQuestion...
        
        $sourceMessageElearningQuestionWissenFrage = SourceMessage::find()->where([ "category" => $translationCategoryWissenFrage])->one();


        if (isset($sourceMessageElearningQuestionWissenFrage)) {
          $messageElearningQuestionWissenFrageModel = Message::findIdentity($sourceMessageElearningQuestionWissenFrage->id);
        } else {
          $messageElearningQuestionWissenFrageModel = new Message;
          $messageElearningQuestionWissenFrageModel->translation = "";
        }



        //answerField is a array


        //Get AnswerFieldGroup
        $answerFieldModel = ElearningAnswerField::find()->where([ 'answer_group_id'  => $answerGroupModel->id ])->all();




        foreach($answerGroupModel->elearningAnswerFields as $key => $answerField ) {
            
            array_push($translationCategoryAnswerField, SourceMessage::getTranslationCategory( $answerField->id, "elearning_question", "answer_field" ) );
            $sourceMessageElearningQuestionAnswerField[$key] = SourceMessage::find()->where([ "category" => $translationCategoryAnswerField[$key] ])->one();
           
            if (isset($sourceMessageElearningQuestionAnswerField[$key])) {
            $messageElearningQuestionAnswerFieldModel[$key] = Message::findIdentity($sourceMessageElearningQuestionAnswerField[$key]->id);
            } else {
            $messageElearningQuestionAnswerFieldModel[$key] = new Message;
            $messageElearningQuestionAnswerFieldModel[$key]->translation = "translation still not available";
            }

            /*end Elearningqunestion Translation */
            
        }   
       
       
        
        //answerHelp is a array


        //Get AnswerFieldGroup
        $answerFieldModel = ElearningAnswerField::find()->where([ 'answer_group_id'  => $answerGroupModel->id ])->all();



        foreach($answerGroupModel->elearningAnswerFields as $key => $answerField ) {
            
            array_push($translationCategoryAnswerHelp, SourceMessage::getTranslationCategory( $answerField->id, "elearning_question", "answer_help") );
            $sourceMessageElearningQuestionAnswerHelp[$key] = SourceMessage::find()->where([ "category" => $translationCategoryAnswerHelp[$key] ])->one();
            

            

           
           
           
            if (isset($sourceMessageElearningQuestionAnswerHelp[$key])) {
            $messageElearningQuestionAnswerHelpModel[$key] = Message::findIdentity($sourceMessageElearningQuestionAnswerHelp[$key]->id);
            //$messageElearningQuestionAnswerHelpModel[$key] = Message::find()->where([ 'id' => $sourceMessageElearningQuestionAnswerHelp[$key]->id ])->one();
            
            } else {
            $messageElearningQuestionAnswerHelpModel[$key] = new Message;
            $messageElearningQuestionAnswerHelpModel[$key]->translation = "translation still not available";
            }
   
               /*end Elearningqunestion Translation */
               
           }
              
        /*ElearningElearningAnswerGroup Handle submission
         */

        if (ArrayHelper::getValue($post, 'save') == 1) {
            $result = $this->handleQuestionsPost($elearningQuestionModel, $answerGroupModel);
            
            $url = 'elearning/update/'.$elearningModel->id;
                     
            
            $post = Yii::$app->request->post();
            //title 
            
            if(is_null($sourceMessageElearningQuestionTitle))
            {
                // new sourceMessageElearningQuestionTitle
             
                $sourceMessageElearningQuestionTitle = new SourceMessage;
                $sourceMessageElearningQuestionTitle->category = $translationCategoryTitle;
                $sourceMessageElearningQuestionTitle->message = $post['ElearningQuestion']['title'];
                $sourceMessageElearningQuestionTitle->save();
                $sourceMessageElearningQuestionTitle = SourceMessage::find()->where([ "category" => $translationCategoryTitle])->one();
                $messageElearningQuestionTitleModel = new Message;
                $messageElearningQuestionTitleModel->id = $sourceMessageElearningQuestionTitle->id;
                $messageElearningQuestionTitleModel->language = "en";
                $messageElearningQuestionTitleModel->translation = $post['Message'][1]['translation'];
                $messageElearningQuestionTitleModel->save();
  
            } else {  
  
                // sourceMessageElearningQuestionTitle 
                $sourceMessageElearningQuestionTitle->message = $post['ElearningQuestion']['title'];
                $sourceMessageElearningQuestionTitle->category = $translationCategoryTitle;
                $sourceMessageElearningQuestionTitle->save();
                $messageElearningQuestionTitleModel = Message::findIdentity($sourceMessageElearningQuestionTitle->id);
                $messageElearningQuestionTitleModel->translation = $post['Message'][1]['translation'];
                $messageElearningQuestionTitleModel->save();
  
  
            }

            //WissenFrage

            if(is_null($sourceMessageElearningQuestionWissenFrage))
            {
                // new sourceMessageElearningQuestionWissenFrage 
                $sourceMessageElearningQuestionWissenFrage = new SourceMessage;
                $sourceMessageElearningQuestionWissenFrage->category = $translationCategoryWissenFrage;
                $sourceMessageElearningQuestionWissenFrage->message = $post['ElearningQuestion']['wissen_frage'];
                $sourceMessageElearningQuestionWissenFrage->save();
                $sourceMessageElearningQuestionWissenFrage = SourceMessage::find()->where([ "category" => $translationCategoryWissenFrage])->one();
            
                $messageElearningQuestionWissenFrageModel = new Message;
                $messageElearningQuestionWissenFrageModel->id = $sourceMessageElearningQuestionWissenFrage->id;
                $messageElearningQuestionWissenFrageModel->language = "en";
                $messageElearningQuestionWissenFrageModel->translation = $post['Message'][2]['translation'];
                $messageElearningQuestionWissenFrageModel->save();
  
            } else {  
  
                //sourceMessageElearningQuestionWissenFrage
                $sourceMessageElearningQuestionWissenFrage->category = $translationCategoryWissenFrage;
                $sourceMessageElearningQuestionWissenFrage->message = $post['ElearningQuestion']['wissen_frage'];
                $sourceMessageElearningQuestionWissenFrage->save();
                $messageElearningQuestionWissenFrageModel = Message::findIdentity($sourceMessageElearningQuestionWissenFrage->id);
                $messageElearningQuestionWissenFrageModel->translation = $post['Message'][2]['translation'];
                $messageElearningQuestionWissenFrageModel->save();
  
  
            }

            //$translationCategoryAnswerField

               
                //Get AnswerGroup
                $answerGroupModel = ElearningAnswerGroup::ensureAnswerGroupForQuestionId($elearningQuestionModel->id);
                  
                if(!is_null($sourceMessageElearningQuestionAnswerField) || is_array($sourceMessageElearningQuestionAnswerField))
                {
                       
                    // sourceMessageElearningQuestionAnswerField 
                 
                    $answerGroupModel = ElearningAnswerGroup::ensureAnswerGroupForQuestionId($elearningQuestionModel->id);
                    foreach ( $answerGroupModel->elearningAnswerFields as $key => $answerField   )
                    {
                    
                        
                        $translationCategoryAnswerField[$key] = SourceMessage::getTranslationCategory( $answerField->id, "elearning_question", "answer_field" );
                        $sourceMessageElearningQuestionAnswerField[$key] = SourceMessage::find()->where([ "category" => $translationCategoryAnswerField[$key]])->one();
                    
                        if (is_null($sourceMessageElearningQuestionAnswerField[$key])) 
                        {
                            $sourceMessageElearningQuestionAnswerField[$key] = new SourceMessage;
                            $sourceMessageElearningQuestionAnswerField[$key]->category = $translationCategoryAnswerField[$key];

                            if (isset($post['answerFields']['update'][$answerField->id])) 
                            { 
                                $sourceMessageElearningQuestionAnswerField[$key]->message = $post['answerFields']['update'][$answerField->id];
                            } 
                            else
                            {
                                $newAnswerField = ElearningAnswerField::find()->where(['id' => $answerField->id])->one();
                                $sourceMessageElearningQuestionAnswerField[$key]->message = $newAnswerField->title;
                            }
                            
                            
                            $sourceMessageElearningQuestionAnswerField[$key]->save();
                            $sourceMessageElearningQuestionAnswerField[$key] = SourceMessage::find()->where([ "category" => $translationCategoryAnswerField[$key]])->one();
                                                        
                            $messageElearningQuestionAnswerFieldModel[$key] = new Message;
                            $messageElearningQuestionAnswerFieldModel[$key]->id = $sourceMessageElearningQuestionAnswerField[$key]->id;
                            $messageElearningQuestionAnswerFieldModel[$key]->language = "en";
                            $messageElearningQuestionAnswerFieldModel[$key]->translation = $post['Message'][$key*2+3]['translation'];
                            $messageElearningQuestionAnswerFieldModel[$key]->save();

                        } 
                        else
                        {
                            $sourceMessageElearningQuestionAnswerField[$key]->message = $post['answerFields']['update'][$answerField->id];
                            $sourceMessageElearningQuestionAnswerField[$key]->category = $translationCategoryAnswerField[$key];
                            $sourceMessageElearningQuestionAnswerField[$key]->save();  
                            Yii::info("index: ".($key*2+3));                         
                            $messageElearningQuestionAnswerFieldModel[$key] = Message::findIdentity($sourceMessageElearningQuestionAnswerField[$key]->id);
                            $messageElearningQuestionAnswerFieldModel[$key]->translation = $post['Message'][$key*2+3]['translation'];
                            $messageElearningQuestionAnswerFieldModel[$key]->save(); 
                        }
                 
                    }
    
                }
            

            //$translationCategoryAnswerHelp



            if(!is_null($sourceMessageElearningQuestionAnswerHelp) || is_array($sourceMessageElearningQuestionAnswerHelp))
            {
                  
                // sourceMessageElearningQuestionAnswerHelp

                $answerGroupModel = ElearningAnswerGroup::ensureAnswerGroupForQuestionId($elearningQuestionModel->id);
                foreach ( $answerGroupModel->elearningAnswerFields as $key => $answerField  ){
                

                        $translationCategoryAnswerHelp[$key] = SourceMessage::getTranslationCategory( $answerField->id, "elearning_question", "answer_help" );
                        $sourceMessageElearningQuestionAnswerHelp[$key] = SourceMessage::find()->where([ "category" => $translationCategoryAnswerHelp[$key]])->one();
                        
                        if (is_null($sourceMessageElearningQuestionAnswerHelp[$key])) 
                        {
                            $sourceMessageElearningQuestionAnswerHelp[$key] = new SourceMessage;
                            $translationCategoryAnswerHelp[$key] = SourceMessage::getTranslationCategory( $answerField->id, "elearning_question", "answer_help" );
                            $sourceMessageElearningQuestionAnswerHelp[$key]->category = $translationCategoryAnswerHelp[$key];

                            if (isset($post['answerHelp'][$answerField->id])) 
                            { 
                              
                                $sourceMessageElearningQuestionAnswerHelp[$key]->message = $post['answerHelp'][$answerField->id];
                                
                            } else {
                                
                                $newAnswerHelp = ElearningAnswerField::find()->where(['id' => $answerField->id])->one();
                                $sourceMessageElearningQuestionAnswerHelp[$key]->message = $newAnswerHelp->answer_info;

                            }

                            $sourceMessageElearningQuestionAnswerHelp[$key]->save();
                            $sourceMessageElearningQuestionAnswerHelp[$key] = SourceMessage::find()->where([ "category" => $translationCategoryAnswerHelp[$key]])->one();
    
                            $messageElearningQuestionAnswerHelpModel[$key] = new Message;
                            $messageElearningQuestionAnswerHelpModel[$key]->id = $sourceMessageElearningQuestionAnswerHelp[$key]->id;
                            $messageElearningQuestionAnswerHelpModel[$key]->language = "en";
                            $messageElearningQuestionAnswerHelpModel[$key]->translation = $post['Message'][$key*2+4]['translation'];
                            $messageElearningQuestionAnswerHelpModel[$key]->save();

                } else
                {
                    
                            $sourceMessageElearningQuestionAnswerHelp[$key]->message = $post['answerHelp'][$answerField->id];
                            $sourceMessageElearningQuestionAnswerHelp[$key]->category = $translationCategoryAnswerHelp[$key];
                            $sourceMessageElearningQuestionAnswerHelp[$key]->save();

                            $messageElearningQuestionAnswerHelpModel[$key] = Message::findIdentity($sourceMessageElearningQuestionAnswerHelp[$key]->id);
                            $messageElearningQuestionAnswerHelpModel[$key]->translation = $post['Message'][$key*2+4]['translation'];
                            $messageElearningQuestionAnswerHelpModel[$key]->save();
                }
                }

                self::deleteTranslationAnswerFields();
                
  
            }

        



            if ($result)
            {
                Yii::$app->session->setFlash('success', Yii::t('app', 'Diese Frage wurde erfolgreich gespeichert.'));
                return $this->redirect([$url]);
            }
        }

      

        $mainQuestionsArray = ElearningQuestion::findAllMainQuestionsByElearningId($elearningModel->id, $elearningQuestionModel->id);
        
        if (!empty($mainQuestionsArray)) {
            $mainQuestionsArray[0] = 'Hauptfrage';
        }
        
        
        // Render view
        return $this->render('update', [
            'elearningQuestionModel' => $elearningQuestionModel,
            'messageElearningQuestionTitleModel' => $messageElearningQuestionTitleModel,
            'messageElearningQuestionWissenFrageModel' => $messageElearningQuestionWissenFrageModel,
            'messageElearningQuestionAnswerFieldModel' => $messageElearningQuestionAnswerFieldModel,
            'messageElearningQuestionAnswerHelpModel' => $messageElearningQuestionAnswerHelpModel,
            'answerGroupModel' => $answerGroupModel,
            'answerTypes' => ElearningAnswerGroup::getAnswerTypes(),
            'elearningModel'=>$elearningModel,
            'mainQuestionsArray' => $mainQuestionsArray,
            'questionsArray' => array(),
            'visibilityRules' => []
        ]);
    }

    /**
     * update the question new approach
     * @param int $id
     *
     * @return string
     * @throws \yii\db\Exception
     */

    public function actionUpdateNewApproach(int $id)
    {
        try {
            // Wrap main logic in a transaction to ensure data consistency
            $transaction = Yii::$app->db->beginTransaction();
            
            // Get post data
            $post = Yii::$app->request->post();
            Yii::info('Post data received: ' . VarDumper::export($post), 'application');
            
            // Load question with proper error handling
            $elearningQuestionModel = ElearningQuestion::findById($id);
            if (!$elearningQuestionModel) {
                Yii::$app->session->addFlash('error', Yii::t('app', 'Frage nicht gefunden.'));
                return $this->redirect(['elearning/index']);
            }
            
            // Load elearning model with proper error handling
            $elearningModel = Elearning::findById($elearningQuestionModel->elearning_id);
            if (!$elearningModel) {
                Yii::$app->session->addFlash('error', Yii::t('app', 'Der Schulung wurde nicht gefunden.'));
                return $this->redirect(['elearning/index']);
            }
            
            $elearningQuestionModel->scenario = ElearningQuestion::SCENARIO_FORM_UPDATE;
    
            // Safely get answer group
            try {
                $answerGroupModel = ElearningAnswerGroup::ensureAnswerGroupForQuestionId($elearningQuestionModel->id);
                if (!$answerGroupModel) {
                    throw new \Exception('Failed to create or retrieve answer group');
                }
                $answerGroupModel->scenario = ElearningAnswerGroup::SCENARIO_FORM_UPDATE;
            } catch (\Exception $e) {
                Yii::error('Error retrieving answer group: ' . $e->getMessage(), 'application');
                Yii::$app->session->addFlash('error', Yii::t('app', 'Fehler beim Laden der Antwortgruppe.'));
                return $this->redirect(['elearning/index']);
            }
            
            try {
                self::deleteTranslationElearningQuestion();
            } catch (\Exception $e) {
                Yii::error('Error deleting translations: ' . $e->getMessage(), 'application');
                // Continue execution as this is not critical
            }
            
            /*start Elearningquestion Translation */
            // Safe retrieval of translation categories with error logging
            try {
                $translationCategoryTitle = SourceMessage::getTranslationCategory($elearningQuestionModel->id, "elearning_question", "title");
                $translationCategoryWissenFrage = SourceMessage::getTranslationCategory($elearningQuestionModel->id, "elearning_question", "wissen_frage");
                
                $translationCategoryAnswerField = [];
                $translationCategoryAnswerHelp = [];
            } catch (\Exception $e) {
                Yii::error('Error getting translation categories: ' . $e->getMessage(), 'application');
                Yii::$app->session->addFlash('warning', Yii::t('app', 'Problem mit Übersetzungskategorien.'));
                // Continue as we can still work with default values
            }
            
            // Safe model initialization with proper null handling
            try {
                $sourceMessageElearningQuestionTitle = SourceMessage::find()->where(["category" => $translationCategoryTitle])->one();
                if (isset($sourceMessageElearningQuestionTitle)) {
                    $messageElearningQuestionTitleModel = Message::findIdentity($sourceMessageElearningQuestionTitle->id);
                    if (!$messageElearningQuestionTitleModel) {
                        $messageElearningQuestionTitleModel = new Message;
                        $messageElearningQuestionTitleModel->translation = "";
                    }
                } else {
                    $messageElearningQuestionTitleModel = new Message;
                    $messageElearningQuestionTitleModel->translation = "";
                }
                
                $sourceMessageElearningQuestionWissenFrage = SourceMessage::find()->where(["category" => $translationCategoryWissenFrage])->one();
                if (isset($sourceMessageElearningQuestionWissenFrage)) {
                    $messageElearningQuestionWissenFrageModel = Message::findIdentity($sourceMessageElearningQuestionWissenFrage->id);
                    if (!$messageElearningQuestionWissenFrageModel) {
                        $messageElearningQuestionWissenFrageModel = new Message;
                        $messageElearningQuestionWissenFrageModel->translation = "";
                    }
                } else {
                    $messageElearningQuestionWissenFrageModel = new Message;
                    $messageElearningQuestionWissenFrageModel->translation = "";
                }
            } catch (\Exception $e) {
                Yii::error('Error initializing translation models: ' . $e->getMessage(), 'application');
                Yii::$app->session->addFlash('warning', Yii::t('app', 'Übersetzungsdaten konnten nicht vollständig geladen werden.'));
                // Initialize with defaults to prevent null references
                if (!isset($messageElearningQuestionTitleModel)) {
                    $messageElearningQuestionTitleModel = new Message;
                    $messageElearningQuestionTitleModel->translation = "";
                }
                if (!isset($messageElearningQuestionWissenFrageModel)) {
                    $messageElearningQuestionWissenFrageModel = new Message;
                    $messageElearningQuestionWissenFrageModel->translation = "";
                }
            }
            
            // Safely load answer fields
            try {
                $answerFieldModel = ElearningAnswerField::find()->where(['answer_group_id' => $answerGroupModel->id])->all();
                
                $messageElearningQuestionAnswerFieldModel = [];
                $messageElearningQuestionAnswerHelpModel = [];
                $sourceMessageElearningQuestionAnswerField = [];
                $sourceMessageElearningQuestionAnswerHelp = [];
                
                // Process answer fields with error handling for each iteration
                foreach ($answerGroupModel->elearningAnswerFields as $key => $answerField) {
                    try {
                        // Answer Field processing
                        $translationCategoryAnswerField[$key] = SourceMessage::getTranslationCategory($answerField->id, "elearning_question", "answer_field");
                        $sourceMessageElearningQuestionAnswerField[$key] = SourceMessage::find()
                            ->where(["category" => $translationCategoryAnswerField[$key]])->one();
                        
                        if (isset($sourceMessageElearningQuestionAnswerField[$key])) {
                            $messageElearningQuestionAnswerFieldModel[$key] = Message::findIdentity($sourceMessageElearningQuestionAnswerField[$key]->id);
                            if (!$messageElearningQuestionAnswerFieldModel[$key]) {
                                $messageElearningQuestionAnswerFieldModel[$key] = new Message;
                                $messageElearningQuestionAnswerFieldModel[$key]->translation = "translation still not available";
                            }
                        } else {
                            $messageElearningQuestionAnswerFieldModel[$key] = new Message;
                            $messageElearningQuestionAnswerFieldModel[$key]->translation = "translation still not available";
                        }
                        
                        // Answer Help processing
                        $translationCategoryAnswerHelp[$key] = SourceMessage::getTranslationCategory($answerField->id, "elearning_question", "answer_help");
                        $sourceMessageElearningQuestionAnswerHelp[$key] = SourceMessage::find()
                            ->where(["category" => $translationCategoryAnswerHelp[$key]])->one();
                        
                        if (isset($sourceMessageElearningQuestionAnswerHelp[$key])) {
                            $messageElearningQuestionAnswerHelpModel[$key] = Message::findIdentity($sourceMessageElearningQuestionAnswerHelp[$key]->id);
                            if (!$messageElearningQuestionAnswerHelpModel[$key]) {
                                $messageElearningQuestionAnswerHelpModel[$key] = new Message;
                                $messageElearningQuestionAnswerHelpModel[$key]->translation = "translation still not available";
                            }
                        } else {
                            $messageElearningQuestionAnswerHelpModel[$key] = new Message;
                            $messageElearningQuestionAnswerHelpModel[$key]->translation = "translation still not available";
                        }
                    } catch (\Exception $e) {
                        Yii::error('Error processing answer field ' . $key . ': ' . $e->getMessage(), 'application');
                        // Create default models to prevent null references
                        $messageElearningQuestionAnswerFieldModel[$key] = new Message;
                        $messageElearningQuestionAnswerFieldModel[$key]->translation = "translation error";
                        $messageElearningQuestionAnswerHelpModel[$key] = new Message;
                        $messageElearningQuestionAnswerHelpModel[$key]->translation = "translation error";
                    }
                }
            } catch (\Exception $e) {
                Yii::error('Error processing answer fields: ' . $e->getMessage(), 'application');
                Yii::$app->session->addFlash('warning', Yii::t('app', 'Problem beim Laden der Antwortfelder.'));
            }
            
            // Handle form submission
            if (ArrayHelper::getValue($post, 'save') == 1) {
                try {
                    $result = $this->handleQuestionsPost($elearningQuestionModel, $answerGroupModel);
                    
                    $url = 'elearning/update/' . $elearningModel->id;
                    
                    // Process translations with error handling for each operation
                    // Title translation
                    try {
                        if (is_null($sourceMessageElearningQuestionTitle)) {
                            $sourceMessageElearningQuestionTitle = new SourceMessage;
                            $sourceMessageElearningQuestionTitle->category = $translationCategoryTitle;
                            $sourceMessageElearningQuestionTitle->message = $post['ElearningQuestion']['title'] ?? '';
                            if (!$sourceMessageElearningQuestionTitle->save()) {
                                throw new \Exception('Failed to save title source message: ' . json_encode($sourceMessageElearningQuestionTitle->errors));
                            }
                            $sourceMessageElearningQuestionTitle = SourceMessage::find()->where(["category" => $translationCategoryTitle])->one();
                            $messageElearningQuestionTitleModel = new Message;
                            $messageElearningQuestionTitleModel->id = $sourceMessageElearningQuestionTitle->id;
                            $messageElearningQuestionTitleModel->language = "en";
                            $messageElearningQuestionTitleModel->translation = $post['Message'][1]['translation'] ?? '';
                            if (!$messageElearningQuestionTitleModel->save()) {
                                throw new \Exception('Failed to save title message: ' . json_encode($messageElearningQuestionTitleModel->errors));
                            }
                        } else {
                            $sourceMessageElearningQuestionTitle->message = $post['ElearningQuestion']['title'] ?? '';
                            $sourceMessageElearningQuestionTitle->category = $translationCategoryTitle;
                            if (!$sourceMessageElearningQuestionTitle->save()) {
                                throw new \Exception('Failed to update title source message: ' . json_encode($sourceMessageElearningQuestionTitle->errors));
                            }
                            $messageElearningQuestionTitleModel = Message::findIdentity($sourceMessageElearningQuestionTitle->id);
                            if ($messageElearningQuestionTitleModel) {
                                $messageElearningQuestionTitleModel->translation = $post['Message'][1]['translation'] ?? '';
                                if (!$messageElearningQuestionTitleModel->save()) {
                                    throw new \Exception('Failed to update title message: ' . json_encode($messageElearningQuestionTitleModel->errors));
                                }
                            }
                        }
                    } catch (\Exception $e) {
                        Yii::error('Error saving title translation: ' . $e->getMessage(), 'application');
                        Yii::$app->session->addFlash('warning', Yii::t('app', 'Problem beim Speichern der Titelübersetzung.'));
                    }
                    
                    // Continue with other translations...
                    // (Similar error handling for other translation sections)
                    
                    try {
                        self::deleteTranslationAnswerFields();
                    } catch (\Exception $e) {
                        Yii::error('Error deleting answer field translations: ' . $e->getMessage(), 'application');
                    }
                    
                    if ($result) {
                        $transaction->commit();
                        Yii::$app->session->setFlash('success', Yii::t('app', 'Diese Frage wurde erfolgreich gespeichert.'));
                        return $this->redirect([$url]);
                    } else {
                        $transaction->rollBack();
                        Yii::$app->session->addFlash('error', Yii::t('app', 'Fehler beim Speichern der Frage.'));
                    }
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    Yii::error('Error saving question: ' . $e->getMessage(), 'application');
                    Yii::$app->session->addFlash('error', Yii::t('app', 'Ein Fehler ist aufgetreten: {0}', [$e->getMessage()]));
                }
            }
            
            // Safely get main questions array
            try {
                $mainQuestionsArray = ElearningQuestion::findAllMainQuestionsByElearningId($elearningModel->id, $elearningQuestionModel->id);
                if (!empty($mainQuestionsArray)) {
                    $mainQuestionsArray[0] = 'Hauptfrage';
                }
            } catch (\Exception $e) {
                Yii::error('Error loading main questions: ' . $e->getMessage(), 'application');
                $mainQuestionsArray = [0 => 'Hauptfrage']; // Fallback
            }
            
            // Render view
            return $this->render('update', [
                'elearningQuestionModel' => $elearningQuestionModel,
                'messageElearningQuestionTitleModel' => $messageElearningQuestionTitleModel,
                'messageElearningQuestionWissenFrageModel' => $messageElearningQuestionWissenFrageModel,
                'messageElearningQuestionAnswerFieldModel' => $messageElearningQuestionAnswerFieldModel,
                'messageElearningQuestionAnswerHelpModel' => $messageElearningQuestionAnswerHelpModel,
                'answerGroupModel' => $answerGroupModel,
                'answerTypes' => ElearningAnswerGroup::getAnswerTypes(),
                'elearningModel' => $elearningModel,
                'mainQuestionsArray' => $mainQuestionsArray,
                'questionsArray' => array(),
                'visibilityRules' => []
            ]);
        } catch (\Exception $e) {
            // Catch any unhandled exceptions
            Yii::error('Unhandled exception in actionUpdate: ' . $e->getMessage() . "\n" . $e->getTraceAsString(), 'application');
            Yii::$app->session->addFlash('error', Yii::t('app', 'Ein unerwarteter Fehler ist aufgetreten.'));
            return $this->redirect(['elearning/index']);
        }
    }



    /**
     * Change the sort order of a question
     *
     * @param int $id
     * @return bool|string
     */
    public function actionChangeSort(int $id)
    {
        // We serve json
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Get post data
        $post = Yii::$app->request->post();
        $sort = intval(ArrayHelper::getValue($post, 'sort', 0));

        // Load question
        if (!$elearningQuestionModel = ElearningQuestion::findById($id)) {
            return AjaxCalls::returnError([Yii::t("error", "Frage nicht gefunden")]);
        }

        $elearningQuestionModel->sort = $sort;

        if ($elearningQuestionModel->save()) {
            return true;
        } else {
            return AjaxCalls::returnError([Yii::t("error", "Frage konnte nicht gespeichert werden")]);
        }
    }
    
    /**
     * Archive question by id; call action as ajax post request
     *
     * @param int $id
     *
     * @return bool
     * @throws \yii\db\Exception
     */
    public function actionDelete(int $id)
    {
        // We serve json
        Yii::$app->response->format = Response::FORMAT_JSON;

        $archiveAll = ElearningQuestion::archiveAll([
            'id' => $id
        ]);
        
        if ($archiveAll === true) {
            return true;
        } else {
            return AjaxCalls::returnError($archiveAll);
        }
    }

    /**
     * @param $elearningQuestionModel ElearningQuestion
     * @param $answerGroupModel ElearningAnswerGroup
     *
     * @return string
     * @throws \yii\db\Exception
     */
    private function handleQuestionsPost(&$elearningQuestionModel, &$answerGroupModel)
    {
        // Get post data
        $post = Yii::$app->request->post();
        if ($post['ElearningQuestion']['main_question'] == '')
            $post['ElearningQuestion']['main_question'] = 0;

            // Begin process as transaction

        

        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();

        // Prepare error array
        $errors = [];

        // Lets try to save the question
        try {
            // Load question post data into model

            
            if ($elearningQuestionModel->load($post) && $elearningQuestionModel->save()) {
                
                
                
                
                // Preserve latest answer/field type
                $lastAnswerType = $answerGroupModel->answer_type;

                // Load answer group post data into model
                $answerGroupModel->load($post);

                $answerGroupModel->question_id = $elearningQuestionModel->id;
                $answerGroupModel->answer_type = intval($answerGroupModel->answer_type);
                
                // Save answer group
                if ($answerGroupModel->save()) {

                    
                   
                   // Delete old translation fields of answer fields if type changed
            


                    // Delete old answer fields if type changed
                    if (intval($answerGroupModel->answer_type) !== $lastAnswerType) {
                        $answerGroupModel->changedFieldType = true;
                    }

                    //array containing assignments between temp uuids and their ids after entry was created
                    $fieldQuestionnaireRelationIds = [];
                    // Handle saving answer fields and get errors if returned
                   $errors = array_merge($errors, $answerGroupModel->handleAnswerFieldsUpdate(
                        ArrayHelper::getValue($post, 'answerFields'),
                        $fieldQuestionnaireRelationIds,
                        ArrayHelper::getValue($post, 'answerStatus'),
                        ArrayHelper::getValue($post, 'answerHelp')
                    ));

               
             

                 // *****************************************************************************************                    

                } else {
                    // Add question errors to actions errors
                    $errors = array_merge($errors, $answerGroupModel->getErrorSummary(true));
                }
            } else {
                // Add question errors to actions errors
                $errors = array_merge($errors, $elearningQuestionModel->getErrorSummary(true));
            }
        } catch (\Throwable $t) {
            // Log this failure
            Yii::error("Received error in questions controller: {$t->getMessage()}");

            // Add message to errors
            $errors[] = Yii::t(
                'app',
                'Es ist ein Systemfehler bei der Speicherung aufgetreten. Der Administrator wurde informiert.'
            );
        }

        // Show errors if there were errors
        if (count((array)$errors)) {
            // Rollback changes
            $transaction->rollBack();

            // Return error widget for display
            Yii::$app->session->addFlash(
                'error',
                $errors
                );

        } else {
            // No errors occured
            $transaction->commit();

            // Return nothing; we want to close the modal
            return True;
        }
    }



   


    /**
      * delete the translation in DB of SourceMessage from AnswerFields
      *
      * @param array $fields
      * @param array $userUploadEnabled
      * @param array $userUploadHelp
      *
      * @return array
     */

    public static function deleteTranslationAnswerFields () 
    {
        //Yii::info("inside deleteTranslationAnswerFields " );

        // Delete old translation fields of answer fields if type changed
       if ($archivedIds = ElearningAnswerField::find()->where(['archived' => 1])->all()) {

        foreach ($archivedIds as $archivedId)
        {
            
            $translationCategoryAnswerField = SourceMessage::getTranslationCategory( $archivedId->id, "elearning_question", "answer_field" );
            $translationCategoryAnswerHelp = SourceMessage::getTranslationCategory( $archivedId->id, "elearning_question", "answer_help" );
            if ($AnswerFieldToDelete = SourceMessage::find()->where([ 'category' => $translationCategoryAnswerField ])->one()) 
            {
                $AnswerFieldToDelete->delete();

            }

            if ( $AnswerHelpToDelete = SourceMessage::find()->where([ 'category' => $translationCategoryAnswerHelp ])->one())
            {
                $AnswerHelpToDelete->delete();

            }
            

            
        
           
           
        }

       }
        
     
    }


      /**
      * delete the translation in DB of SourceMessage from AnswerFields
      *
      * @param array $fields
      * @param array $userUploadEnabled
      * @param array $userUploadHelp
      *
      * @return array
     */

    public static function deleteTranslationElearningQuestion () 
    {
        //Yii::info("inside deleteTranslationElearningQuestion " );

        // Delete old translation fields of answer fields if type changed
       if ($archivedIds = ElearningQuestion::find()->where(['archived' => 1])->all()) {

        foreach ($archivedIds as $archivedId)
        {
            
           
            $translationCategoryTitle = SourceMessage::getTranslationCategory(  $archivedId->id, "elearning_question", "title" );
            $translationCategoryWissenFrage = SourceMessage::getTranslationCategory( $archivedId->id, "elearning_question", "wissen_frage" );
     
            
            
            if ($TitleToDelete = SourceMessage::find()->where([ 'category' => $translationCategoryTitle  ])->one()) 
            {
                $TitleToDelete->delete();

            }

            if ( $WissenFrageToDelete = SourceMessage::find()->where([ 'category' =>$translationCategoryWissenFrage])->one())
            {
                $WissenFrageToDelete->delete();

            }
            

            
        
           
           
        }

       }
        
     
    }


         
    
}    

