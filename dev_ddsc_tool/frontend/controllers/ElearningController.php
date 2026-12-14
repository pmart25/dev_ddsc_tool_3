<?php

namespace frontend\controllers;

use common\models\AnswerField;
use common\models\ElearningCategory;
use common\models\gii\ElearningCompany;
use frontend\models\ElearningAssignmentForm;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\helpers\Html;
use common\models\Company;
use common\models\ElearningStatistics;
use common\models\User;
use common\models\Elearning;
use common\models\ElearningQuestion;
use common\models\gii\ElearningCategories;
use common\models\gii\ElearningsHasUsers;
use common\models\ElearningAnswer;
use common\models\ElearningAnswerGroup;
use frontend\models\AjaxCalls;
use frontend\components\ElearningsTable;
use common\models\ElearningAnswerField;
use Dompdf\Options;
use Dompdf\Dompdf;
use frontend\models\SourceMessage;
use frontend\models\Message;
use yii\helpers\VarDumper;

/**
 * ElearningController implements the CRUD actions for Elearning model.
 */
class ElearningController extends Controller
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
                    'get-related-questionnaires' => ['POST']
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index'],
                        'roles' => ['listElearning'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['view', 'start', 'wrong'],
                        'roles' => ['viewElearning'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'duplicate'],
                        'roles' => ['createElearning'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['update'],
                        'roles' => ['updateElearning'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['finished'],
                        'roles' => ['viewElearning'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['assign'],
                        'roles' => ['assignElearning']
                    ],
                    [
                        'allow' => true,
                        'actions' => ['delete'],
                        'roles' => ['deleteElearning'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['answers'],
                        'roles' => ['answersElearning'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['get-related-questionnaires'],
                        'roles' => ['createElearning', 'updateElearning']
                    ],
                    [
                        'allow' => true,
                        'actions' => ['customer-view', 'reset-customer-view', 'view', 'start', 'wrong'],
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
     * Lists all Elearning models.
     *
     * @param int $category Filter list by category id
     *
     * @return mixed
     */
    public function actionIndex(int $category = 0)
    {
        
         //multilanguage support
         Yii::$app->language =  User::getLanguage(Yii::$app->user->id);
        // Check if category exists
        $categoryModel = null;
        if ($category > 0 && !$categoryModel = ElearningCategory::findOne(['id' => $category])) 
        {
            return $this->redirect([ 'index' ]);
        }
        
        if ($category > 0) 
        {
            // Activate menu item; $this->id refers to the controller name
            Yii::$app->navigation->setActive($this->id . (string)$category);
        } else {
            // Activate menu item
            Yii::$app->navigation->setActive($this->id);
        }

        
        // Get data for table
        $searchModel = new ElearningsTable();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $category);
        
        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
            'categoryModel' => $categoryModel
        ]);
    }

    public function actionAssign(int $id)
    {
        $elearning = Elearning::findById($id);
        $companyId = Yii::$app->session->get('companyId');

        if (!$elearning || !$companyId || !$this->validateViewPermission($elearning))
        {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Sie wurden diesem E-learning nicht zugewiesen.'));
            return $this->goHome();
        }

        $users = User::findUsersByCompanyId($companyId);

        usort($users, fn($a, $b) => strcmp($a->getFullName(), $b->getFullName()));

        $elearningAssignmentForm = new ElearningAssignmentForm();

        if (Yii::$app->request->isPost)
        {
            $postData = Yii::$app->request->post();

            if (\is_array($postData['ElearningAssignmentForm']) && !\is_array($postData['ElearningAssignmentForm']['selectedUsers']))
            {
                $postData['ElearningAssignmentForm']['selectedUsers'] = [];
            }

            if ($elearningAssignmentForm->load($postData))
            {
                $userIdsToUnassign = array_diff(array_column($users, 'id'), $elearningAssignmentForm->selectedUsers);

                ElearningsHasUsers::deleteAll([
                    'elearnings_id' => $id,
                    'users_id' => $userIdsToUnassign,
                ]);

                $elearning->assignUsers($elearningAssignmentForm);
            }
            else
            {
                Yii::$app->session->setFlash('error', Yii::t('app', 'Es ist ein Fehler aufgetreten.'));
            }
        }

        $assignableUsers = [];
        $assignedUsers = [];

        foreach ($users as $user)
        {
            $fullName = $user->getFullName();
            $departmentName = $user->department?->name ?? '- Ohne Abteilung -';

            $exisitingAssignment = ElearningsHasUsers::find()->where(['elearnings_id' => $id, 'users_id' => $user->id])->one();


            if ($exisitingAssignment)
            {
                if (!isset($assignedUsers[$departmentName]))
                {
                    $assignedUsers[$departmentName] = [];
                }

                $dueDate = Yii::$app->formatter->asDate($exisitingAssignment->due_date);
                $interval = $exisitingAssignment->repeat_training ? "alle {$exisitingAssignment->repeat_interval} Monate" : 'einmalig';
                $assignedUsers[$departmentName][$user->id] = "{$fullName} ({$dueDate}, {$interval})";
            }
            else
            {
                if (!isset($assignableUsers[$departmentName]))
                {
                    $assignableUsers[$departmentName] = [];
                }

                $assignableUsers[$departmentName][$user->id] = $fullName;
            }
        }

        ksort($assignableUsers);
        ksort($assignedUsers);

        return $this->render('assign', [
            'elearning' => $elearning,
            'model' => $elearningAssignmentForm,
            'assignableUsers' => $assignableUsers,
            'assignedUsers' => $assignedUsers,
        ]);
    }
    
    /**
     * Displays a single Elearning model.
     * @param integer $id
     * @return mixed
     */
    public function actionView(int $id)
    {
        
          //multilanguage support
        Yii::$app->language =  User::getLanguage(Yii::$app->user->id);
        // Load elearning
        if (!$elearningModel = Elearning::findById($id)) {
            return $this->goHome();
        }
        // Validate permission
        if (!$this->validateViewPermission($elearningModel)) {
            // Nope, send him away
            Yii::$app->session->setFlash('error', Yii::t('app', 'Sie wurden diesem E-learning nicht zugewiesen view.'));
            return $this->goBack();
        }
                
        // Redirect to view for company-switched admins
        if (!Yii::$app->session->get('companyId')) {
            return $this->redirect([ 'update', 'id' => $id ]);
        }
        
        // check if this question session is set
        if ( null !==Yii::$app->session->get('allQuestions'))
        {
            $session = Yii::$app->session;
            $session->remove('allQuestions');
        }
        
        // Active navigation item
        Yii::$app->navigation->setActive($this->id . (string)$elearningModel->elearning_category_id);
        
        // get questions for admin and users
        
        $questions = ElearningQuestion::findMainQuestionsByQuestionnaireId($elearningModel->id, $elearningModel->id);
        $questionsSub = ElearningQuestion::findSubQuestionsByQuestionnaireId($elearningModel->id, $elearningModel->id);
        
        // update statistics if no question in schulung
        if (empty($questions) && (Yii::$app->user->can('moderator') || 
            empty($questions) && (Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId')) ||       
            Yii::$app->user->can('user')) ) {
            ElearningStatistics::createNewFinishedStatistic($elearningModel->id, Yii::$app->user->id);
        }
        
        // For the Moderator, Admin as Moderator and endUser get the next schulung taking date
        $nextTeilnehmenDate = '';
        if (Yii::$app->user->can('moderator') ||  Yii::$app->user->can('user')) 
        {
            //check if this user is assigned elearning
            if(!Elearning::isUserAssigned($elearningModel->id, Yii::$app->user->id))
            {
                // Nope, send him away
                Yii::$app->session->setFlash('error', Yii::t('app', 'Sie wurden diesem E-learning nicht zugewiesen view2.'));
                return $this->redirect([ 'elearning/index']);
            }else{
                $time = new \DateTime('now');
                $today = $time->format('Y-m-d');
                $assignUser = Elearning::findElearningAssignmentByUserId($elearningModel->id, Yii::$app->user->id);
                
                //get next retake date
                if ($assignUser['due_date'] != '' && $assignUser['system_assigned'] == 0)
                    $nextTeilnehmenDate = $today;
                else 
                    $nextTeilnehmenDate = ElearningsTable::nextTeilnehmen( $elearningModel->id, Yii::$app->user->id );

            }
        }

        $availableCompanies = [''];

        if (Yii::$app->user->can('admin') || Yii::$app->user->can('superadmin'))
        {
            $companies = Company::find()->select(['id', 'name'])->all();
            $availableCompanies = ArrayHelper::map($companies, 'id', 'name');
        }

        return $this->render('view', [
            'elearningModel' => $elearningModel,
            'questions' => $questions,
            'questionsSub' => $questionsSub,
            'nextTeilnehmenDate' => $nextTeilnehmenDate,
            'availableCompanies' => $availableCompanies,
        ]);
    }
    
    /**
     * Displays a Elearning schulung questions.
     * @param integer $id
     * @return mixed
     */
    public function actionStart(int $id)
    {
        
        //multilanguage support
        Yii::$app->language =  User::getLanguage(Yii::$app->user->id);
        
        // Load elearning
        if (!$elearningModel = Elearning::findById($id)) {
            return $this->goHome();
        }
        // Validate permission
        if (!$this->validateViewPermission($elearningModel)) {
            // Nope, send him away
            Yii::$app->session->setFlash('error', Yii::t('app', 'Sie wurden diesem E-learning nicht zugewiesen.'));
            return $this->goBack();
        }
        
        // Redirect to view for company-switched admins
        if (!Yii::$app->session->get('companyId')) {
            return $this->redirect([ 'update', 'id' => $id ]);
        }
        
        // if this is allowed right now to start by checking its last statistic
        // Load user statistic
        $usersLastStatistic = ElearningStatistics::findLastStatisticsByElearningIdAndUserID($elearningModel->id, Yii::$app->user->id);
        // Couldn't find statistics for the shulung
        if (!$usersLastStatistic || ($usersLastStatistic['result'] == 1 && $usersLastStatistic['status'] == 3)) {
            
            $today = time();
            $dueDate = ElearningsTable::nextTeilnehmen($id, Yii::$app->user->id);
            $nextPendingDate = date('Y-m-d', strtotime('-1 month', strtotime($dueDate)));
            
            // get ElearninghasUser data for this user
            $assignUser = Elearning::findElearningAssignmentByUserId($id, Yii::$app->user->id);
            
            // if there is not repeat training select then after completed once no need to take it again.
            if ($assignUser['repeat_training'] == 0) {
                
                // Nope, send him away
                Yii::$app->session->setFlash('error', Yii::t('app', 'Sie haben diese Schulung bereits abgeschlossen.'));
                return $this->redirect([ 'elearning/index']);
            }
            // If there is repeat training set then check if due date (1 month before end) start
            if ($assignUser['repeat_training'] ==1 && $today < strtotime($nextPendingDate)) {
                
                // Nope, send him away
                Yii::$app->session->setFlash('error', Yii::t('app', 'Die nächste Teilnahme an diesem Training ist fällig bis zum '.date("d-m-Y", strtotime($nextPendingDate))));
                return $this->redirect([ 'elearning/index']);
            }
        }
        
        // Active navigation item
        Yii::$app->navigation->setActive($this->id . (string)$elearningModel->elearning_category_id);
        
        // get questions for admin and users
        
        $questions = ElearningQuestion::findMainQuestionsByQuestionnaireId($elearningModel->id, $elearningModel->id);
        $questionsSub = ElearningQuestion::findSubQuestionsByQuestionnaireId($elearningModel->id, $elearningModel->id);

        // check if this allQuestion answer option set in session
        if ( null == Yii::$app->session->get('allQuestions'))
        {
            $allQuestionsAnswersFields = array();
            foreach ($questions as $question)
            {
                $answerGroups = $question->elearningAnswerGroups;
                
                foreach ($answerGroups as $answerGroup)
                {
                    $allQuestionsAnswersFields[$question->id] = ElearningAnswerField::answerFieldsShuffle($answerGroup->elearningAnswerFields);
                }
                
            }

            foreach ($questionsSub as $questionSub)
            {
                $answerGroups = $questionSub->elearningAnswerGroups;
                
                foreach ($answerGroups as $answerGroup)
                {
                    $allQuestionsAnswersFields[$questionSub->id] = ElearningAnswerField::answerFieldsShuffle($answerGroup->elearningAnswerFields);
                }
            }

            Yii::$app->session->set('allQuestions', $allQuestionsAnswersFields); 
            
        }else{
            
            $allQuestionsAnswersFields = Yii::$app->session->get('allQuestions'); 
        }

        // update statistics if no question in schulung
        if (empty($questions) && (Yii::$app->user->can('moderator') ||
        (Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId')) ||
        Yii::$app->user->can('user')) ) {
            ElearningStatistics::createNewFinishedStatistic($elearningModel->id, Yii::$app->user->id);
        }
        return $this->render('start', [
            'elearningModel' => $elearningModel,
            'questions' => $questions,
            'questionsSub' => $questionsSub,
            'allQuestionsAnswersFields' => $allQuestionsAnswersFields            
            
        ]);
    }

    /**
     * Displays a schulung Wrong question.
     * @param integer $id
     * @return mixed
     */
    public function actionWrong(int $id)
    {
        
        //multilanguage support
        Yii::$app->language =  User::getLanguage(Yii::$app->user->id);
        // Load elearning
        if (!$elearningModel = Elearning::findById($id)) {
            return $this->goHome();
        }
        // Validate permission
        if (!$this->validateViewPermission($elearningModel)) {
            // Nope, send him away
            Yii::$app->session->setFlash('error', Yii::t('app', 'Sie wurden diesem E-learning nicht zugewiesen.'));
            return $this->goBack();
        }
        
        // Redirect to view for company-switched admins
        if (!Yii::$app->session->get('companyId')) {
            return $this->redirect([ 'update', 'id' => $id ]);
        }
        
        // Active navigation item
        Yii::$app->navigation->setActive($this->id . (string)$elearningModel->elearning_category_id);


        
        // check if this allQuestion answer option set in session
        if ( null !== Yii::$app->session->get('wrongQuestion'))
        {
            $wrongQuestion = Yii::$app->session->get('wrongQuestion');
            $questionId = $wrongQuestion['questionId'];
            $selectedIds = $wrongQuestion['selectedIds'];
            $question = ElearningQuestion::findQuestionByQuestionnaireId($elearningModel->id, $questionId);
            // echo '<pre>';
            //print_r($question);
            //exit; 
            $answerGroups = $question->elearningAnswerGroups;
            
            // check if this allQuestion answer option set in session
            if ( null !== Yii::$app->session->get('allQuestions'))
            {
                $allQuestionsAnswersFields = Yii::$app->session->get('allQuestions');
                $wrongAnswerGroup = $allQuestionsAnswersFields[$question->id];

                foreach ($answerGroups as $answerGroup)
                {
                    $allQuestionsAnswersFields[$question->id] = ElearningAnswerField::answerFieldsShuffle($answerGroup->elearningAnswerFields);
                }
                
                // delete old sessions and reset with new data
                $session = Yii::$app->session;
                $session->remove('wrongQuestion');
                $session->remove('allQuestions');
                Yii::$app->session->set('allQuestions', $allQuestionsAnswersFields); 
            }else{
                // Nope, send him away
                Yii::$app->session->setFlash('error', Yii::t('app', 'Schulung Questions session expire.'));
                return $this->redirect([ 'view', 'id' => $id ]);
            }
                
        }else{
            // Nope, send him away
            Yii::$app->session->setFlash('error', Yii::t('app', 'Wrong Question session expire.'));
            return $this->redirect([ 'view', 'id' => $id ]);
        }





        Yii::$app->session->addFlash(
            'error',
            Yii::t('app', 'Leider nicht ganz richtig - bitte versuchen Sie es noch einmal.')
            );
        
        return $this->render('wrong', [
            'elearningModel' => $elearningModel,
            'question' => $question,
            'wrongAnswerGroup' => $wrongAnswerGroup,
            'selectedIds' => $selectedIds
            
            
        ]);
    }
    /**
     * Creates a new Elearning model.
     * If creation is successful, the browser will be redirected to the 'update' page.
     * @return mixed
     * @throws \yii\db\Exception
     */
    public function actionCreate()
    {
        $elearningModel = new Elearning();
        
        /* if (Yii::$app->request->isPost) {
         if ($elearningModel->load(Yii::$app->request->post()) && $elearningModel->save()) {
         return $this->redirect(['update', 'id' => $elearningModel->id]);
         } else {
         return AjaxCalls::returnError($elearningModel->errors);
         }
         } */ // Javed
         $messageElearningTitleModel = new Message;
         $messageElearningTitleModel->translation = "";
         $messageElearningIntroductionModel = new Message;
         $messageElearningIntroductionModel->translation = "";
         $messageElearningDetailsModel = new Message;
         $messageElearningDetailsModel->translation = "";
         $messageElearningFinishedModel = new Message;
         $messageElearningFinishedModel->translation = "";
         $messageElearningEmailTextModel = new Message;
         $messageElearningEmailTextModel->translation = "";
   




        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            //echo '<pre>';
            //print_r($post);
            if ($elearningModel->load($post)) {
                // Load videos from post if exist
                //print_r($elearningModel);exit;
                // if(isset($post['saveVideos']))
                //   $elearningModel->saveVideos = ArrayHelper::getValue($post, 'saveVideos');
                    
                    if ($elearningModel->save())
                    {
                        $elearningModel->updateCompanies($post['Elearning']['companies']);
                        return $this->redirect(['update', 'id' => $elearningModel->id]);
                    }
                    else
                    {
                        return AjaxCalls::returnError($elearningModel->errors);
                    }
            }
        }
        
        // Get elearning categories for form
        $ElearningCategories = ElearningCategories::find()->orderBy(['sort' => SORT_ASC])->asArray()->all();
        $ElearningCategories = ArrayHelper::map($ElearningCategories, 'id', 'title');
        
        // Active navigation item
        Yii::$app->navigation->setActive($this->id);

        $availableCompanies = [''];

        if (Yii::$app->user->can('admin') || Yii::$app->user->can('superadmin'))
        {
            $companies = Company::find()->select(['id', 'name'])->all();
            $availableCompanies = ArrayHelper::map($companies, 'id', 'name');
        }

        return $this->render('create', [
            'elearningModel' => $elearningModel,
            'messageElearningTitleModel' => $messageElearningTitleModel,
            'messageElearningIntroductionModel' => $messageElearningIntroductionModel,
            'messageElearningDetailsModel' => $messageElearningDetailsModel,
            'messageElearningFinishedModel' => $messageElearningFinishedModel,
            'messageElearningEmailTextModel' => $messageElearningEmailTextModel,
            'elearningCategories' => $ElearningCategories,
            'availableCompanies' => $availableCompanies,
        ]);
    }
    
    /**
     * Updates an existing Elearning model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate(int $id)
    {
    
        if (!$elearningModel = Elearning::findById($id)) {
            return $this->redirect([ 'index' ]);
        }
        
        // Redirect to view for company-switched admins
        if (Yii::$app->session->get('companyId')) {
            return $this->redirect([ 'view', 'id' => $id ]);
        }

        
        $elearningId = $elearningModel->id;
        $elearningTitle = Elearning::findById($elearningId);



        /* get message Categories */
        $translationCategoryTitle = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "title" );
        $translationCategoryIntroduction = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "introduction" );
        $translationCategoryDetails = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "details" );
        $translationCategoryFinished = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "finished" );
        $translationCategoryEmailText = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "email_text" );


        /* end get message Categores */


        
        $sourceMessageElearningTitle = SourceMessage::find()->where([ "category" => $translationCategoryTitle])->one();
      

        if (isset($sourceMessageElearningTitle)) {
        $messageElearningTitleModel = Message::findIdentity($sourceMessageElearningTitle->id);
        } else {
        $messageElearningTitleModel = new Message;
        $messageElearningTitleModel->translation = "";
        }


        //ElearningIntroduction

        $sourceMessageElearningIntroduction = SourceMessage::find()->where([ "category" => $translationCategoryIntroduction])->one();
      

        if (isset($sourceMessageElearningIntroduction)) {
        $messageElearningIntroductionModel = Message::findIdentity($sourceMessageElearningIntroduction->id);
        } else {
        $messageElearningIntroductionModel = new Message;
        $messageElearningIntroductionModel->translation = "";
        }
        
        //ElearningDetails

        $sourceMessageElearningDetails = SourceMessage::find()->where([ "category" => $translationCategoryDetails])->one();
      

        if (isset($sourceMessageElearningDetails)) {
        $messageElearningDetailsModel = Message::findIdentity($sourceMessageElearningDetails->id);
        } else {
        $messageElearningDetailsModel = new Message;
        $messageElearningDetailsModel->translation = "";
        }

        //ElearningFinished

        $sourceMessageElearningFinished = SourceMessage::find()->where([ "category" => $translationCategoryFinished])->one();
      

        if (isset($sourceMessageElearningFinished)) {
        $messageElearningFinishedModel = Message::findIdentity($sourceMessageElearningFinished->id);
        } else {
        $messageElearningFinishedModel = new Message;
        $messageElearningFinishedModel->translation = "";
        }

        //ElearningEmailText

        $sourceMessageElearningEmailText = SourceMessage::find()->where([ "category" => $translationCategoryEmailText])->one();
            

        if (isset($sourceMessageElearningEmailText)) {
        $messageElearningEmailTextModel = Message::findIdentity($sourceMessageElearningEmailText->id);
        } else {
        $messageElearningEmailTextModel = new Message;
        $messageElearningEmailTextModel->translation = "";
        }


        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
        

            //elearningTitle

          if(is_null($sourceMessageElearningTitle))
          {
              // new sourceMessageElearningTitle: 
              $sourceMessageElearningTitle = new SourceMessage;
              $sourceMessageElearningTitle->category = $translationCategoryTitle;
              $sourceMessageElearningTitle->message = $post['Elearning']['title'];
              $sourceMessageElearningTitle->save();
              $sourceMessageElearningTitle = SourceMessage::find()->where([ "category" => $translationCategoryTitle])->one();
              $messageElearningTitle = new Message;
              $messageElearningTitleModel->id = $sourceMessageElearningTitle->id;
              $messageElearningTitleModel->language = "en";
              $messageElearningTitleModel->translation = $post['Message'][1]['translation'];
              $messageElearningTitleModel->save();

          } else {  

              // sourceMessageElearningTitle
              $sourceMessageElearningTitle->message = $post['Elearning']['title'];
              $sourceMessageElearningTitle->category = $translationCategoryTitle;
              $sourceMessageElearningTitle->save();
              $messageElearningTitleModel = Message::findIdentity($sourceMessageElearningTitle->id);
              $messageElearningTitleModel->translation = $post['Message'][1]['translation'];
              $messageElearningTitleModel->save();


          }


            //elearningIntroduction

            // elearning-title is different to post - elearning-introduction 
              
            if(is_null($sourceMessageElearningIntroduction))
            {
                // new sourceMessageElearningIntroduction
                $sourceMessageElearningIntroduction = new SourceMessage;
                $sourceMessageElearningIntroduction->category = $translationCategoryIntroduction;
                $sourceMessageElearningIntroduction->message = $post['Elearning']['introduction'];
                $sourceMessageElearningIntroduction->save();
                $sourceMessageElearningIntroduction = SourceMessage::find()->where([ "category" => $translationCategoryIntroduction])->one();
                $messageElearningIntroduction = new Message;
                $messageElearningIntroductionModel->id = $sourceMessageElearningIntroduction->id;
                $messageElearningIntroductionModel->language = "en";
                $messageElearningIntroductionModel->translation = $post['Message'][2]['translation'];
                $messageElearningIntroductionModel->save();

            } else {  

                // sourceMessageElearningIntroduction 
                $sourceMessageElearningIntroduction->message = $post['Elearning']['introduction'];
                $sourceMessageElearningIntroduction->category = $translationCategoryIntroduction;
                $sourceMessageElearningIntroduction->save();
                $messageElearningIntroductionModel = Message::findIdentity($sourceMessageElearningIntroduction->id);
                $messageElearningIntroductionModel->translation = $post['Message'][2]['translation'];
                $messageElearningIntroductionModel->save();


            }
            
            // elearningDetails
            // elearning-details is different to post - elearning-details 

            if(is_null($sourceMessageElearningDetails))
            {
                // new sourceMessageElearningDetails
                $sourceMessageElearningDetails = new SourceMessage;
                $sourceMessageElearningDetails->category = $translationCategoryDetails;
                $sourceMessageElearningDetails->message = $post['Elearning']['details'];
                $sourceMessageElearningDetails->save();
                $sourceMessageElearningDetails = SourceMessage::find()->where([ "category" => $translationCategoryDetails])->one();
                $messageElearningDetails = new Message;
                $messageElearningDetailsModel->id = $sourceMessageElearningDetails->id;
                $messageElearningDetailsModel->language = "en";
                $messageElearningDetailsModel->translation = $post['Message'][3]['translation'];
                $messageElearningDetailsModel->save();

            } else {  

                // sourceMessageElearningDetails
                $sourceMessageElearningDetails->message = $post['Elearning']['details'];
                $sourceMessageElearningDetails->category = $translationCategoryDetails;
                $sourceMessageElearningDetails->save();
                $messageElearningDetailsModel = Message::findIdentity($sourceMessageElearningDetails->id);
                $messageElearningDetailsModel->translation = $post['Message'][3]['translation'];
                $messageElearningDetailsModel->save();


            }

            // elearningFinished
            
            // elearning-finished is different to post - elearning-finished 
            
            if(is_null($sourceMessageElearningFinished))
            {
                // new sourceMessageElearningFinished
                $sourceMessageElearningFinished = new SourceMessage;
                $sourceMessageElearningFinished->category = $translationCategoryFinished;
                $sourceMessageElearningFinished->message = $post['Elearning']['finished'];
                $sourceMessageElearningFinished->save();
                $sourceMessageElearningFinished = SourceMessage::find()->where([ "category" => $translationCategoryFinished])->one();
                $messageElearningFinished = new Message;
                $messageElearningFinishedModel->id = $sourceMessageElearningFinished->id;
                $messageElearningFinishedModel->language = "en";
                $messageElearningFinishedModel->translation = $post['Message'][4]['translation'];
                $messageElearningFinishedModel->save();

            } else {  

                // sourceMessageElearningFinished 
                $sourceMessageElearningFinished->message = $post['Elearning']['finished'];
                $sourceMessageElearningFinished->category = $translationCategoryFinished;
                $sourceMessageElearningFinished->save();
                $messageElearningFinishedModel = Message::findIdentity($sourceMessageElearningFinished->id);
                $messageElearningFinishedModel->translation = $post['Message'][4]['translation'];
                $messageElearningFinishedModel->save();


            }


            // elearningEmailText
            
        
            
            if(is_null($sourceMessageElearningEmailText))
            {
                // new sourceMessageElearningEmailText
                $sourceMessageElearningEmailText = new SourceMessage;
                $sourceMessageElearningEmailText->category = $translationCategoryEmailText;
                $sourceMessageElearningEmailText->message = $post['Elearning']['email_text'];
                $sourceMessageElearningEmailText->save();
                $sourceMessageElearningEmailText = SourceMessage::find()->where([ "category" => $translationCategoryEmailText])->one();
                $messageElearningEmailText = new Message;
                $messageElearningEmailTextModel->id = $sourceMessageElearningEmailText->id;
                $messageElearningEmailTextModel->language = "en";
                $messageElearningEmailTextModel->translation = $post['Message'][5]['translation'];
                $messageElearningEmailTextModel->save();

            } else {  

                // sourceMessageElearningEmailText 
                $sourceMessageElearningEmailText->message = $post['Elearning']['email_text'];
                $sourceMessageElearningEmailText->category = $translationCategoryEmailText;
                $sourceMessageElearningEmailText->save();
                $messageElearningEmailTextModel = Message::findIdentity($sourceMessageElearningEmailText->id);
                $messageElearningEmailTextModel->translation = $post['Message'][5]['translation'];
                $messageElearningEmailTextModel->save();


            }





            if ($elearningModel->load($post)) {
                
                if (!$elearningModel->save()) {
                    return AjaxCalls::returnError($elearningModel->errors);
                } else {
                    $elearningModel->updateCompanies($post['Elearning']['companies']);
                    return AjaxCalls::returnMessage(
                        Yii::t('app', "Der Eintrag wurde erfolgreich gespeichert"),
                        Yii::t('app', "Update erfolgreich")
                        );
                }
            }
        }
        
        // Get elearning categories for form
        $ElearningCategories = ElearningCategories::find()->orderBy(['sort' => SORT_ASC])->asArray()->all();
        $ElearningCategories = ArrayHelper::map($ElearningCategories, 'id', 'title');
        
        // Active navigation item
        Yii::$app->navigation->setActive($this->id . (string)$elearningModel->elearning_category_id);

        $availableCompanies = [''];

        if (Yii::$app->user->can('admin') || Yii::$app->user->can('superadmin'))
        {
            $companies = Company::find()->select(['id', 'name'])->all();
            $availableCompanies = ArrayHelper::map($companies, 'id', 'name');
        }


        return $this->render('update', [
            'elearningModel' => $elearningModel,
            'messageElearningTitleModel' => $messageElearningTitleModel,
            'messageElearningIntroductionModel' => $messageElearningIntroductionModel,
            'messageElearningDetailsModel' => $messageElearningDetailsModel,
            'messageElearningFinishedModel' => $messageElearningFinishedModel,
            'messageElearningEmailTextModel' => $messageElearningEmailTextModel,
            'questions' => ElearningQuestion::findMainQuestionsByQuestionnaireId($elearningModel->id, $elearningModel->id),
            'questionsSub' => ElearningQuestion::findSubQuestionsByQuestionnaireId($elearningModel->id, $elearningModel->id),
            'elearningCategories' => $ElearningCategories,
            'availableCompanies' => $availableCompanies,
        ]);
    }
    /**
     * user Finished schulung and now show finished page with Elearning finished text.
     * @param integer $id
     * @return mixed
     */
    public function actionFinished()
    {
        // check the Elearning Id from the session
        if (!Yii::$app->session->get('Efinished')) {
            return $this->goHome();
        }else {
            $id = Yii::$app->session->get('Efinished');
        }
        // Load elearning
        if (!$elearningModel = Elearning::findById($id)) {
            return $this->goHome();
        }
        
        // Validate permission
        if (!$this->validateViewPermission($elearningModel)) {
            // Nope, send him away
            Yii::$app->session->setFlash('error', Yii::t('app', 'Sie wurden diesem E-learning nicht zugewiesen.'));
            return $this->goBack();
        }
        
        // Redirect to view for company-switched admins
        if (!Yii::$app->session->get('companyId')) {
            return $this->redirect([ 'update', 'id' => $id ]);
        }
        
        // Try to send the invitation mail
        if (elearning::sendSuccessMail($elearningModel))
        {
            
        }
        // Active navigation item
        Yii::$app->navigation->setActive($this->id . (string)$elearningModel->elearning_category_id);
        
        $session = Yii::$app->session;
        $session->remove('Efinished');
        return $this->render('finished', [
            'elearningModel' => $elearningModel
        ]);
    }
    
    /**
     * Deletes an existing Elearning model.
     *
     * @param integer $id
     * @return mixed
     * @throws \Throwable
     */
    public function actionDelete(int $id)
    {
        // Get elearning
        if (!$elearningModel = Elearning::findById($id)) {
            return $this->redirect([ 'index' ]);
        }
        
        // Check if user has the permission to archive this elearning
        $companyId = Yii::$app->session->get('companyId');
        if (!Yii::$app->user->can('updateElearning') && $elearningModel->company_id !== $companyId) {
            Yii::$app->session->addFlash(
                'error',
                Yii::t('app', 'Sie haben nicht die Berechtigung, diesen Fragebögen zu löschen.')
                );
            return $this->goBack();
        }
        
        // Try to save
        if (Elearning::archiveAll([ 'id' => $elearningModel->id ])) {
            
            // Succeeded

            //delete all $sourceMessage

            /* get message Categories */
            $translationCategoryTitle = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "title" );
            $translationCategoryIntroduction = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "introduction" );
            $translationCategoryDetails = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "details" );
            $translationCategoryFinished = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "finished" );
            $translationCategoryEmailText = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "email_text" );

            if ($sourceMessageElearningTitle = SourceMessage::find()->where([ "category" => $translationCategoryTitle])->one())
                 $sourceMessageElearningTitle->delete();           

            
            if ($sourceMessageElearningIntroduction = SourceMessage::find()->where([ "category" => $translationCategoryIntroduction])->one())
                 $sourceMessageElearningIntroduction->delete();
            
            if($sourceMessageElearningDetails = SourceMessage::find()->where([ "category" => $translationCategoryDetails])->one())
                 $sourceMessageElearningDetails->delete();         
     
            if($sourceMessageElearningFinished = SourceMessage::find()->where([ "category" => $translationCategoryFinished])->one())
                 $sourceMessageElearningFinished->delete();       
     
            if($sourceMessageElearningEmailText = SourceMessage::find()->where([ "category" => $translationCategoryEmailText])->one())
                 $sourceMessageElearningEmailText->delete();          





            return AjaxCalls::RESPONSE_SUCCESS;
        } else {
            // Build the error message
            $errorMessage = Yii::t('app', 'Es ist ein Fehler aufgetreten');
            if (ArrayHelper::getValue($elearningModel->getErrorSummary(true), 0)) {
                $errorMessage .= ': ' . ArrayHelper::getValue($elearningModel->getErrorSummary(true), 0);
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
     * @param Elearning $elearningModel
     * @return bool
     */
    private function validateViewPermission(Elearning $elearningModel) : bool
    {
        
        // Check this elearning is not owned by another company
        if ($elearningModel->company_id !== null &&
            $elearningModel->company_id !== (int)Yii::$app->session->get('companyId')
            ) {
                return false;
            }
            
            // Ensure users can only access this elearning when they are assigned
            if (Yii::$app->user->can('user') &&
                !Elearning::isUserAssigned($elearningModel->id, Yii::$app->user->id)
                ) {
                    return false;
                }
                
                // Check if answer/elearning rules are blocking this elearning
                if (Yii::$app->user->can('moderator') || 
                (Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId'))) {
                    return true;
                }
                
                return true;
    }
    
    /**
     * Handling the functionality for saving answers
     *
     * @return string|array
     * @throws \yii\db\Exception
     */
    public function actionAnswers()
    {
        
        //multilanguage support
        Yii::$app->language =  User::getLanguage(Yii::$app->user->id);
        // ElearningAnswers may not be changed in the customer view of questionnaires
        
  
        // Get post data
        $post = Yii::$app->request->post();
        $elearningId = $post['ElearningId'];
        $questionId = $post['QuestionId'];
        
        
        if(isset($post['field-group']) && isset($post['field-group-shown']))
        { 
            $answerGroupIdsSelect = $post['field-group'];
            $answerGroupIdsShown = $post['field-group-shown'];
                        
            foreach ($answerGroupIdsSelect as  $SanswerGroupId=>$Sanswerlist)
            {
                foreach ($Sanswerlist as $Sid=>$Sanswer)
                {
                    if ($Sanswer < 0)
                    {
                        foreach ($Sanswerlist as $Sid=>$Sanswer)
                            $selectedIds[] = $Sid;
                        
                            Yii::$app->session->set('wrongQuestion', array('questionId'=>$questionId, 'selectedIds'=>$selectedIds)); 
                            Yii::$app->session->set('Qfocus', true);
                            $this->redirect(array('elearning/wrong', 'id'=>$elearningId));
                            return false;
                    }
                    $selectedIds[] = $Sid;
                }
            }
            
            foreach ($answerGroupIdsShown as  $SanswerGroupId=>$Sanswerlist)
            {
                foreach($Sanswerlist as $Sid=>$Sanswer)
                {
                    if ($Sanswer > 0 && !in_array($Sid, $selectedIds))
                    {
                        Yii::$app->session->set('wrongQuestion', array('questionId'=>$questionId, 'selectedIds'=>$selectedIds));
                        Yii::$app->session->set('Qfocus', true);
                        $this->redirect(array('elearning/wrong', 'id'=>$elearningId));
                        return false;
                    }
                }
            }
            
            
        }
        else{
            Yii::$app->session->addFlash(
                'error',
                Yii::t('app', 'Bitte w&auml;hlen Sie mindestens eine Antwort aus der Liste aus.')
                );

            $this->redirect(array('elearning/start', 'id'=>$elearningId));
            return false;
        }

        // Get data from post
        //list($elearningId, $answerGroupId, $answers) = $this->parsePostData($post);
        
        // Get Elearning
        if (!$questionnaire = Elearning::findById($elearningId)) {
            Yii::$app->session->addFlash(
                'error',
                Yii::t('app', 'Wir haben nicht alle benötigten Daten empfangen.')
               );
            $this->redirect(array('elearning/view', 'id'=>$elearningId));
            return false;
        }
        if (isset($answerGroupIdsShown) && is_array($answerGroupIdsShown) && count((array)$answerGroupIdsShown) 
            && isset($answerGroupIdsSelect) && is_array($answerGroupIdsSelect) && count((array)$answerGroupIdsSelect))
             
        {
            
        foreach ($answerGroupIdsShown as  $answerGroupId=>$answerlist)
        {
            $answers = array();
            $selectedAnswers = array();
            $selectedAnswersList = $answerGroupIdsSelect[$answerGroupId];
            
            if (isset($selectedAnswersList) && is_array($selectedAnswersList)) 
            {
                foreach ($selectedAnswersList as $Sid =>$selectId)
                    $selectedAnswers[]= $Sid;
            }

            foreach ($answerlist as $id=>$answer)
            {
                if (in_array($id, $selectedAnswers))
                    $answers[] = array('id'=>$id, 'value'=>$answer, 'isAnswer'=>1);
                else
                    $answers[] = array('id'=>$id, 'value'=>$answer, 'isAnswer'=>0);
            }
                
            
            // Get answer group
            if (!$answerGroup = ElearningAnswerGroup::findElearningAnswerGroupById($answerGroupId)) {
                
                Yii::$app->session->addFlash(
                    'error',
                    Yii::t('app', 'Wir konnten die Frage zu Ihrer Antwort nicht finden.')
                    );
                $this->redirect(array('elearning/view', 'id'=>$elearningId));
                return false;
            }
            
            // We use this id to save files and load the answers
            $elearningId = $questionnaire->id;
            // We use this to load the questions
            $questionnaireQuestionsId = $questionnaire->id;
            
            // Get question from answer group
            if (!$question = ElearningQuestion::findById($answerGroup->question_id)) {
                Yii::$app->session->addFlash(
                    'error',
                    Yii::t('app', 'Wir haben nicht alle benötigten Daten empfangen.')
                    );
                $this->redirect(array('elearning/view', 'id'=>$elearningId));
                return false;
            }
            
            // Check users permission
            if (!$this->validateAnswerPermission($questionnaire, $question)) {
                Yii::$app->session->addFlash(
                    'error',
                    Yii::t('app', 'Sie besitzen nicht Berechtigung, auf diese Frage zu antworten.')
                    );
                $this->redirect(array('elearning/view', 'id'=>$elearningId));
                return false;
            }
            
            // Prepare answers array
            if (count((array)$answers)) {
                // Validate answers
                $errors = ElearningAnswer::validateData($answerGroup->answer_type, $answers);
                
                // Check if validation errors found
                if (!empty($errors)) {
                    Yii::$app->session->addFlash(
                        'error',
                        Yii::t('app', $errors)
                        );
                    $this->redirect(array('elearning/start', 'id'=>$elearningId));
                    return false;
                
                }
            }
            // Determine if this is the default answer or a user answer
            if (Yii::$app->user->can('createQuestion') || Yii::$app->user->can('updateQuestion')) {
                $isDefaultAnswer = true;
            } else {
                $isDefaultAnswer = false;
            }
            // Try to save the answer
            $savedAnswers = ElearningAnswer::saveAnswer($answerGroup->id, $questionnaire->id, $answers, $isDefaultAnswer);
            if (!is_array($savedAnswers)) {
                Yii::$app->session->addFlash(
                    'error',
                    Yii::t('app', 'Ihre Antwort wurde nicht gespeichert.')
                    );
                $this->redirect(array('elearning/start', 'id'=>$elearningId));
                return false;
            }
        }
        }

        // update the statistic
        if (empty($errors)) {
           $finished = ElearningStatistics::updateUserStatisticsForShulung($elearningId);
           
           if($finished)
           {
               Yii::$app->session->set('Efinished',$elearningId);
               $this->redirect(array('elearning/finished'));
           }
        }
        
        if(!$finished)
        {
            Yii::$app->session->addFlash(
                'success',
                Yii::t('app', 'Ihre Antwort wurde gespeichert.')
                );
            $this->redirect(array('elearning/start', 'id'=>$elearningId));
        }
        
    }
    
    /**
     * Get array with mandatory post data
     *
     * @param array $post
     * @return array [questionnaire id, answer group id int, answers]
     */
    private function parsePostData(array $post) : array
    {
        return [
            // Elearning id
            intval(ArrayHelper::getValue($post, 'elearningId')),
            // ElearningAnswer group id
            intval(ArrayHelper::getValue($post, 'groupId')),
            // ElearningAnswer fields
            is_array(ArrayHelper::getValue($post, 'answers')) ? $post['answers'] : []
        ];
    }
    
    /**
     * Validate the users to answer on the given questionnaires question
     *
     * @param Elearning $elearning
     * @param ElearningQuestion $elearningquestion
     * @return bool
     */
    private function validateAnswerPermission(Elearning $elearning, ElearningQuestion $elearningquestion) : bool
    {
        // Check if Elearning id from post is related with calculated Elearning id from answers
        if ($elearningquestion->elearning_id !== $elearning->id
            ) {
                return false;
            }
            
        // Ensure users can only access this questionnaire when they are assigned
        if (Yii::$app->user->can('user') &&
            !Elearning::isUserAssigned($elearningquestion->elearning_id, Yii::$app->user->id)
            ) {
                return false;
            }
                
        // Passed all checks
        return true;
    }
}
