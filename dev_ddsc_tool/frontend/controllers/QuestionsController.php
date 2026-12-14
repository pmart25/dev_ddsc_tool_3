<?php
namespace frontend\controllers;
 
use common\models\AnswerField;
use common\models\AnswerGroup;
use common\models\Document;
use common\models\gii\QuestionnairesHasQuestions;
use common\models\gii\QuestionnairesHasStatus;
use common\models\gii\QuestionsCategories;
use common\models\Question;
use common\models\QuestionDocument;
use common\models\Questionnaire;
use common\models\QuestionVisibilityRule;
use common\models\QuestionsHasMindmapShorttext;
use common\models\MindmapQuestionShorttext;
use common\models\MindmapAnswerShorttext;
use common\models\Labels;
use common\models\User;
use frontend\models\AjaxCalls;
use frontend\models\SourceMessage;
use frontend\models\Message;
use frontend\components\QuestionnairesStatus;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\Response;
use yii\helpers\VarDumper;
use yii\web\BadRequestHttpException;



/**
 * QuestionsController implements the CRUD actions for Question model.
 */
class QuestionsController extends Controller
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
                    'create' => ['POST'],
                    'update' => ['POST'],
                    'delete' => ['POST'],
                    'change-sort' => ['POST'],
                    'delete-category' => ['POST'],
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
                        'actions' => ['list'],
                        'roles'   => ['listQuestion'],
                    ],
                    [
                        'allow'   => true,
                        'actions' => ['listcategories'],
                        'roles'   => ['listQuestion'],
                    ],
                    [
                        'allow'   => true,
                        'actions' => ['create', 'create-category', 'assign', 'update-category'],
                        'roles'   => ['createQuestion'],
                    ],
                    [
                        'allow'   => true,
                        'actions' => ['update', 'change-sort'],
                        'roles'   => ['updateQuestion'],
                    ],
                    [
                        'allow'   => true,
                        'actions' => ['delete', 'delete-category'],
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
     * Questions for display in questionnaire view
     *
     * @return string
     */
    public function actionIndex()
    {
 
         //multilanguage support
         Yii::$app->language =  User::getLanguage(Yii::$app->user->id);
         
        // Unset layout; this page will be embedded in a modal
        $this->layout = false;
 
        // Get post data
        $post = Yii::$app->request->post();
 
        // Get questionnaire id from post
        $questionnaireId = intval(ArrayHelper::getValue($post, 'questionnaireId'));
 
        // Get questionnaire to determine if it's made from a template
        $questionnaire = Questionnaire::findById($questionnaireId);
 
        $questionnaireQuestionsId = $questionnaireId;
        //if ($questionnaire->template_id) {
            // Use template id to load the questions
            //$questionnaireQuestionsId = $questionnaire->template_id;
        //}
 
        // Get questionnaire id from post
        if (!$questions = Question::findQuestionsByQuestionnaireId2($questionnaireQuestionsId, $questionnaireId)) {
            return '';
        }
 
        // Check if questions exist
        if (!is_array($questions) || !count((array)$questions)) {
            return '';
        }
 
        return $this->render('index', [
            'questionnaire' => Questionnaire::findById($questionnaireId),
            'questions' => $questions
        ]);
    }
 
    /**
     * Questions for display in questionnaire view
     *
     * @return string
     */
    public function actionList()
    {
 
        $searchModel = new Question();
 
        $dataProvider = $this->search(Yii::$app->request->queryParams);
 
        return $this->render('list', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
        ]);
    }
 
    /**
     * Questions list for display in to choose for Questionnaire
     *
     * @param int $id of questionnaire
     * @return string
     */
    public function actionAssign(int $id)
    {
        
        
        //Yii::info("inside actionAssign");
        
        // Load questionnaire
        if (!$questionnaireModel = Questionnaire::findById($id)) {
            return $this->goHome();
        }
 
        // Get post data
        $postData = Yii::$app->request->post();

        //Yii::info("inside actionAssign after");
 
        if (!empty($postData) && isset($postData['questionslist'])) {
 
            $questionslist = $postData['questionslist'];
 
            if (!empty($questionslist)) {
 
                foreach ($questionslist as $question)
                {
                    //Add question id into the questionnaires has question table if not exist
                    if (isset($question) && $question > 0) {
 
                        // check if this if already exist
                        //Yii::info("check if this if already exist");
                        if (!Question::checkQuestionnairesHasQuestionsExistence($question, $questionnaireModel->id))
                        {
                            //Yii::info("ready for save in action Assign");
                            if(!$this->addQuestionnairesHasQuestions($question, $questionnaireModel->id))
                               {
                                 Yii::$app->session->setFlash('error', Yii::t('app', 'Beim Speichern von Frage ist ein Fehler aufgetreten.'));
                               }
                               
                            
                                
                        } 
                    }
                }
                //$this->changeAllQuestionnairesHasStatus(  $questionnaireModel->id );
                Yii::$app->session->setFlash('success', Yii::t('app', 'Fragenliste erfolgreich zu diesem Fragebogen hinzugefügt.'));
                return $this->redirect('/questions/assign/'.$questionnaireModel->id);
 
            }
        }
 
        $searchModel = new Question();
 
        $dataProvider = $this->searchAssign(Yii::$app->request->queryParams, $questionnaireModel->id);
 
        return $this->render('assign', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
            'questionnaireModel' => $questionnaireModel
        ]);
    }
 
     /**
     * Create active data provider with filtered view from search model
     *
     * @param $params
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        // Build query based on admin user role
        $query = null;
        // $query = Company::find()->with('industry');
        $query = Question::find()
        ->alias('q')
        ->leftJoin(
            QuestionsCategories::tableName() . ' c',
            'c.id = q.category_id'
            )
        ->where(['q.archived' => 0]);
 
        // Filter by params
        if (!empty($params))
        {
            $QuestionTitleName = Yii::$app->getRequest()->getQueryParam('Question');
            if(isset($QuestionTitleName) && is_array($QuestionTitleName))
            {

                // Filter by company name
                if(isset($QuestionTitleName['title']))
                    $query->andFilterWhere(['like', 'q.title', $QuestionTitleName['title']]);
 
                // Filter by industry name
                if(isset($QuestionTitleName['category_id']))
                    $query->andFilterWhere(['like', 'c.name', $QuestionTitleName['category_id']]);
 
            }
 
        }
 
        // Create the data provider for the table
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10
            ]
        ]);
 
        return $dataProvider;
    }
 
    /**
     * Create active data provider with filtered view from search model
     *
     * @param $params
     * @param $id questionnaire
     * @return ActiveDataProvider
     */
    public function searchAssign($params, $id)
    {
        // Build query based on admin user role
        $query = null;
       // $query = Company::find()->with('industry');
        

        //$query = Question::find()->where([ "=", "archived", 0 ])->one();
        
        
        $query = Question::find()
        ->distinct()
        ->alias('q')
        ->leftJoin(
            QuestionsCategories::tableName() . ' c',
            'c.id = q.category_id'
            )
        ->leftJoin(
            QuestionnairesHasQuestions::tableName() . ' qhq',
            'qhq.question_id = q.id'
            )
        ->where([
            'AND',
            [ '=', 'q.archived', 0 ],
          ]);
       
        
            // Filter by params
            if (!empty($params))
            {
                $QuestionTitleName = Yii::$app->getRequest()->getQueryParam('Question');
                
                
                if(isset($QuestionTitleName) && is_array($QuestionTitleName))
                {
                    // Filter by company name
                    if(isset($QuestionTitleName['title']))
                        $query->andFilterWhere(['like', 'q.title', $QuestionTitleName['title']]);
 
                    // Filter by industry name
                    if(isset($QuestionTitleName['category_id']))
                        $query->andFilterWhere(['like', 'c.name', $QuestionTitleName['category_id']]);
 
                }
                
 
            }
 
            // Create the data provider for the table
            $dataProvider = new ActiveDataProvider([
                'query' => $query,
                'pagination' => [
                    'pageSize' => 10
                ]
            ]);
 
            return $dataProvider;
    }
    /**
     * Questions Categoies list
     *
     * @return string
     */
    public function actionListcategories()
    {
 
        $searchModel = new QuestionsCategories();
 
        $dataProvider = $this->searchCatgories(Yii::$app->request->queryParams);
 
        return $this->render('listcategories', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
        ]);
    }
 
    /**
     * Create active data provider with filtered view from search model
     *
     * @param $params
     * @return ActiveDataProvider
     */
    public function searchCatgories($params)
    {
        // Build query based on admin user role
        $query = null;
 
        $query = QuestionsCategories::find()
        ->alias('q')
        ->orderBy([
            'q.name' => SORT_ASC,
        ]);
 
        // Filter by params
        if (!empty($params))
        {
            $QuestionTitleName = Yii::$app->getRequest()->getQueryParam('Question');
            if(isset($QuestionTitleName) && is_array($QuestionTitleName))
            {
                // Filter by company name
                if(isset($QuestionTitleName['name']))
                    $query->andFilterWhere(['like', 'q.name', $QuestionTitleName['name']]);
            }
 
        }
 
            // Create the data provider for the table
            $dataProvider = new ActiveDataProvider([
                'query' => $query,
                'pagination' => [
                    'pageSize' => 10
                ]
            ]);
 
            return $dataProvider;
    }
 
    /**
     * @return string
     * @throws \yii\db\Exception
     */
    public function actionCreate()
    {
        // Unset layout; this page will be embedded in a modal
        $this->layout = false;
 
        // Get post data
        $post = Yii::$app->request->post();
        
 
        // Begin with new question and answer group
        $questionModel = new Question();
        $questionModel->scenario = Question::SCENARIO_FORM_CREATE;
        $questionnaire_id = ArrayHelper::getValue($post, 'questionnaireId');
 
        $answerGroupModel = new AnswerGroup();
        $answerGroupModel->scenario = AnswerGroup::SCENARIO_FORM_CREATE;



        // define Messages
        
        $messageQuestionTitleModel = new Message;
        $messageQuestionTitleModel->translation = "";

        $messageQuestionInfoTextModel = new Message;
        $messageQuestionInfoTextModel->translation = "";

        $messageQuestionVideoUrlModel = new Message;
        $messageQuestionVideoUrlModel->translation = "";

        $messageAnswerFieldTitleModel = new Message;
        $messageAnswerFieldTitleModel->translation = "";

        $messageAnswerFieldUserUploadInfoModel = new Message;
        $messageAnswerFieldUserUploadInfoModel->translation = "";
 
        /*
         * Handle submission
         */
 
        if (ArrayHelper::getValue($post, 'save') == 1) {
            $result = $this->handleQuestionsPost($questionModel, $answerGroupModel, $questionnaire_id);
           
            $id = $questionModel->id;

            

            $translationCategoryTitle = SourceMessage::getTranslationCategory( $id, "question", "title" );
            $translationCategoryInfoText = SourceMessage::getTranslationCategory( $id, "question", "info_text" );
            $translationCategoryVideoUrl = SourceMessage::getTranslationCategory( $id, "question", "vimeo_video_url" );
            $translationCategoryAnswerFieldTitle = SourceMessage::getTranslationCategory( $id, "question", "answer_field" );
            $translationCategoryAnswerFieldUserUploadInfo = SourceMessage::getTranslationCategory( $id, "question", "user_upload_info" );
        
            //create a sourceMessage

            


          
            //$sourceMessageQuestionTitle

            $sourceMessageQuestionTitle = new SourceMessage;
            $sourceMessageQuestionTitle->category = $translationCategoryTitle;
            $sourceMessageQuestionTitle->message = $post['Question']['title'];
            $sourceMessageQuestionTitle->save();
            $messageQuestionTitleModel = new Message;
            $messageQuestionTitleModel->id = $sourceMessageQuestionTitle->id;
            $messageQuestionTitleModel->language = "en";
            $messageQuestionTitleModel->translation = $post['Message'][1]['translation'];
            $messageQuestionTitleModel->save();


            
            //$sourceMessageQuestionInfoText

            $sourceMessageQuestionInfoText = new SourceMessage;
            $sourceMessageQuestionInfoText->category = $translationCategoryInfoText;
            $sourceMessageQuestionInfoText->message = $post['Question']['info_text'];
            $sourceMessageQuestionInfoText->save();
            $messageQuestionInfoTextModel = new Message;
            $messageQuestionInfoTextModel->id = $sourceMessageQuestionInfoText->id;
            $messageQuestionInfoTextModel->language = "en";
            $messageQuestionInfoTextModel->translation = $post['Message'][2]['translation'];
            $messageQuestionInfoTextModel->save();



            //$sourceMessageQuestionVideoUrl

            $sourceMessageQuestionVideoUrl = new SourceMessage;
            $sourceMessageQuestionVideoUrl->category = $translationCategoryVideoUrl;
            $sourceMessageQuestionVideoUrl->message = $post['Question']['vimeo_video_url'];
            $sourceMessageQuestionVideoUrl->save();
            $messageQuestionVideoUrlModel = new Message;
            $messageQuestionVideoUrlModel->id = $sourceMessageQuestionVideoUrl->id;
            $messageQuestionVideoUrlModel->language = "en";
            $messageQuestionVideoUrlModel->translation = $post['Message'][3]['translation'];
            $messageQuestionVideoUrlModel->save();

            //$sourceMessageQuestionAnswerFieldTitle[$key] 

                    

            if ( isset($post['answerFields']['create'] ))
            {

                $arr_key_create = array_keys($post['answerFields']['create']);
                foreach ($arr_key_create as  $key => $arrayName )
                {
                
                $translationCategoryAnswerField = SourceMessage::getTranslationCategory( $id, "question", "answer_field_".$key );
                
                $sourceMessageQuestionAnswerFieldTitle = new SourceMessage;
                $sourceMessageQuestionAnswerFieldTitle->category = $translationCategoryAnswerField;
                $sourceMessageQuestionAnswerFieldTitle->message = $post['answerFields']['create'][$arrayName];
                $sourceMessageQuestionAnswerFieldTitle->save();
                $messageAnswerFieldTitleModel = new Message;
                $messageAnswerFieldTitleModel->id = $sourceMessageQuestionAnswerFieldTitle->id;
                $messageAnswerFieldTitleModel->language = "en";
                $messageAnswerFieldTitleModel->translation = $post['Message']['create']['answerField'][$arrayName]; //Message[create][answerField][__new__]
                $messageAnswerFieldTitleModel->save();
                

                } //.foreach -->

            } //end if
            
            //$sourceMessageAnswerFieldUserUploadInfo[$key] 

            $arr_key_create = array_keys($post['userUploadInfo']);
            $arr_key_create = array_reverse($arr_key_create);
            array_pop($arr_key_create);
            $arr_key_create = array_reverse($arr_key_create);

            if ( isset($post['userUploadInfo']['text'] ))
            {

           
                foreach ($arr_key_create as  $key => $arrayName )
                {


                $translationCategoryAnswerFieldUserUploadInfo = SourceMessage::getTranslationCategory( $id, "question", "user_upload_info_".$key );
                $sourceMessageQuestionAnswerFieldUserUploadInfoTitle = new SourceMessage;
                $sourceMessageQuestionAnswerFieldUserUploadInfoTitle->category = $translationCategoryAnswerFieldUserUploadInfo;
                $sourceMessageQuestionAnswerFieldUserUploadInfoTitle->message = $post['userUploadInfo'][$arrayName];;
                $sourceMessageQuestionAnswerFieldUserUploadInfoTitle->save();
                $sourceMessageQuestionAnswerFieldUserUploadInfoTitle = SourceMessage::find()->where([ "category" => $translationCategoryAnswerFieldUserUploadInfo ])->one();
                $messageAnswerFieldUserUploadInfoTitleModel = new Message;
                $messageAnswerFieldUserUploadInfoTitleModel->id = $sourceMessageQuestionAnswerFieldUserUploadInfoTitle->id;
                $messageAnswerFieldUserUploadInfoTitleModel->language = "en";
                $messageAnswerFieldUserUploadInfoTitleModel->translation = $post['Message']['create']['answerHelp'][$arrayName];
                $messageAnswerFieldUserUploadInfoTitleModel->save();
                } 
                //.foreach -->

            } //end if
            



            if ($result)
            {
                Yii::$app->session->setFlash('success', Yii::t('app', 'Diese Frage wurde erfolgreich gespeichert.'));
                return "";
            }
        }
 
        // Get questions categories for form
        $questionsCategories = QuestionsCategories::find()->orderBy(['name' => SORT_ASC])->asArray()->all();
        $questionsCategories = ArrayHelper::map($questionsCategories, 'id', 'name');
 
        /** @var Document[] $documents */
        $documents = Document::find()->select([Document::FIELD_ID, Document::FIELD_NAME, Document::FIELD_FOLDER_ID])->all();
 
        $documentSelection = [];
 
        foreach ($documents as $document)
        {
            $path = [];
 
            $currentFolder = $document->folder;
            array_unshift($path, $currentFolder->name);
 
            while ($currentFolder->parent)
            {
                $currentFolder = $currentFolder->parent;
                array_unshift($path, $currentFolder->name);
            }
 
            $documentSelection[$document->id] = $document->name . ' (' . implode('/', $path) . ')';
        }
 
        // Render view
        return $this->renderAjax('create', [
            'questionModel' => $questionModel,
            'messageQuestionTitleModel' => $messageQuestionTitleModel,
            'messageQuestionInfoTextModel' => $messageQuestionInfoTextModel,
            'messageQuestionVideoUrlModel' => $messageQuestionVideoUrlModel,
            'messageAnswerFieldTitleModel'  => $messageAnswerFieldTitleModel,
            'messageAnswerFieldUserUploadInfoModel' => $messageAnswerFieldUserUploadInfoModel,
            'answerGroupModel' => $answerGroupModel,
            'questionsCategories' => $questionsCategories,
            'answerTypes' => AnswerGroup::getAnswerTypes(),
            'questionnairesArray' => Questionnaire::getOthersQuestionnairesAsArray($questionnaire_id),
            'questionsArray' => Question::findQuestionsWithAnswerFields(),
            'visibilityRules' => [],
            'documents' => $documentSelection
            
        ]);
    }
 
    /**
     * Create new Category for Questions
     * @return string
     * @throws \yii\db\Exception
     */
    public function actionCreateCategory()
    {
        // Unset layout; this page will be embedded in a modal
        $this->layout = false;
 
        // Get post data
        $post = Yii::$app->request->post();
 
        if (!empty($post) && isset($post['QuestionsCategories']) && isset($post['QuestionsCategories']['name'])) {
 
            $category = $post['QuestionsCategories']['name'];
 
            if (isset($category) && $category != '') {
                $this->addQuestionsCategory($category);
            }
            Yii::$app->session->setFlash('success', Yii::t('app', 'Die Fragenkategorie wurde erfolgreich hinzugef�gt.'));
 
        }else{
            Yii::$app->session->setFlash('error', Yii::t('app', 'Beim Speichern von Fragenkategorie ist ein Fehler aufgetreten.'));
 
        }
        return $this->redirect('/questions/listcategories/');
    }
 
    /**
     * Update Category for Questions
     * @return string
     * @throws \yii\db\Exception
     */
    public function actionUpdateCategory(int $id)
    {
 
        // Load user
        $categoryModel = QuestionsCategories::find($id)->Where(['id' => $id])->limit(1)->one();
 
        if (!$categoryModel) {
            return $this->redirect('/questions/listcategories/');
        }
        // Get post data
        $post = Yii::$app->request->post();
 
        if (!empty($post) && isset($post['QuestionsCategories']) && isset($post['QuestionsCategories']['name'])) {
 
            $categoryName = $post['QuestionsCategories']['name'];
 
            if (isset($categoryName) && $categoryName != '') {
 
                $categoryModel->name = $categoryName;
                $categoryModel->save();
            }
            Yii::$app->session->setFlash('success', Yii::t('app', 'Die Fragenkategorie wurde erfolgreich aktualisiert.'));
            return $this->redirect('/questions/listcategories/');
 
        }
 
        // Render view
        return $this->render('updatecategory', [
            'categoryModel' => $categoryModel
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
        $this->layout = false;
 
        // Get post data
        $post = Yii::$app->request->post();

        //VarDumper::dump($post);
        //Yii::info(VarDumper::export($post));


        /* get message Categories */
        $translationCategoryTitle = SourceMessage::getTranslationCategory( $id, "question", "title" );
        $translationCategoryInfoText = SourceMessage::getTranslationCategory( $id, "question", "info_text" );
        $translationCategoryVideoUrl = SourceMessage::getTranslationCategory( $id, "question", "vimeo_video_url" );
        $translationCategoryAnswerFieldTitle = SourceMessage::getTranslationCategory( $id, "question", "answer_field" );
        $translationCategoryAnswerFieldUserUploadInfo = SourceMessage::getTranslationCategory( $id, "question", "user_upload_info" );
        
        /* end get message Categores */
      
 
        // Load question

        if (!$questionModel = Question::findById($id)) {
            return AjaxCalls::returnError([Yii::t("error", "Frage nicht gefunden")]);
        }
       
        $questionModel->scenario = Question::SCENARIO_FORM_UPDATE;
        if(!$questionnaire_id = ArrayHelper::getValue($post, 'questionnaireId'))
            $questionnaire_id = 0;
 




        // Load answer group
        $answerGroupModel = AnswerGroup::ensureAnswerGroupForQuestionId($questionModel->id);
        $answerGroupModel->scenario = AnswerGroup::SCENARIO_FORM_UPDATE;
        $numberAnswerFields = count($answerGroupModel->answerFields);



        /* START NEW APPROACH */



       //$question->title


        $sourceMessageQuestionTitle = SourceMessage::find()->where([ "category" => $translationCategoryTitle])->one();

        if (isset($sourceMessageQuestionTitle)) {
            $messageQuestionTitleModel = Message::findIdentity($sourceMessageQuestionTitle->id);  
        
        } else {
          $messageQuestionTitleModel = new Message;
          $messageQuestionTitleModel->translation = "";
        }



       //$question->info_text

        $sourceMessageQuestionInfoText = SourceMessage::find()->where([ "category" => $translationCategoryInfoText])->one();


        if (isset($sourceMessageQuestionInfoText)) {
          $messageQuestionInfoTextModel = Message::findIdentity($sourceMessageQuestionInfoText->id);
        } else {
          $messageQuestionInfoTextModel = new Message;
          $messageQuestionInfoTextModel->translation = "";
        }


       //$question->vimeo_video_url

       $sourceMessageQuestionVideoUrl = SourceMessage::find()->where([ "category" => $translationCategoryVideoUrl])->one();

       if (isset($sourceMessageQuestionVideoUrl)) {
         $messageQuestionVideoUrlModel = Message::findIdentity($sourceMessageQuestionVideoUrl->id);
       } else {
         $messageQuestionVideoUrlModel = new Message;
         $messageQuestionVideoUrlModel->translation = "";
       }



      //$answerField->title
      
      
        //Get AnswerFieldGroup
        $answerFieldModel = AnswerField::find()->where([ 'answer_group_id'  => $answerGroupModel->id ])->all();
     
        //check if question  has answerFields

       if ($answerGroupModel->answer_type != 6 || $answerGroupModel )
       {
     
            foreach($answerGroupModel->answerFields as $key => $answerField ) {
                
                $translationCategoryAnswerFieldTitle = SourceMessage::getTranslationCategory( $id, "question", "answer_field_".$key );
                $sourceMessageQuestionAnswerFieldTitle[$key] = SourceMessage::find()->where([ "category" => $translationCategoryAnswerFieldTitle ])->one();
                
                if (isset($sourceMessageQuestionAnswerFieldTitle[$key])) {
                $messageAnswerFieldTitleModel[$key] = Message::findIdentity($sourceMessageQuestionAnswerFieldTitle[$key]->id);
                } else {
                $messageAnswerFieldTitleModel[$key] = new Message;
                $messageAnswerFieldTitleModel[$key]->translation = "";
                } 

                
                
            }   
          
           
        
        
            
            //$answerField->user_upload_info



            $answerFieldModel = AnswerField::find()->where([ 'answer_group_id'  => $answerGroupModel->id ])->all();


        
            foreach($answerGroupModel->answerFields as $key => $answerField ) {
                
                // array_push($translationCategoryUserUploadInfo, SourceMessage::getTranslationCategory( $id, "question", "user_upload_info".($key)) );
                $translationCategoryAnswerFieldUserUploadInfo = SourceMessage::getTranslationCategory( $id, "question", "user_upload_info_".$key );
                $sourceMessageQuestionAnswerFieldUserUploadInfo[$key] = SourceMessage::find()->where([ "category" => $translationCategoryAnswerFieldUserUploadInfo ])->one();
                 
                             
                if (isset($sourceMessageQuestionAnswerFieldUserUploadInfo[$key])) {
                    $messageAnswerFieldUserUploadInfoModel[$key] = Message::findIdentity($sourceMessageQuestionAnswerFieldUserUploadInfo[$key]->id);
                } else {
                $messageAnswerFieldUserUploadInfoModel[$key] = new Message;
                $messageAnswerFieldUserUploadInfoModel[$key]->translation = "";
                } 

                
                
            }

          
        } else { //if
            $messageAnswerFieldTitleModel = new Message;
            $messageAnswerFieldTitleModel->translation = "";
            $messageAnswerFieldUserUploadInfoModel = new Message;
            $messageAnswerFieldUserUploadInfoModel->translation = "";
            
        }    //end else if
   
        /*end Question Translation */


        //add mindmap rules



       //mindMapQuestionModel

        if ( !$mindMapQuestionModel = MindMapQuestionShorttext::find()->where([ "question_id" => $questionModel->id ])->one()) {
     
     
             //lets see if it will be coming something
             $mindMapQuestionModel = new MindmapQuestionShorttext;
             $mindMapQuestionModel->question_id = $questionModel->id;
             $mindMapQuestionModel->short_text = "";
             $mindMapQuestionModel->info_text = "";

        }
       

        //mindMapAnswerModel

            //lets see if it will be coming something
            foreach($answerGroupModel->answerFields as $key => $answerField ) {
                

               
                    $mindMapAnswerModel[$key] = new MindmapAnswerShorttext;
                    $mindMapAnswerModel[$key]->question_id = $questionModel->id;
                    $mindMapAnswerModel[$key]->answer_field_id = $answerField->id;
                    $mindMapAnswerModel[$key]->short_text = "";
                    $mindMapAnswerModel[$key]->icon = "";
                

            }

               
            //lets see if it will be coming something
            foreach($answerGroupModel->answerFields as $key => $answerField ) {
                

                $mindMapAnswerModel[$key] = MindmapAnswerShorttext::find()->where([ "answer_field_id" => $answerField->id ])->one();
                
                if (!isset($mindMapAnswerModel[$key])) {
                
                    $mindMapAnswerModel[$key] = new MindmapAnswerShorttext;
                    $mindMapAnswerModel[$key]->question_id = $questionModel->id;
                    $mindMapAnswerModel[$key]->answer_field_id = $answerField->id;
                    $mindMapAnswerModel[$key]->short_text = "";
                    $mindMapAnswerModel[$key]->icon = "";
                } 
                

            }

       


      
        /*
         * Handle submission
         */
 
        if (ArrayHelper::getValue($post, 'save') == 1) {
            

            $result = $this->handleQuestionsPost($questionModel, $answerGroupModel);
            $result = $this->handleMindMapPost($mindMapQuestionModel, $mindMapAnswerModel, $questionModel, $answerGroupModel);
          
                     
            
            $post = Yii::$app->request->post();
      
            /*
            $sourceMessageQuestionTitle 
            $sourceMessageQuestionInfoText
            $sourceMessageQuestionVideoUrl
            $sourceMessageQuestionAnswerFieldTitle[$key] 
            $sourceMessageAnswerFieldUserUploadInfo[$key] 

            $translationCategoryTitle = SourceMessage::getTranslationCategory( $id, "question", "title" );
            $translationCategoryInfoText = SourceMessage::getTranslationCategory( $id, "question", "info_text" );
            $translationCategoryVideoUrl = SourceMessage::getTranslationCategory( $id, "question", "vimeo_video_url" );
            $translationCategoryAnswerFieldTitle = SourceMessage::getTranslationCategory( $id, "question", "answer_field" );
            $translationCategoryAnswerFieldUserUploadInfo = SourceMessage::getTranslationCategory( $id, "question", "user_upload_info" );
        
            */

                        
            // $sourceMessageQuestionTitle 
            
            if(is_null($sourceMessageQuestionTitle))
            {
               
                
                $sourceMessageQuestionTitle = new SourceMessage;
                $sourceMessageQuestionTitle->category = $translationCategoryTitle;
                $sourceMessageQuestionTitle->message = $post['Question']['title'];
                $sourceMessageQuestionTitle->save();
                $sourceMessageQuestionTitle = SourceMessage::find()->where([ "category" => $translationCategoryTitle])->one();
                $messageQuestionTitleModel = new Message;
                $messageQuestionTitleModel->id = $sourceMessageQuestionTitle->id;
                $messageQuestionTitleModel->language = "en";
                $messageQuestionTitleModel->translation = $post['Message'][1]['translation'];
                $messageQuestionTitleModel->save();
  
            } else {  
  
              
                if(!empty($post['Message'][1]['translation']))
                {
           
                $sourceMessageQuestionTitle->message = $post['Question']['title'];
                $sourceMessageQuestionTitle->category = $translationCategoryTitle;
                $sourceMessageQuestionTitle->save();
                $messageQuestionTitleModel = Message::findIdentity($sourceMessageQuestionTitle->id);
                $messageQuestionTitleModel->translation = $post['Message'][1]['translation'];
                $messageQuestionTitleModel->save();
                }   
  
            }

            // $sourceMessageQuestionInfoText

            if(is_null($sourceMessageQuestionInfoText) && !empty($post['Question']['info_text']))
            {
                $sourceMessageQuestionInfoText = new SourceMessage;
                $sourceMessageQuestionInfoText->category = $translationCategoryInfoText;
                $sourceMessageQuestionInfoText->message = $post['Question']['info_text'];
                $sourceMessageQuestionInfoText->save();
                $sourceMessageQuestionInfoText = SourceMessage::find()->where([ "category" => $translationCategoryInfoText])->one();
                $messageQuestionInfoTextModel = new Message;
                $messageQuestionInfoTextModel->id = $sourceMessageQuestionInfoText->id;
                $messageQuestionInfoTextModel->language = "en";
                $messageQuestionInfoTextModel->translation = $post['Message'][2]['translation'];
                $messageQuestionInfoTextModel->save();
  
            } else {  
  
                if(!empty($post['Question']['info_text']))
                {
                    $sourceMessageQuestionInfoText->message = $post['Question']['info_text'];
                    $sourceMessageQuestionInfoText->category = $translationCategoryInfoText;
                    $sourceMessageQuestionInfoText->save();
                    $messageQuestionInfoTextModel = Message::findIdentity($sourceMessageQuestionInfoText->id);
                    $messageQuestionInfoTextModel->translation = $post['Message'][2]['translation'];
                    $messageQuestionInfoTextModel->save();
      

                }
                
  
            }
            
            // $sourceMessageQuestionVideoUrl


            if(is_null($sourceMessageQuestionVideoUrl) && !empty($post['Question']['vimeo_video_url']))
            {

                $sourceMessageQuestionVideoUrl = new SourceMessage;
                $sourceMessageQuestionVideoUrl->category = $translationCategoryVideoUrl;
                $sourceMessageQuestionVideoUrl->message = $post['Question']['vimeo_video_url'];
                $sourceMessageQuestionVideoUrl->save();
                $sourceMessageQuestionVideoUrl = SourceMessage::find()->where([ "category" => $translationCategoryVideoUrl])->one();
                $messageQuestionVideoUrlModel = new Message;
                $messageQuestionVideoUrlModel->id = $sourceMessageQuestionVideoUrl->id;
                $messageQuestionVideoUrlModel->language = "en";
                $messageQuestionVideoUrlModel->translation = $post['Message'][3]['translation'];
                $messageQuestionVideoUrlModel->save();
  
            } else {  
  
                //Yii::info("sourceMessageQuestionVideoUrl: " );
                if(!empty($post['Question']['vimeo_video_url']))
                {            
                $sourceMessageQuestionVideoUrl->message = $post['Question']['vimeo_video_url'];
                $sourceMessageQuestionVideoUrl->category = $translationCategoryVideoUrl;
                $sourceMessageQuestionVideoUrl->save();
                $sourceMessageQuestionVideoUrl = SourceMessage::find()->where([ "category" => $translationCategoryVideoUrl])->one();
                $messageQuestionVideoUrlModel = Message::findIdentity($sourceMessageQuestionVideoUrl->id);
                $messageQuestionVideoUrlModel->translation = $post['Message'][3]['translation'];
                $messageQuestionVideoUrlModel->save();
                }
  
            }
            
            // $sourceMessageQuestionAnswerFieldTitle[$key] 
     
                //Get AnswerGroup
           
           
            if(!is_null($sourceMessageQuestionAnswerFieldTitle) || is_array($sourceMessageQuestionAnswerFieldTitle))
            {
                       
                                      
                    $answerGroupModel = AnswerGroup::ensureAnswerGroupForQuestionId($id);
                    foreach ( $answerGroupModel->answerFields as $key => $answerField   )
                    {
                    
                        
                        $translationCategoryAnswerField[$key] = SourceMessage::getTranslationCategory( $id, "question", "answer_field_".$key );
                        $sourceMessageQuestionAnswerFieldTitle[$key] = SourceMessage::find()->where([ "category" => $translationCategoryAnswerField[$key]])->one();
                    
                        if (is_null($sourceMessageQuestionAnswerFieldTitle[$key]) && !empty($post['Message'][$key*2+4]['translation'])) 
                        {
                            
                            $sourceMessageQuestionAnswerFieldTitle[$key] = new SourceMessage;
                            $sourceMessageQuestionAnswerFieldTitle[$key]->category = $translationCategoryAnswerField[$key];

                            if (isset($post['answerFields']['update'][$answerField->id])) 
                            { 
                                $sourceMessageQuestionAnswerFieldTitle[$key]->message = $post['answerFields']['update'][$answerField->id];
                            } 
                            else
                            {
                                $newAnswerField = AnswerField::find()->where(['id' => $answerField->id])->one();
                                $sourceMessageQuestionAnswerFieldTitle[$key]->message = $newAnswerField->title;
                            }
                            
                            
                            $sourceMessageQuestionAnswerFieldTitle[$key]->save();
                            $sourceMessageQuestionAnswerFieldTitle[$key] = SourceMessage::find()->where([ "category" => $translationCategoryAnswerField[$key]])->one();
                                                        
                            $messageAnswerFieldTitleModel[$key] = new Message;
                            $messageAnswerFieldTitleModel[$key]->id = $sourceMessageQuestionAnswerFieldTitle[$key]->id;
                            $messageAnswerFieldTitleModel[$key]->language = "en";
                            $messageAnswerFieldTitleModel[$key]->translation = $post['Message'][$key*2+4]['translation'];
                            $messageAnswerFieldTitleModel[$key]->save();

                        } 
                        else
                        {
                                                                                  
                            if(!empty($post['Message'][$key*2+4]['translation']))
                            {
                                $sourceMessageQuestionAnswerFieldTitle[$key]->message = $post['answerFields']['update'][$answerField->id];
                                $sourceMessageQuestionAnswerFieldTitle[$key]->category = $translationCategoryAnswerField[$key];
                                $sourceMessageQuestionAnswerFieldTitle[$key]->save();  
                                $sourceMessageQuestionAnswerFieldTitle[$key] = SourceMessage::find()->where([ "category" => $translationCategoryAnswerField[$key]])->one();
                            
                                $messageAnswerFieldTitleModel[$key] = Message::findIdentity($sourceMessageQuestionAnswerFieldTitle[$key]->id);
                                $messageAnswerFieldTitleModel[$key]->translation = $post['Message'][$key*2+4]['translation'];
                                $messageAnswerFieldTitleModel[$key]->save(); 
                            }
                           
                        }

                        //mindMap short_text Answers



                 
                    } //.foreach

            } //.if

          
            if(!is_null($sourceMessageQuestionAnswerFieldUserUploadInfo) || is_array($sourceMessageQuestionAnswerFieldUserUploadInfo))
            {
                       
                    //Yii::info("sourceMessageQuestionAnswerFieldUserUploadInfo: " );

                    
                    $answerGroupModel = AnswerGroup::ensureAnswerGroupForQuestionId($id);
                    foreach ( $answerGroupModel->answerFields as $key => $answerField   )
                    {
                    
                        
                        $translationCategoryAnswerFieldUserUploadInfo = SourceMessage::getTranslationCategory( $id, "question", "user_upload_info_".$key );
                        $sourceMessageQuestionAnswerFieldUserUploadInfo[$key] = SourceMessage::find()->where([ "category" => $translationCategoryAnswerFieldUserUploadInfo])->one();
                    
                        if (is_null($sourceMessageQuestionAnswerFieldUserUploadInfo[$key]) && !empty($post['Message'][$key*2+4]['translation'])) 
                        {
                            //Yii::info("inside is_null sourceMessageQuestionAnswerFieldUserUploadInfo:" );
                            //Yii::info("create a new sourceMessage object" );
                            $sourceMessageQuestionAnswerFieldUserUploadInfo[$key] = new SourceMessage;
                            $sourceMessageQuestionAnswerFieldUserUploadInfo[$key]->category = $translationCategoryAnswerFieldUserUploadInfo;

                            if (isset($post['userUploadInfo'][$answerField->id])) 
                            { 
                                $sourceMessageQuestionAnswerFieldUserUploadInfo[$key]->message = $post['userUploadInfo'][$answerField->id];
                            } 
                            else
                            {
                                $newAnswerField = AnswerField::find()->where(['id' => $answerField->id])->one();
                                $sourceMessageQuestionAnswerFieldUserUploadInfo[$key]->message = $newAnswerField->title;
                            }
                            
                            
                            $sourceMessageQuestionAnswerFieldUserUploadInfo[$key]->save();
                            $sourceMessageQuestionAnswerFieldUserUploadInfo[$key] = SourceMessage::find()->where([ "category" => $translationCategoryAnswerFieldUserUploadInfo])->one();
                                                        
                            $messageAnswerFieldUserUploadInfoModel[$key] = new Message;
                            $messageAnswerFieldUserUploadInfoModel[$key]->id = $sourceMessageQuestionAnswerFieldUserUploadInfo[$key]->id;
                            $messageAnswerFieldUserUploadInfoModel[$key]->language = "en";
                            $messageAnswerFieldUserUploadInfoModel[$key]->translation = $post['Message'][$key*2+5]['translation'];
                            $messageAnswerFieldUserUploadInfoModel[$key]->save();

                        } 
                        else
                        {
                            
                           
                            //Yii::info("update a new sourceMessage object" );
                            if(!empty($post['Message'][$key*2+4]['translation']))
                            {
                            $sourceMessageQuestionAnswerFieldUserUploadInfo[$key]->message = $post['userUploadInfo'][$answerField->id];
                            $sourceMessageQuestionAnswerFieldUserUploadInfo[$key]->category = $translationCategoryAnswerFieldUserUploadInfo;
                            $sourceMessageQuestionAnswerFieldUserUploadInfo[$key]->save();  
                            $sourceMessageQuestionAnswerFieldUserUploadInfo[$key] = SourceMessage::find()->where([ "category" => $translationCategoryAnswerFieldUserUploadInfo])->one();
                        
                            $messageAnswerFieldUserUploadInfoModel[$key] = Message::findIdentity($sourceMessageQuestionAnswerFieldUserUploadInfo[$key]->id);
                            $messageAnswerFieldUserUploadInfoModel[$key]->translation = $post['Message'][$key*2+5]['translation'];
                            $messageAnswerFieldUserUploadInfoModel[$key]->save(); 
                            }
                        }
                 
                    } //.foreach

            } //.if

            if ($result)
            {
                Yii::$app->session->setFlash('success', Yii::t('app', 'Diese Frage wurde erfolgreich gespeichert.'));
                return ""; // for close modal
            }

 
        }
 
        // Get questions categories for form
        $questionsCategories = QuestionsCategories::find()->orderBy(['name' => SORT_ASC])->asArray()->all();
        $questionsCategories = ArrayHelper::map($questionsCategories, 'id', 'name');
 
        /** @var Document[] $documents */
        $documents = Document::find()->select([Document::FIELD_ID, Document::FIELD_NAME, Document::FIELD_FOLDER_ID])->all();
 
        $documentSelection = [];
 
        foreach ($documents as $document)
        {
            $path = [];
 
            $currentFolder = $document->folder;
            array_unshift($path, $currentFolder->name);
 
            while ($currentFolder->parent)
            {
                $currentFolder = $currentFolder->parent;
                array_unshift($path, $currentFolder->name);
            }
 
            $documentSelection[$document->id] = $document->name . ' (' . implode('/', $path) . ')';
        }
 
        
        // Render view
        return $this->renderAjax('update', [
            'questionModel' => $questionModel,
            //'sourceMessageModel' => $sourceMessageModel,
            'messageQuestionTitleModel' => $messageQuestionTitleModel,
            'messageQuestionInfoTextModel' => $messageQuestionInfoTextModel,
            'messageQuestionVideoUrlModel' => $messageQuestionVideoUrlModel,
            'messageAnswerFieldTitleModel'  => $messageAnswerFieldTitleModel,
            'messageAnswerFieldUserUploadInfoModel' => $messageAnswerFieldUserUploadInfoModel,
            'answerGroupModel' => $answerGroupModel,
            'questionsCategories' => $questionsCategories,
            'answerTypes' => AnswerGroup::getAnswerTypes(),
            'questionnairesArray' => Questionnaire::getOthersQuestionnairesAsArray($questionnaire_id),
            'questionsArray' => Question::findQuestionsWithAnswerFields(),
            'visibilityRules' => QuestionVisibilityRule::getRulesByQuestion($questionModel->id),
            'documents' => $documentSelection,
            'mindMapQuestionModel' => $mindMapQuestionModel,
            'mindMapAnswerModel' => $mindMapAnswerModel,
        ]);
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
        $get = Yii::$app->request->get();
 
        $sort = intval(ArrayHelper::getValue($post, 'sort', 0));
 
        // Load question
        if (!$questionModel = Question::findById($id)) {
            return AjaxCalls::returnError([Yii::t("error", "Frage nicht gefunden")]);
        }
 
        // Load questionnaire
        $questionnaire_id = ArrayHelper::getValue($get, 'Qid');
        if (!$questionnaireModel = Questionnaire::findById($questionnaire_id)) {
            return AjaxCalls::returnError([Yii::t("error", "Datenerfassung nicht gefunden")]);
        }
 
        // Load questionnaire
        if (!$QiiModel = Question::findByQuestionnaireAndQuestionOne($questionnaireModel->id, $questionModel->id)) {
            return AjaxCalls::returnError([Yii::t("error", "Datenerfassung und Frage nicht gefunden")]);
        }
 
    
        $QiiModel->sort = $sort;
 
        // Problem is here not saving it $QiiModel->save()
        if ($QiiModel->save()) {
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
 
        $questionnaireId = Yii::$app->request->get('questionnaireId');
       
        if (isset($questionnaireId) && $questionnaireId > 0) {
           
            $questionHQ = QuestionnairesHasQuestions::findOne([
                'questionnaire_id' => $questionnaireId,
                'question_id' => $id,
            ]);
 
            if (isset($questionHQ))
            {
                $questionHQ->delete();
                //change status of questionnaires_has_status
                $this->changeAllQuestionnairesHasStatus( $questionnaireId);
            }
            $this->deleteTranslationQuestion($id);
            return true;
           
           
        }else{
 
            $archiveAll = Question::archiveAll([
                'id' => $id
            ]);
            $this->deleteTranslationQuestion($id);
            if ($archiveAll === true) {
                return true;
            } else {
                return AjaxCalls::returnError($archiveAll);
            }
        }
 
    }  
       
    /**
     * Delete category by id; call action as ajax post request
     *
     * @param int $id
     *
     * @return bool
     * @throws \yii\db\Exception
     */
    public function actionDeleteCategory(int $id)
    {
        // We serve json
        Yii::$app->response->format = Response::FORMAT_JSON;
 
       
        // Load question
        if ($questions = Question::findByCategoryId($id)) {
            return AjaxCalls::returnError([Yii::t("error", "Es gibt Fragen unter dieser Kategorie.")]);
        }
       
        $delete = QuestionsCategories::deleteAll([
            'id' => $id
        ]);
       
        if ($delete == true) {
            return true;
        } else {
            return AjaxCalls::returnError($delete);
        }
       
    }
    /**
     * @param $questionModel Question
     * @param $answerGroupModel AnswerGroup
     * @param $questionnaire_id
     *
     * @return string
     * @throws \yii\db\Exception
     */
    private function handleQuestionsPost(&$questionModel, &$answerGroupModel, $questionnaire_id = NULL)
    {
        // Get post data
        $post = Yii::$app->request->post();
 
        // Begin process as transaction
        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
 
        // Prepare error array
        $errors = [];
       
 
        // Lets try to save the question
        try {
            // Load question post data into model
            if ($questionModel->load($post) && $questionModel->save()) {
                $id = $questionModel->id;
                QuestionDocument::deleteAll(['question_id' => $questionModel->id]);
                $documents = ArrayHelper::getValue($post, ['Question', 'documents']);
 
                if (!empty($documents))
                {
                    foreach ($documents as $document)
                    {
                        $questionDocument = new QuestionDocument();
                        $questionDocument->question_id = $questionModel->id;
                        $questionDocument->document_id = $document;
                        $questionDocument->save();
                    }
                }
 
                // Preserve latest answer/field type
                $lastAnswerType = $answerGroupModel->answer_type;
 
                // Load answer group post data into model
                $answerGroupModel->load($post);
                $answerGroupModel->question_id = $questionModel->id;
                $answerGroupModel->answer_type = intval($answerGroupModel->answer_type);
 
                // Save answer group
                if ($answerGroupModel->save()) {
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
                        ArrayHelper::getValue($post, 'userUploadEnabled'),
                        ArrayHelper::getValue($post, 'userUploadInfo')
                    ));
 
                    // Handle saving answer fields and get errors if returned
                    $errors = array_merge($errors, AnswerField::handleAnswerFieldsQuestionnairesUpdate(
                        ArrayHelper::getValue($post, 'answerFieldQuestionnaires'),
                        $fieldQuestionnaireRelationIds,
                        $answerGroupModel->id
                    ));
 
                    // Handle saving question visibility rules
                    if (!$rules = ArrayHelper::getValue($post, 'questionVisibilityRules')) {
                        // Handle saving uploaded files and get errors if returned
                        $rules = [];
                    }
                    $errors = array_merge($errors, $questionModel->handleVisibilityRulesUpdate($rules));
 
                    // Check if files have been uploaded
                    if ($saveFile = ArrayHelper::getValue($post, 'saveFile')) {
                        // Handle saving uploaded files and get errors if returned
                        $errors = array_merge($errors, $questionModel->handleFilesUpdate($saveFile));
                    }
                } else {
                    // Add question errors to actions errors
                    $errors = array_merge($errors, $answerGroupModel->getErrorSummary(true));
                }
            } else {
                // Add question errors to actions errors
                $errors = array_merge($errors, $questionModel->getErrorSummary(true));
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
            return AjaxCalls::returnError($errors);
        } else {
            // No errors occured
            $transaction->commit();
 
            //Add question id into the questionnaires has question table if not exist
            if (isset($questionnaire_id) && $questionnaire_id > 0) {
 
                // check if this if already exist
                if (!Question::checkQuestionnairesHasQuestionsExistence($questionModel->id, $questionnaire_id))
                {
                    $this->addQuestionnairesHasQuestions($questionModel->id, $questionnaire_id);
                    //change status of questionnaires_has_status
                    $this->changeAllQuestionnairesHasStatus($questionnaire_id);
                }
            }
 
            // Return nothing; we want to close the modal
            return $id;
        }
    }


     /**
     * 
     *
     * function: handle MindMap Shorttext
     * 
     * 
     * @param $questionModel Question
     * @param $answerGroupModel AnswerGroup
     * @param $questionnaire_id
     *
     * @return string
     * @throws \yii\db\Exception
     */

    private function handleMindMapPost(&$mindMapQuestionModel, &$mindMapAnswerModel, &$questionModel, &$answerGroupModel, $questionnaire_id = NULL)
    {
        // Get post data
        $post = Yii::$app->request->post();
 
        // Begin process as transaction
        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
 
        // Prepare error array
        $errors = [];
       
        // Lets try to save the question
        // Get file

        /*
        if (($answerGroupModel->answer_type >= 3) && ($answerGroupModel->answer_type <= 5)   ) //only for non-text
         return "error: anwers type is not correct";
         */ 

        try {

           // $questionModel->load($post);
       
           // mindMapQuestionModel 
           

            $mindMapQuestionRules = $post['MindmapQuestionShorttext']['short_text']; //check if mind map rule is defined in question 
            $mindMapQuestionInfoText = $post['MindmapQuestionShorttext']['info_text']; //check if mind map rule is defined in question 

            //if $mindMapQuestionsRules is not empty
            if (!empty($mindMapQuestionRules))
            {
                //-->check is present in db --> if yes -> save
                if ($thisQuestionRule = MindmapQuestionShorttext::find()->where(['question_id'=> $questionModel->id ])->one()) //if check is isset mindMapQuestionModel
                {
                    $thisQuestionRule->question_id = $questionModel->id;
                    $thisQuestionRule->short_text = $mindMapQuestionRules;
                    $thisQuestionRule->info_text =$mindMapQuestionInfoText;
                    $thisQuestionRule->save(false);
                }
                else
                {
                //  --> if not -> create new  
                    $mindMapQuestionModel->question_id = $questionModel->id;
                    $mindMapQuestionModel->short_text = $mindMapQuestionRules;
                    $mindMapQuestionModel->info_text =$mindMapQuestionInfoText;
                    $mindMapQuestionModel->save(false);

                }
      
            }

            //delete question rule

            if ( empty($post['MindmapQuestionShorttext']['short_text']) &&
                $thisQuestionRule = MindmapQuestionShorttext::find()->where(['question_id'=> $questionModel->id ])->one()
            ){
                $thisQuestionRule->delete();
            } 



            //get all interations of mindMapAnswers


            foreach ( $mindMapAnswerModel as $key => $single )
            {
                $index = $key+1;
                //$isSetMindMapAnswerRules = $post['MindmapAnswerShorttext'][$index];
                
                if(isset ($post['MindmapAnswerShorttext'][$index]['icon']))
                   $mindMapAnswerIcon = $post['MindmapAnswerShorttext'][$index]['icon'];
                
                
                //Yii::info(" - 1st foreach inside of mindMapAnswerModel - short_text key:".$key."-"); 
                
                
                
                $answer_field_id = AnswerField::find()->where([ "answer_group_id" => $answerGroupModel->id ])->all();

                //if $mindMapAnswerRules is not empty

                //Yii::info(" - inside if - not empty");   
                //if (!empty($isSetMindMapAnswerRules))  //condition for update
                //{
                    //-->check is present in db --> if yes -> save
                    //Yii::info("not empty - mindMapAnswerRules  - answer_field_id[key]->id   - : ".$answer_field_id[$key]->id);   

                    if ($thisAnswerRule = MindmapAnswerShorttext::find()->where(['answer_field_id'=> $answer_field_id[$key]->id ])->one()) //if check is isset mindMapAnswerModel
                    {

                        //Yii::info("edit entry - mindMapAnswerRules"); 
                        $thisAnswerRule->short_text =   $post['MindmapAnswerShorttext'][$index]['short_text'];
                        if(isset ($post['MindmapAnswerShorttext'][$index]['icon']))
                           $thisAnswerRule->icon =   $mindMapAnswerIcon;
                        
                        if(isset($post['MindmapAnswerShorttext'][$index]['short_text']) &&
                           !empty($post['MindmapAnswerShorttext'][$index]['short_text'])
                         )
                          {
                             //Yii::info(" short text is defined but not empty"); 
                             $thisAnswerRule->short_text = $post['MindmapAnswerShorttext'][$index]['short_text'];
                          } 
                          else 
                          {
                             //Yii::info(" short text is defined but empty"); 
                             $thisAnswerRule->short_text = '';
                          } 

                         if(isset ($post['MindmapAnswerShorttext'][$index]['icon']) &&
                          !empty($post['MindmapAnswerShorttext'][$index]['icon'])
                        )
                         {
                            //Yii::info(" icon is defined but not empty");
                            $thisAnswerRule->icon =   $mindMapAnswerIcon;
                         } 
                         else 
                         {
                            //Yii::info(" icon is defined but empty"); 
                            $thisAnswerRule->icon  = '';
                        } 


                        $thisAnswerRule->save(false);
                    }
                    else
                    {
                        
                    //  --> if not -> create new

                      if ( !empty($post['MindmapAnswerShorttext'][$index]['short_text']) ||
                           !empty($post['MindmapAnswerShorttext'][$index]['icon'])
                      )
                      {

                        //Yii::info("new entry - mindMapAnswerRules");  
                        
                        $single->question_id = $questionModel->id;
                        $single->answer_field_id =  $answer_field_id[$key]->id;



                        if(isset($post['MindmapAnswerShorttext'][$index]['short_text']) &&
                          !empty($post['MindmapAnswerShorttext'][$index]['short_text'])
                        )
                         {
                            //Yii::info(" short text is defined but not empty"); 
                            $single->short_text = $post['MindmapAnswerShorttext'][$index]['short_text'];
                         } 
                         else 
                         {
                            //Yii::info(" short text is defined but empty"); 
                            $single->short_text = '';
                         } 


                        
                        if(isset ($post['MindmapAnswerShorttext'][$index]['icon']) &&
                          !empty($post['MindmapAnswerShorttext'][$index]['icon'])
                        )
                         {
                            //Yii::info(" icon is defined but not empty");
                            $single->icon =   $mindMapAnswerIcon;
                         } 
                         else 
                         {
                            //Yii::info(" icon is defined but empty"); 
                            $single->icon = '';
                         } 
                           
                        $single->save(false);

                       } //.if

                    } //.else   

                    //condition for delete

                    if ( empty($post['MindmapAnswerShorttext'][$index]['short_text']) &&
                         empty($post['MindmapAnswerShorttext'][$index]['icon']) &&
                         $thisAnswerRule = MindmapAnswerShorttext::find()->where(['answer_field_id'=> $answer_field_id[$key]->id ])->one()
                    ){
                        
                        $thisAnswerRule->delete();
                    } 


                //} //.if !empty  
               // else 
               // {
               //     Yii::info("empty - mindMapAnswerRules");  
               // }  
            } //.foreach

           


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
            return AjaxCalls::returnError($errors);
        } else {
            // No errors occured
            $transaction->commit();
 
            //Add question id into the questionnaires has question table if not exist
            if (isset($questionnaire_id) && $questionnaire_id > 0) {
 
                // check if this if already exist
                if (!Question::checkQuestionnairesHasQuestionsExistence($questionModel->id, $questionnaire_id))
                {
                    $this->addQuestionnairesHasQuestions($questionModel->id, $questionnaire_id);
                }
            }
 
            // Return nothing; we want to close the modal
            return '';
        }
    }



    /**
     * @param $questionModel Question
     * @param $answerGroupModel AnswerGroup
     * @param $questionnaire_id
     *
     * @return string
     * @throws \yii\db\Exception
     */
    private function handleMessagePost(  &$stringToSearch ,  &$messageModel)
    {
        // Get post data
        $post = Yii::$app->request->post();
 
        // Begin process as transaction
        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
 
        // Prepare error array
        $errors = [];
       
        // Lets try to save the question
        // Get file
        if (empty($stringToSearch)) {
            //throw new NotFoundHttpException(Yii::t('app', 'Die stringToSearch is leer.'));
            //return '';
            throw new BadRequestHttpException(Yii::t('app', 'Die stringToSearch is leer.'));
        }
       
 
        try {
           
     
 
            //load model from post    
            //$questionModel->load($post);
   
            //check if $message is in $sourceMessageModel->message
           
 
            //check for questionTitle
           
           
           
            $sourceMessageModel = SourceMessage::find()->where(['message'=> $stringToSearch])->one();
            if (empty($sourceMessageModel))
            {
                //if is not a message in source Message model -> then -> create a New entry in sourceMessages and Messages
                $sourceMessageModel = new SourceMessage;
                $sourceMessageModel->category = "app_db";
                $sourceMessageModel->message = $stringToSearch;
                $sourceMessageModel->save();
                $sourceMessageModel2 = SourceMessage::find()->where(['message'=> $stringToSearch])->one();
                //$messageModel = new Message;
                $sourceMessageModel2 = SourceMessage::find()->where(['message'=> $stringToSearch])->one();
                $messageModel->id = $sourceMessageModel2->id;
                $messageModel->language = "en";
                $messageModel->save(false);
 
            } else {
 
                 //if is a message in sourceMessage model -> then -> create a edit the entry in messages
               
                 $sourceMessageModel2 = SourceMessage::find()->where(['message'=> $stringToSearch])->one();
                 $messageModel->id = $sourceMessageModel2->id;
                 $messageModel->language = "en";
                 $messageModel->save(false);
 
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
            return AjaxCalls::returnError($errors);
        } else {
            // No errors occured
            $transaction->commit();
 
            //Add question id into the questionnaires has question table if not exist
            if (isset($questionnaire_id) && $questionnaire_id > 0) {
 
                // check if this if already exist
                if (!Question::checkQuestionnairesHasQuestionsExistence($questionModel->id, $questionnaire_id))
                {
                    $this->addQuestionnairesHasQuestions($questionModel->id, $questionnaire_id);
                }
            }
 
            // Return nothing; we want to close the modal
            return '';
        }
    }

    /**
     * 
     * @param $questionId
     * @param $questionnaireId
     *
     * @return bool
     */
    private function addQuestionnairesHasQuestions(int $questionId, int $questionnaireId) : bool
    {
        try {
            //add questions into the QuestionnairesHasQuestions table
            $QHQ = new QuestionnairesHasQuestions();
            $QHQ->questionnaire_id = $questionnaireId;
            $QHQ->question_id = $questionId;
            
            if($QHQ->save())
            {
                return true;
            }
           
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }


     /**
     * @function: when a question is added or deleted from questionnaire this function is changing the status of all questionnaires status in all companys
     * @param $questionnaireId
     *
     * @return bool
     */
    private function changeAllQuestionnairesHasStatus( int $questionnaireId) : bool
    {
        try {
            //after questions into the QuestionnairesHasQuestions table
 
            $QHS = QuestionnairesHasStatus::find()->andWhere([ 'questionnaire_id' =>  $questionnaireId])->all();
            

            foreach ( $QHS as $key => $questionnaireStatus )
            {
                
                $status = QuestionnairesStatus::calculateQuestionnaireStatusTable($questionnaireStatus->company_id,  $questionnaireId);
                $questionnaireStatus->status = $status;
                $questionnaireStatus->save();
            }
              

          
            return true;
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }
 
    



    /**
     * @param $questionId
     * @param $questionnaireId
     *
     * @return bool
     */
    private function addQuestionsCategory($category) : bool
    {
        try {
            //add Question Category
            $QC = new QuestionsCategories();
            $QC->name = $category;
 
            if($QC->save())
            {
                return true;
            }
            return false;
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }


 
    

  /**
     * @param $questionId
     *
     *
     * @return bool
     */
 
    public static function getQuestionTranslationSourceMessageId ($questionId)
    {
      $questionTitle = Question::find()->where(['id' => $questionId])->select(['title']);
      return SourceMessage::find()->where(['message' , $questionTitle]);
 
    }        
 

     /**
     * @function: delete the translation from the Dbs sourceMessage and Message
     * @param $questionId
     * @param $questionnaireId
     *
     * @return bool
     */
 
    public static function deleteTranslationQuestion ($questionId) {

        $id = $questionId;
        $questionModelToDelete = Question::find()->where(['id' => $questionId])->one();
         
         //delete Questions attributes from SourceMessage
        /* get message Categories */
              
       //get all the values that have id_<$questionId>_question on the category

        $allSourceMessageQuestionByID = SourceMessage::find()->where(['like',  "category" , "id_".$id."_question".'%', false ])->all();


        foreach ($allSourceMessageQuestionByID as $sourceMessageToDelete)
        {
            $sourceMessageToDelete->delete();

        }
       
        return 1;


    }





}
 
 