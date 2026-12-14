<?php
namespace frontend\controllers;

use common\models\Company;
use common\models\gii\CompaniesHasUsers;
use common\models\gii\CompaniesQuestionnairesFinish;
use common\models\LoginForm;
use common\models\UploadCompanyPdf;
use common\models\User;
use common\models\Blog;
use frontend\models\PasswordResetRequestForm;
use frontend\models\ResetPasswordForm;
use frontend\models\SignupForm;
use frontend\models\UNUSEDContactForm;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\CookieCollection;
use yii\web\Cookie;
use yii\helpers\ArrayHelper;
use common\components\MailHelper;
use common\models\Elearning;
use common\models\ElearningStatistics;
use common\models\gii\ElearningsHasUsers;
use frontend\components\QuestionnairesTable;
use frontend\models\SourceMessage;
use frontend\models\Message;



/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['@', '?']
                    ]
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['get'],
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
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
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        if (Yii::$app->user->id){
            Yii::$app->language = User::getLanguage(Yii::$app->user->id);
            $language_user = User::getLanguage(Yii::$app->user->id);
            }

		if (\Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        if (Yii::$app->user->can('moderator')) {
            //return $this->render('indexModerator');
			
			if (Yii::$app->user->can('finishQuestionnaire')) {
                
                $questionnairesFinished = Company::isQuestionnairesFinish();
            }
            
            return $this->render('indexModerator', [
                'questionnairesFinished' => (isset($questionnairesFinished))?$questionnairesFinished:false,
                'QFmodel' => new CompaniesQuestionnairesFinish(),
                'modelFile' => new UploadCompanyPdf,
                'contractPdf' => Company::AVcontractexist()
            ]);
        }

        if (Yii::$app->user->can('restrictedadmin')) {
            return $this->redirect(['companies/index']);
        }
        
        if (Yii::$app->user->can('user')) {
            return $this->render('indexUser');
        }
        

        return $this->redirect(['questionnaires/index']);
    }



    /**
     * Displays Dashboard.
     *
     * @return mixed
     */
    public function actionDashboard()
    {
        if (Yii::$app->user->id){
            Yii::$app->language = User::getLanguage(Yii::$app->user->id);
            $language_user = User::getLanguage(Yii::$app->user->id);
            }

		if (\Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        if (Yii::$app->user->can('moderator')) {
            
			
			if (Yii::$app->user->can('finishQuestionnaire')) {
                
                $questionnairesFinished = Company::isQuestionnairesFinish();
            }
            

           /*get last 5 blog Articles */

           $blogArticles = new Blog;
           $blogArticles = Blog::find()->orderBy('id DESC')->limit(5)->all();


           // Get data for table  widget Links
           $category = 13;

           $searchModelDashboard = new QuestionnairesTable();
           $dataProviderDashboard = $searchModelDashboard->searchDashboard(Yii::$app->request->queryParams, $category);


            return $this->render('indexModeratorDashboard', [
                'blogArticles' => $blogArticles,
                'questionnairesFinished' => (isset($questionnairesFinished))?$questionnairesFinished:false,
                'QFmodel' => new CompaniesQuestionnairesFinish(),
                'modelFile' => new UploadCompanyPdf,
                'dataProvider' => $dataProviderDashboard,
                'searchModel' => $searchModelDashboard,
                'contractPdf' => Company::AVcontractexist()
            ]);
        }

        if (Yii::$app->user->can('restrictedadmin')) {
            return $this->redirect(['companies/index']);
        }
        
        if (Yii::$app->user->can('user')) {
            return $this->render('indexUser');
        }
        

        return $this->redirect(['questionnaires/index']);
    }


    
    /**
     * Displays Blog.
     *
     * @return mixed
     */
    public function actionBlog($id)
    {
        if (Yii::$app->user->id){
            Yii::$app->language = User::getLanguage(Yii::$app->user->id);
            $language_user = User::getLanguage(Yii::$app->user->id);
            }

		if (\Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        if (Yii::$app->user->can('moderator')) {
            
			
			if (Yii::$app->user->can('finishQuestionnaire')) {
                
                $questionnairesFinished = Company::isQuestionnairesFinish();
            }
            

           /*get last 5 blog Articles */

           $blogArticle = new Blog;
           
           
            if (!$blogArticle = Blog::find()->where([ 'id' => $id])->one())
            {
                Yii::$app->session->setFlash(
                    'error',
                    'Ist ein Fehler aufgetretten. Blog artikel Id is nicht gültig.'
                );
            }


            return $this->render('indexModeratorBlog', [
                'blogArticle' => $blogArticle,
             ]);
        }

        if (Yii::$app->user->can('restrictedadmin')) {
            return $this->redirect(['companies/index']);
        }
        
        if (Yii::$app->user->can('user')) {
            return $this->render('indexUser');
        }
        

        return $this->redirect(['questionnaires/index']);
    }



    /**
     * Logs in a user.
     *
     * @return mixed
     * @throws \yii\base\Exception
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }
    
        $this->layout = 'login';
        
        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->redirect(Yii::$app->user->getReturnUrl());
        } else {
            return $this->render('login', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Logs out the current user.
     *
     * @return mixed
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

      /**
     * Change the language.
     *
     * @return language
     */

    public function actionLanguage()
    {
        
        $language = Yii::$app->request->post('language');
        $userId = Yii::$app->user->id;
        User::setLanguage($userId, $language);
        Yii::$app->language = $language;

		$languageCookie = new Cookie([
			'name' => 'language',
			'value' => $language,
			'expire' => time() + 60 * 60 * 24 * 30, // 30 days
		]);
		Yii::$app->response->cookies->add($languageCookie);
        $language_user = User::getLanguage($userId);
	    return $this->render('index', [
              

        ]);
    }

    /**
     * Signs user up.
     *
     * @param string $token
     *
     * @return mixed
     */
    public function actionSignup(string $token)
    {
        $this->layout = 'login';

        // If the current user is logged in, log him out on accessing the signup page
        if (!Yii::$app->user->isGuest) {
            Yii::$app->user->logout();
        }

        // Check if token is valid
        if (User::isInvitationLinkValid($token) && $userModel = User::findUserByAuthKey($token)) {
            // Set form scenario
            $userModel->scenario = User::SCENARIO_SIGNUP;

            // Decrypt user data for display
            $userModel->email     = $userModel->getDecryptedEmail();
            $userModel->firstname = $userModel->getDecryptedFirstname();
            $userModel->lastname  = $userModel->getDecryptedLastname();
            $userModel->phone     = $userModel->getDecryptedPhone();
        } else {
            // Token is invalid
            $userModel = User::findUserByAuthKey($token);
            $companyId = CompaniesHasUsers::find()->where(['user_id' => $userModel->id])->one();
            $company  = Company::findIdentity($companyId->company_id);
            $companyName =  $company->name;
            $errorMessageDe = "Leider ist der Link nicht mehr gültig. Bitte wenden Sie sich an die bei ".$companyName." für die Koordination von Datenschutzthemen zuständige Person, um einen neuen Link zugeschickt zu bekommen.";
            $errorMessageEn = "Unfortunately this link has expired. Please request a new link from the person responsible for the coordination of data protection issues at ".$companyName.".";
            $errorMessage = $errorMessageDe." - ".$errorMessageEn;
            Yii::$app->session->setFlash('error', Yii::t('app', $errorMessage));
            return $this->redirect([ 'login' ]);
        }

        // when signup form was submitted
        if (Yii::$app->request->isPost) {
            // Load and validate post data
            if ($userModel->load(Yii::$app->request->post()) && $userModel->signup()) {
                // Perform login
                if (Yii::$app->getUser()->login($userModel)) {
                    // Encrypt user data
                    return $this->goHome();
                }

                // Login failed for whatever reason; redirect to login page
                return $this->redirect([ 'login' ]);
            }
        }

        return $this->render('signup', [
            'userModel' => $userModel,
        ]);
    }

    /**
     * Requests password reset.
     *
     * @return mixed
     * @throws \yii\base\Exception
     */
    public function actionRequestPasswordReset()
    {
        $this->layout = "login";
        
        $model = new PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash(
                    'success',
                    Yii::t(
                        'app',
                        'Folgen Sie zum Zurücksetzen Ihres Passworts den Anweisungen der E-Mail, welche Sie in '.
                        'Kürze bekommen sollten.'
                    )
                );

                return $this->goHome();
            } else {
                Yii::$app->session->setFlash(
                    'error',
                    'Wir konnten Ihre E-Mail Adresse nicht finden.'
                );
            }
        }

        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }

    /**
     * Resets password.
     *
     * @param string $token
     * @return mixed
     * @throws \yii\base\Exception
     */
    public function actionResetPassword(string $token)
    {
        $this->layout = "login";

        try {
            $model = new ResetPasswordForm($token);

            // Reset the password
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
                return $this->goHome();
            }

            // Show password reset form
            return $this->render('resetPassword', [
                'model' => $model,
            ]);
        } catch (\Exception $exception) {
            Yii::error($exception->getMessage());
            Yii::$app->session->setFlash('error', Yii::t('app', $exception->getMessage()));
            return $this->redirect([ 'site/login' ]);
        }
    }



    public function actionSendCronUserReminderBeforeMonthDueDate()
    {

          //site/send-cron-user-reminder-before-month-due-date

      if ($_SERVER['REMOTE_ADDR'] == '127.0.0.1'){   
        //$users = Elearning::getUsersAssignedList();
        $result = "";
        $time = new \DateTime('now');
        $today = $time->format('Y-m-d');
        $due_date =  date('Y-m-d', strtotime('+1 month', strtotime($today)));
        $day = date('l', strtotime($today));

        // monday

        if($day=='Monday')
        {


            echo "<p>today is monday</p>";
            $due_date_start =  date('Y-m-d', strtotime('+28 days', strtotime($today)));
            $due_date_end =  date('Y-m-d', strtotime('+30 days', strtotime($today)));
            echo "<p>query:   [ '=', 'system_assigned', 1 ] AND    [ '=', 'repeat_training', 1 ] AND   [ '>=', 'due_date', $due_date_start ] AND   [ '<=', 'due_date', $due_date_end ] </p>";

            echo "<p> due_date_start: ". $due_date_start . " and $due_date_end: ".$due_date_end ."</p>";

            $users =  ElearningsHasUsers::find()
            ->orWhere([
                    'and',
                    ['>=','due_date', $due_date_start],
                    ['<=','due_date', $due_date_end],
                    ['system_assigned'=>1],
                    ['repeat_training'=>1],

            ])
            ->all();


            $result = "";
            
            foreach ($users as $key => $user) 
            {
            
                $result = $result. "<p>".$key." user that today has a due_date+30:  ".$user['users_id']."</p>"  ;
                $elearningModel = Elearning::findById($user['elearnings_id']);
        
                $subject = 'Schulung "'.$elearningModel->title.'" wieder verfügbar! / Training "'.$elearningModel->title.'" available again!';
                
                
                //only active users will be taken in consideration
                $User = User::findOne([
                    "id" => $user["users_id"],
                    "status" => User::STATUS_ACTIVE,
                ]);

                    //get user statistic and get if training is closed.
                $userStatistics = ElearningStatistics::findAll([
                        "id" => $user["users_id"],
                        "elearning_id" => $elearningModel->id, 
                    ]);

            if($User){

            

            //if due_date in the past, and result == 0  then --> send E-Mail
                // here sendMail

                $userCompany = CompaniesHasUsers::find()->where([ 'user_id' => $User->id])->one();
                $company = Company::find()->where([ 'id' => $userCompany->company_id])->one();
                $companyName = $company->name;

                $sendMail = MailHelper::sendSchulungAgainMail([
                    'email' => $User->getDecryptedEmail(),
                    'salutation' => $User->salutation,
                    'firstname' => $User->getDecryptedFirstname(),
                    'lastname' => $User->getDecryptedLastname(),
                    'companyName' => (isset($companyName)) ? $company->name : '',
                    'due_date' => $due_date,
                    'elearningModel' => $elearningModel,
                'subject' => $subject,
                ]);

                
                $result = $result. "<p> User ".$user['users_id']." : email: ". $User->getDecryptedEmail()." - firstname: ". $User->getDecryptedFirstname()." - lastname: ".$User->getDecryptedLastname()." - due_date in ElearnigsHasUsers: ".$user['due_date']."- system_assigned: ".$user['system_assigned']."- repeat_training: ".$user['repeat_training']."- repeat_interval: ".$user['repeat_interval'];
                $user_statistics = ElearningStatistics::find()->where([ 'user_id' => $User->id ])->all();
                foreach ($user_statistics as $user_statistic)
                {
                    $result = $result. "<p> Statistic User ID: ".$user_statistic->user_id. " result: ".$user_statistic->result." created_at: ".$user_statistic->created_at." updated_at: ".$user_statistic->updated_at." ended_at: ".$user_statistic->ended_at;
                }
        
                $result = $result. "<p> User ".$user['users_id']." is active. E-Mail sent. </p>";
                
            } else {

                $result = $result. "<p> User ".$user['users_id']." is inactive. E-Mail  not sent. </p>";
            }
                
            }

            
            $result = $result. " SendCronUserReminderBeforeMonthDueDate is called with the due_date: ".$due_date;
            return $result;


        } else {    


        // not monday

            echo "<p>today is not monday</p>";
            echo "<p>".$due_date."</p>";
            
            $users =  ElearningsHasUsers::find()
            ->orWhere([
                    'and',
                    ['due_date'=>$due_date],
                    ['system_assigned'=>1],
                    ['repeat_training'=>1]
            ])
            ->all();

        



            
            $result = "";
            
            foreach ($users as $key => $user) 
            {
            
                $result = $result. "<p>".$key." user that today has a due_date+30:  ".$user['users_id']."</p>"  ;
                $elearningModel = Elearning::findById($user['elearnings_id']);
        
                $subject = 'Schulung "'.$elearningModel->title.'" wieder verfügbar! / Training "'.$elearningModel->title.'" available again!';
                
                
                //only active users will be taken in consideration
                $User = User::findOne([
                    "id" => $user["users_id"],
                    "status" => User::STATUS_ACTIVE,
                ]);

                    //get user statistic and get if training is closed.
                $userStatistics = ElearningStatistics::findAll([
                        "id" => $user["users_id"],
                        "elearning_id" => $elearningModel->id, 
                    ]);

            if($User){

            

            //if due_date in the past, and result == 0  then --> send E-Mail
                // here sendMail

                $userCompany = CompaniesHasUsers::find()->where([ 'user_id' => $User->id])->one();
                $company = Company::find()->where([ 'id' => $userCompany->company_id])->one();
                $companyName = $company->name;

                $sendMail = MailHelper::sendSchulungAgainMail([
                    'email' => $User->getDecryptedEmail(),
                    'salutation' => $User->salutation,
                    'firstname' => $User->getDecryptedFirstname(),
                    'lastname' => $User->getDecryptedLastname(),
                    'companyName' => (isset($companyName)) ? $company->name : '',
                    'due_date' => $due_date,
                    'elearningModel' => $elearningModel,
                'subject' => $subject,
                ]);

                
                $result = $result. "<p> User ".$user['users_id']." : email: ". $User->getDecryptedEmail()." - firstname: ". $User->getDecryptedFirstname()." - lastname: ".$User->getDecryptedLastname()." - due_date in ElearnigsHasUsers: ".$user['due_date']."- system_assigned: ".$user['system_assigned']."- repeat_training: ".$user['repeat_training']."- repeat_interval: ".$user['repeat_interval'];
                $user_statistics = ElearningStatistics::find()->where([ 'user_id' => $User->id ])->all();
                foreach ($user_statistics as $user_statistic)
                {
                    $result = $result. "<p> Statistic User ID: ".$user_statistic->user_id. " result: ".$user_statistic->result." created_at: ".$user_statistic->created_at." updated_at: ".$user_statistic->updated_at." ended_at: ".$user_statistic->ended_at;
                }
        
                $result = $result. "<p> User ".$user['users_id']." is active. E-Mail sent. </p>";
                
            } else {

                $result = $result. "<p> User ".$user['users_id']." is inactive. E-Mail  not sent. </p>";
            }
                
            }

            
            $result = $result. " SendCronUserReminderBeforeMonthDueDate is called with the due_date: ".$due_date;
            return $result;
         } // end else
      } //end if
    
    }


    public function actionSendCronUserReminderBeforeWeekDueDate()
    {

        //DDSC-64
        //send-cron-user-reminder-before-week-due-date
        //run once per week
     if ($_SERVER['REMOTE_ADDR'] == '127.0.0.1'){   
    
    
  
            $users = Elearning::getUsersAssignedList();
            $time = new \DateTime('now');
            $today = $time->format('Y-m-d');
            $due_date =  date('Y-m-d', strtotime('+1 week', strtotime($today)));
            $day = date('l', strtotime($today));

            // monday

            if($day=='Monday')
            {

                echo "<p>today is monday</p>";
                $due_date_start =  date('Y-m-d', strtotime('+5 days', strtotime($today)));
                $due_date_end =  date('Y-m-d', strtotime('+7 days', strtotime($today)));
                echo "<p>query:   [ '=', 'system_assigned', 1 ] AND    [ '=', 'repeat_training', 1 ] AND   [ '>=', 'due_date', $due_date_start ] AND   [ '<=', 'due_date', $due_date_end ]  OR  </p>";
                echo "<p>[ '=', 'system_assigned', 0 ] AND    [ '=', 'repeat_training', 0 ] AND   [ '>=', 'due_date', $due_date_start ] AND   [ '<=', 'due_date', $due_date_end ]  OR  </p>";
                echo "<p> due_date_start: ". $due_date_start . " and $due_date_end: ".$due_date_end ."</p>";
    
                 
                $users = ElearningsHasUsers::find()
                ->orWhere(['and',
                          ['>=','due_date', $due_date_start],
                          ['<=','due_date', $due_date_end],
                          ['system_assigned'=>0]
                         ])
                ->orWhere(['and',
                          ['>=','due_date', $due_date_start],
                          ['<=','due_date', $due_date_end],
                          ['system_assigned'=>1],
                          ['repeat_training'=>1]
                         ])
                ->all();
                
                
                  foreach ($users as $user) 
                {
                
                        echo "<p>user that today has a due_date+7:  ".$user['users_id']."</p>"  ;
                        $elearningModel = Elearning::findById($user['elearnings_id']);
                
                        $subject = $elearningModel->title.'- Ihre Teilnahme / Your participation';
                        
                        
                        //only active users will be taken in consideration
                        $User = User::findOne([
                            "id" => $user["users_id"],
                            "status" => User::STATUS_ACTIVE,
                        ]);
    
                        $due_date = date('d.m.Y' , strtotime($user['due_date']));
            
                    if($User){
                        
                        //if due_date in the past, and result == 0  then --> send E-Mail
                       
                        $userCompany = CompaniesHasUsers::find()->where([ 'user_id' => $User->id])->one();
                        $company = Company::find()->where([ 'id' => $userCompany->company_id])->one();
                        $companyName = $company->name;
                       
    
                        $sendMail = MailHelper::sendSchulungMailReminderBeforeDueDate([
                                    'email' => $User->getDecryptedEmail(),
                                    'salutation' => $User->salutation,
                                    'firstname' => $User->getDecryptedFirstname(),
                                    'lastname' => $User->getDecryptedLastname(),
                                    'due_date' => $due_date,
                                    'companyName' => (isset($companyName)) ? $company->name : '',
                                    'elearningModel' => $elearningModel,
                                    'subject' => $subject,
                                ]);
                        
                        echo "<p> User ".$user['users_id']." is active. E-Mail sent. </p>";
                    
                    } else {
            
                        echo "<p> User ".$user['users_id']." is inactive. No E-Mail sent. </p>";
                    }
                   
                }
    
              return " sendSendCronUserReminderBeforeDueDate is called with the due_date: ".$due_date;


            } else {    


            // not monday    

            echo "<p>today is not monday</p>";
            $users = ElearningsHasUsers::find()
            ->orWhere(['and',
                      ['due_date'=>$due_date],
                      ['system_assigned'=>0]
                     ])
            ->orWhere(['and',
                      ['due_date'=>$due_date],
                      ['system_assigned'=>1],
                      ['repeat_training'=>1]
                     ])
            ->all();
            
            // ->andWhere(['=', 'repeat_training', 0])
              // ->andWhere(['=', 'system_assigned', 0])  //not assigned by the system means that are the correct one
              //->andWhere(['=', 'due_date', $due_date])     
            
            
              foreach ($users as $user) 
            {
            
                    echo "<p>user that today has a due_date+7:  ".$user['users_id']."</p>"  ;
                    $elearningModel = Elearning::findById($user['elearnings_id']);
            
                    $subject = $elearningModel->title.'- Ihre Teilnahme / Your participation';
                    
                    
                    //only active users will be taken in consideration
                    $User = User::findOne([
                        "id" => $user["users_id"],
                        "status" => User::STATUS_ACTIVE,
                    ]);

                    $due_date = date('d.m.Y' , strtotime($user['due_date']));
        
                if($User){
                    
                    //if due_date in the past, and result == 0  then --> send E-Mail

                   

                    $sendMail = MailHelper::sendSchulungMailReminderBeforeDueDate([
                                'email' => $User->getDecryptedEmail(),
                                'salutation' => $User->salutation,
                                'firstname' => $User->getDecryptedFirstname(),
                                'lastname' => $User->getDecryptedLastname(),
                                'due_date' => $due_date,
                                'elearningModel' => $elearningModel,
                                'subject' => $subject,
                            ]);
                    
                    echo "<p> User ".$user['users_id']." is active. E-Mail sent. </p>";
                
                } else {
        
                    echo "<p> User ".$user['users_id']." is inactive. No E-Mail sent. </p>";
                }
               
            }

          return " sendSendCronUserReminderBeforeDueDate is called with the due_date: ".$due_date;
        } // end else
    } //end if
    
    }

    
    public function actionSendCronUserReminderAfterDueDate()
    {

        //DDSC-64
        //site/send-cron-user-reminder-after-due-date
     if ($_SERVER['REMOTE_ADDR'] == '127.0.0.1')
     {   
 
        $users = Elearning::getUsersAssignedList();
        $time = new \DateTime('now');
        $today = $time->format('d-m-Y');
        $due_date =  date('Y-m-d');
        $day = date('l', strtotime($today));
        $day_week = date('l', strtotime($today));
        $day_month = date('d');;
        $result = "";

        if (($day_month == '1' && $day_week != 'Saturday' && $day_week != 'Sunday') ||
           (($day_month == '2' || $day_month == '3') && $day_week == 'Monday'))
         {
             //today is 1st of the month during the week or 2nd or 3rd on mondays
             
             $users = ElearningsHasUsers::find()
             ->orWhere(['and',
             ['<=', 'due_date', $due_date],
             ['system_assigned'=>0]
             ])
             ->orWhere(['and',
             ['<=', 'due_date', $due_date],
             ['system_assigned'=>1],
             ['repeat_training'=>1]
             ])->all();


            
            $result = "";
            $result = $result. "today is 1st of the month during the week or 2nd or 3rd on mondays";
            foreach ($users as $key => $user) 
            {
            
                    $result = $result. "<p>iteration Nr. ".$key." user that today has a due_date:  ".$user['users_id']."</p>"  ;
                    $elearningModel = Elearning::findById($user['elearnings_id']);
            
                    $subject = $elearningModel->title.'- Teilnahme überfällig / participation overdue';
                    
                    
                    //only active users will be taken in consideration
                    $User = User::findOne([
                        "id" => $user["users_id"],
                        "status" => User::STATUS_ACTIVE,
                    ]);

                    $due_date = date('d.m.Y' , strtotime($user['due_date']));
        
                if($User){
                    
                    //if due_date in the past, and result == 0  then --> send E-Mail

                
                    $result = $result. "<p> User ".$user['users_id']." : email: ". $User->getDecryptedEmail()." - firstname: ". $User->getDecryptedFirstname()." - lastname: ".$User->getDecryptedLastname()." - due_date in ElearnigsHasUsers: ".$user->due_date."- system_assigned: ".$user->system_assigned."- repeat_training: ".$user->repeat_training."- repeat_interval: ".$user->repeat_interval;
                    $user_statistics = ElearningStatistics::find()->where([ 'user_id' => $User->id ])->all();
                    foreach ($user_statistics as $user_statistic)
                    {
                        $result = $result. "<p> Statistic User ID: ".$user_statistic->user_id. " result: ".$user_statistic->result." created_at: ".$user_statistic->created_at." updated_at: ".$user_statistic->updated_at." ended_at: ".$user_statistic->ended_at;

                    }
                
                    
                

                    if ( $user_statistic->result == 1 && $user->system_assigned == 0  && $user->repeat_training == 0   ) {
                            
                        $result = $result. "<p> User ".$user['users_id']." is active with one time training. E-Mail not sent. </p>";
                    } else {

                        $userCompany = CompaniesHasUsers::find()->where([ 'user_id' => $User->id])->one();
                        $company = Company::find()->where([ 'id' => $userCompany->company_id])->one();
                        $companyName = $company->name;

                        $sendMail = MailHelper::sendSchulungMailReminderAfterDueDate([
                            'email' => $User->getDecryptedEmail(),
                            'salutation' => $User->salutation,
                            'firstname' => $User->getDecryptedFirstname(),
                            'lastname' => $User->getDecryptedLastname(),
                            'due_date' => $due_date,
                            'companyName' => (isset($companyName)) ? $company->name : '',
                            'elearningModel' => $elearningModel,
                            'subject' => $subject,
                        ]);

                        $result = $result. "<p> User ".$user['users_id']." is active. E-Mail sent. </p>";
                

                    }
                
                } else {
        
                    $result = $result. "<p> User ".$user['users_id']." is inactive. No E-Mail sent. </p>";
                }
            } //end foreach        
             
           
        }  // end if
        else
        {
            $result = $result. " today is not 1st of the month during the week or 2nd or 3rd on mondays";
        }


        $result = $result. " sendCronUserReminderAfterDueDate is called";
        return $result;
        

        
      
      } // end if
    
    }


    public function actionTestSendCronUserReminderBeforeMonthDueDate($input_date)
    {

        //http://localhost:8080/site/test-send-cron-user-reminder-before-month-due-date?input_date=2022-06-26

     //if (Yii::$app->user->can('superadmin') ){  
       // $users = Elearning::getUsersAssignedList();
        $time = new \DateTime('now');
        //$today = $time->format('d-m-Y');
        $today = $input_date;
        $due_date =  date('Y-m-d', strtotime('+1 month', strtotime($today)));
        $day = date('l', strtotime($today));

        

        // monday

        if($day=='Monday')
        {

            echo "<p>today is monday</p>";
            $due_date_start =  date('Y-m-d', strtotime('+28 days', strtotime($today)));
            $due_date_end =  date('Y-m-d', strtotime('+30 days', strtotime($today)));
            echo "<p>query:   [ '=', 'system_assigned', 1 ] AND    [ '=', 'repeat_training', 1 ] AND   [ '>=', 'due_date', $due_date_start ] AND   [ '<=', 'due_date', $due_date_end ] </p>";

            echo "<p> due_date_start: ". $due_date_start . " and $due_date_end: ".$due_date_end ."</p>";

            $users =  ElearningsHasUsers::find()
            ->orWhere([
                    'and',
                    ['>=','due_date', $due_date_start],
                    ['<=','due_date', $due_date_end],
                    ['system_assigned'=>1],
                    ['repeat_training'=>1],

            ])
            ->all();


            $result = "";
            
            foreach ($users as $key => $user) 
            {
            
                $result = $result. "<p>".$key." user that today has a >= due_date+28 and <= due_date+30:  ".$user['users_id']."</p>"  ;
                $elearningModel = Elearning::findById($user['elearnings_id']);
        
                $subject = 'Schulung "'.$elearningModel->title.'" wieder verfügbar! / Training '.$elearningModel->title.'" available again!';
                
                
                //only active users will be taken in consideration
                $User = User::findOne([
                    "id" => $user["users_id"],
                    "status" => User::STATUS_ACTIVE,
                ]);

                    //get user statistic and get if training is closed.
                $userStatistics = ElearningStatistics::findAll([
                        "id" => $user["users_id"],
                        "elearning_id" => $elearningModel->id, 
                    ]);

            if($User){

            

            //if due_date in the past, and result == 0  then --> send E-Mail
                // here MailSend




                $result = $result. "<p> User ".$user['users_id']." : email: ". $User->getDecryptedEmail()." - firstname: ". $User->getDecryptedFirstname()." - lastname: ".$User->getDecryptedLastname()." - due_date in ElearnigsHasUsers: ".$user['due_date']."- system_assigned: ".$user['system_assigned']."- repeat_training: ".$user['repeat_training']."- repeat_interval: ".$user['repeat_interval'];
                $user_statistics = ElearningStatistics::find()->where([ 'user_id' => $User->id ])->all();
                foreach ($user_statistics as $user_statistic)
                {
                    $result = $result. "<p> Statistic User ID: ".$user_statistic->user_id. " result: ".$user_statistic->result." created_at: ".$user_statistic->created_at." updated_at: ".$user_statistic->updated_at." ended_at: ".$user_statistic->ended_at;
                }
        
                $result = $result. "<p> User ".$user['users_id']." is active. E-Mail sent. </p>";
                
            } else {

                $result = $result. "<p> User ".$user['users_id']." is inactive. E-Mail  not sent. </p>";
            }
                
            }

            
            $result = $result. " test sendCron is called with the due_date: ".$due_date." - intro: ".$input_date;
            return $result;


          // *****end if monday
        } else {

        // not monday
            echo "<p>today is not monday</p>";
            $due_date =  date('Y-m-d', strtotime('+1 month', strtotime($today)));
            echo "<p>query:   [ '=', 'system_assigned', 1 ] AND    [ '=', 'repeat_training', 1 ] AND   [ '=', 'due_date', $due_date ]  </p>";

            $users =  ElearningsHasUsers::find()
            ->orWhere([
                    'and',
                    ['due_date'=>$due_date],
                    ['system_assigned'=>1],
                    ['repeat_training'=>1],

            ])
            ->all();


            $result = "";
            
            foreach ($users as $key => $user) 
            {
            
                $result = $result. "<p>".$key." user that today has a due_date+30:  ".$user['users_id']."</p>"  ;
                $elearningModel = Elearning::findById($user['elearnings_id']);
        
                $subject = 'Schulung "'.$elearningModel->title.'" wieder verfügbar! / Training '.$elearningModel->title.'" available again!';
                
                
                //only active users will be taken in consideration
                $User = User::findOne([
                    "id" => $user["users_id"],
                    "status" => User::STATUS_ACTIVE,
                ]);

                    //get user statistic and get if training is closed.
                $userStatistics = ElearningStatistics::findAll([
                        "id" => $user["users_id"],
                        "elearning_id" => $elearningModel->id, 
                    ]);

            if($User){

            

            //if due_date in the past, and result == 0  then --> send E-Mail
                // here MailSend




                $result = $result. "<p> User ".$user['users_id']." : email: ". $User->getDecryptedEmail()." - firstname: ". $User->getDecryptedFirstname()." - lastname: ".$User->getDecryptedLastname()." - due_date in ElearnigsHasUsers: ".$user['due_date']."- system_assigned: ".$user['system_assigned']."- repeat_training: ".$user['repeat_training']."- repeat_interval: ".$user['repeat_interval'];
                $user_statistics = ElearningStatistics::find()->where([ 'user_id' => $User->id ])->all();
                foreach ($user_statistics as $user_statistic)
                {
                    $result = $result. "<p> Statistic User ID: ".$user_statistic->user_id. " result: ".$user_statistic->result." created_at: ".$user_statistic->created_at." updated_at: ".$user_statistic->updated_at." ended_at: ".$user_statistic->ended_at;
                }
        
                $result = $result. "<p> User ".$user['users_id']." is active. E-Mail sent. </p>";
                
            } else {

                $result = $result. "<p> User ".$user['users_id']." is inactive. E-Mail  not sent. </p>";
            }
                
            }

            
            $result = $result. " test sendCron is called with the due_date: ".$due_date." - intro: ".$input_date;
            return $result;
          }  // end else notmonday
       // } //end if
    
    }


    public function actionTestSendCronUserReminderBeforeWeekDueDate($input_date)
    {

        //DDSC-64
        //http://localhost:8080/site/test-send-cron-user-reminder-before-week-due-date?input_date=2022-06-26
        //run once per week
      //if (Yii::$app->user->can('superadmin') ){   
        
  
        $users = Elearning::getUsersAssignedList();
        $time = new \DateTime('now');
        $today = $input_date;
        $due_date =  date('Y-m-d', strtotime('+1 week', strtotime($today)));
        $day = date('l', strtotime($today));





      // monday

      if ($day=='Monday') {
            echo "<p>today is monday</p>";
            $due_date_start =  date('Y-m-d', strtotime('+5 days', strtotime($today)));
            $due_date_end =  date('Y-m-d', strtotime('+7 days', strtotime($today)));
            echo "<p>query:   [ '=', 'system_assigned', 1 ] AND    [ '=', 'repeat_training', 1 ] AND   [ '>=', 'due_date', $due_date_start ] AND   [ '<=', 'due_date', $due_date_end ]  OR  </p>";
            echo "<p>[ '=', 'system_assigned', 0 ] AND    [ '=', 'repeat_training', 0 ] AND   [ '>=', 'due_date', $due_date_start ] AND   [ '<=', 'due_date', $due_date_end ]  OR  </p>";
            echo "<p> due_date_start: ". $due_date_start . " and $due_date_end: ".$due_date_end ."</p>";

             
            $users = ElearningsHasUsers::find()
            ->orWhere(['and',
                      ['>=','due_date', $due_date_start],
                      ['<=','due_date', $due_date_end],
                      ['system_assigned'=>0]
                     ])
            ->orWhere(['and',
                      ['>=','due_date', $due_date_start],
                      ['<=','due_date', $due_date_end],
                      ['system_assigned'=>1],
                      ['repeat_training'=>1]
                     ])
            ->all();
            


            $result = "";

              foreach ($users as $user) 
            {
            
                $result = $result. "<p>user that today has a due_date:  ".$user['users_id']."</p>"  ;
                $elearningModel = Elearning::findById($user['elearnings_id']);
            
                $subject = $elearningModel->title.'- Ihre Teilnahme / Your participation';
                    
                    
                    //only active users will be taken in consideration
               $User = User::findOne([
                        "id" => $user["users_id"],
                        "status" => User::STATUS_ACTIVE,
                    ]);

                    $due_date = date('d.m.Y' , strtotime($user['due_date']));
        
                if($User){
                    
                    //if due_date in the past, and result == 0  then --> send E-Mail

                   

               
                    
                    $result = $result. "<p> User ".$user['users_id']." : email: ". $User->getDecryptedEmail()." - firstname: ". $User->getDecryptedFirstname()." - lastname: ".$User->getDecryptedLastname()." - due_date in ElearnigsHasUsers: ".$user->due_date."- system_assigned: ".$user->system_assigned."- repeat_training: ".$user->repeat_training."- repeat_interval: ".$user->repeat_interval;
                    $user_statistics = ElearningStatistics::find()->where([ 'user_id' => $User->id ])->all();
                    foreach ($user_statistics as $user_statistic)
                    {
                        $result = $result. "<p> Statistic User ID: ".$user_statistic->user_id. " result: ".$user_statistic->result." created_at: ".$user_statistic->created_at." updated_at: ".$user_statistic->updated_at." ended_at: ".$user_statistic->ended_at;

                    }

                    
                    $result = $result. "<p> User ".$user['users_id']." is active. E-Mail sent. </p>";
                
                } else {
                    
                    $result = $result. "<p> User ".$user['users_id']." is inactive. No E-Mail sent. </p>";
                }
               
            }

            $result = $result. " test sendSendCronUserReminderBeforeDueDate is called with the due_date: ".$due_date." - intro: ".$input_date;
            return $result;

          // *****end if monday
      } else {

         //not monday
            echo "<p>today is not monday</p>";
            echo "<p>query: [ due_date =>due_date], ['system_assigned'=>0],['repeat_training'=>0] AND [ due_date'=>due_date], ['system_assigned'=>1],['repeat_training'=>1] </p>";
  
            $users = Elearning::getUsersAssignedList();
            $time = new \DateTime('now');
            $today = $input_date;
            $due_date =  date('Y-m-d', strtotime('+1 week', strtotime($today)));
            
            $users = ElearningsHasUsers::find()
            ->orWhere(['and',
                      ['due_date'=>$due_date],
                      ['system_assigned'=>0]
                     ])
            ->orWhere(['and',
                      ['due_date'=>$due_date],
                      ['system_assigned'=>1],
                      ['repeat_training'=>1]
                     ])
            ->all();
            


            $result = "";
              foreach ($users as $user) 
            {
            
                $result = $result. "<p>user that today has a due_date:  ".$user['users_id']."</p>"  ;
                $elearningModel = Elearning::findById($user['elearnings_id']);
            
                $subject = $elearningModel->title.'- Ihre Teilnahme / Your participation';
                    
                    
                    //only active users will be taken in consideration
               $User = User::findOne([
                        "id" => $user["users_id"],
                        "status" => User::STATUS_ACTIVE,
                    ]);

                    $due_date = date('d.m.Y' , strtotime($user['due_date']));
        
                if($User){
                    
                    //if due_date in the past, and result == 0  then --> send E-Mail

                   

              
                    
                    $result = $result. "<p> User ".$user['users_id']." : email: ". $User->getDecryptedEmail()." - firstname: ". $User->getDecryptedFirstname()." - lastname: ".$User->getDecryptedLastname()." - due_date in ElearnigsHasUsers: ".$user->due_date."- system_assigned: ".$user->system_assigned."- repeat_training: ".$user->repeat_training."- repeat_interval: ".$user->repeat_interval;
                    $user_statistics = ElearningStatistics::find()->where([ 'user_id' => $User->id ])->all();
                    foreach ($user_statistics as $user_statistic)
                    {
                        $result = $result. "<p> Statistic User ID: ".$user_statistic->user_id. " result: ".$user_statistic->result." created_at: ".$user_statistic->created_at." updated_at: ".$user_statistic->updated_at." ended_at: ".$user_statistic->ended_at;

                    }

                    
                    $result = $result. "<p> User ".$user['users_id']." is active. E-Mail sent. </p>";
                
                } else {
                    
                    $result = $result. "<p> User ".$user['users_id']." is inactive. No E-Mail sent. </p>";
                }
               
            }

            $result = $result. " test sendSendCronUserReminderBeforeDueDate is called with the due_date: ".$due_date." - intro: ".$input_date;
            return $result;
        } //end else 
      //} //end if
    
    }


    public function actionTestSendCronUserReminderAfterDueDate($input_date)
    {

        //DDSC-64
        //site/test-send-cron-user-reminder-after-due-date?input_date=2023-05-19
      //if (Yii::$app->user->can('superadmin') ){   
 
        $users = Elearning::getUsersAssignedList();
        $time = new \DateTime('now');
        $today = $input_date;
        $due_date =  date('Y-m-d');
        $day_week = date('l', strtotime($today));
        $day_month = date('d', strtotime($today));;

        // $users = ElearningsHasUsers::find()
        // ->andWhere(['=', 'repeat_training', 0])
        // ->andWhere(['=', 'system_assigned', 0])  //not assigned by the system means that are the correct one
        // ->andWhere(['<=', 'due_date', $due_date])
        // ->asArray()
        // ->all();

        echo "actionUserReminderAfterDueDate is called with the due_date: ".$due_date." - intro: ".$input_date;

        /**
         * 
         *   
         *   day_month            day_week
         *
         *     1          AND    !saturday OR !sunday
         *
         *     2 or 3     AND    monday      
         * 
         * 
         */
        
         $result = "";
        
        
         if (($day_month == '1' && $day_week != 'Saturday' && $day_week != 'Sunday') ||
             (($day_month == '2' || $day_month == '3') && $day_week == 'Monday'))
          {
                


                echo "<p>today is day_month:".$day_month." and day_week: ".$day_week."</p>"; 
                echo "<p>today is 1st of the month during the week or 2nd or 3rd on mondays</p>";
                echo "<p>query: [ due_date =>due_date], ['system_assigned'=>0] AND [ due_date'=>due_date], ['system_assigned'=>1],['repeat_training'=>1] </p>";
                
                
                $users = ElearningsHasUsers::find()
                ->orWhere(['and',

                ['<=','due_date',$due_date],
                ['system_assigned'=>0]
                ])
                ->orWhere(['and',

                ['<=','due_date', $due_date],
                ['system_assigned'=>1],
                ['repeat_training'=>1]
                ])->all();

                /*
                $usersQuery = ElearningsHasUsers::find()
                ->orWhere(['and',
                ['<=', 'due_date', $due_date],
                ['system_assigned'=>0],
                ['repeat_training'=>0]
                ])
                ->orWhere(['and',
                ['<=', 'due_date', $due_date],
                ['system_assigned'=>1],
                ['repeat_training'=>1]
                ]);

                echo "<p>sql query: ".$usersQuery->createCommand()->getRawSql() ."</p>";
                */
                
                


                    $result = "";

                    foreach ($users as $key => $user) 
                    {
                    
                            $result = $result. "<p>".$key." user that today has a due_date:  ".$user['users_id']."</p>"  ;
                            $elearningModel = Elearning::findById($user['elearnings_id']);
                    

                            //if elearning id == 1 , then true
                            if (!is_null($elearningModel)  && $elearningModel->id == 1)
                            {
                                $subject = $elearningModel->title.'- Teilnahme überfällig / participation overdue';
                            }
                            
                            
                            //only active users will be taken in consideration
                            $User = User::findOne([
                                "id" => $user["users_id"],
                                "status" => User::STATUS_ACTIVE,
                            ]);

                            $due_date = date('d.m.Y' , strtotime($user['due_date']));
                
                        if($User){
                            
                            //if due_date in the past, and result == 0  then --> send E-Mail

                        

                            //  $sendMail = MailHelper::sendSchulungMailReminderBeforeDueDate([
                            //              'email' => $User->getDecryptedEmail(),
                            //              'salutation' => $User->salutation,
                            //              'firstname' => $User->getDecryptedFirstname(),
                            //              'lastname' => $User->getDecryptedLastname(),
                            //              'due_date' => $due_date,
                            //              'elearningModel' => $elearningModel,
                            //              'subject' => $subject,
                            //          ]);
                            
                            $result = $result. "<p> User ".$user['users_id']." : email: ". $User->getDecryptedEmail()." - firstname: ". $User->getDecryptedFirstname()." - lastname: ".$User->getDecryptedLastname()." - due_date in ElearnigsHasUsers: ".$user->due_date."- system_assigned: ".$user->system_assigned."- repeat_training: ".$user->repeat_training."- repeat_interval: ".$user->repeat_interval;
                            $user_statistics = ElearningStatistics::find()->where([ 'user_id' => $User->id ])->all();
                            foreach ($user_statistics as $user_statistic)
                            {
                                $result = $result. "<p> Statistic User ID: ".$user_statistic->user_id. " result: ".$user_statistic->result." created_at: ".$user_statistic->created_at." updated_at: ".$user_statistic->updated_at." ended_at: ".$user_statistic->ended_at;

                            }

                            if ( $user_statistic->result == 1 && $user->system_assigned == 0  && $user->repeat_training == 0   ) {
                                
                                $result = $result. "<p> User ".$user['users_id']." is active with one time training. E-Mail not sent. </p>";
                            } else {

                                $userCompany = CompaniesHasUsers::find()->where([ 'user_id' => $User->id])->one();
                                $company = Company::find()->where([ 'id' => $userCompany->company_id])->one();
                                $companyName = $company->name;
            
                                $result = $result. "<p> User ".$user['users_id']." is active. E-Mail sent. </p>";
                        

                            }
                        
                        } else {
                            
                            $result = $result. "<p> User ".$user['users_id']." is inactive. No E-Mail sent. </p>";
                        }
                    
                    }
                    $result = $result. " actionTestSendCronUserReminderAfterDueDate is called with the due_date: ".$due_date." - intro: ".$input_date;
                    return $result; 
                // *****end if monday
        } else {
         //not 1st of the mont during weekends and 2 or 3 at mondays
         echo "<p>today is day_month:".$day_month." and day_week: ".$day_week."</p>";
         echo "<p>today is not 1st of the month during the week or 2nd or 3rd on mondays</p></p>";
             
        } //end else
    
    }



    public function actionTestSendCronUserSpecialReminderAfterDueDate($input_date)
    {

        //DDSC-64
        //site/test-send-cron-user-special-reminder-after-due-date?input_date=2024-02-19
  
 
        $users = Elearning::getUsersAssignedList();
        $time = new \DateTime('now');
        $today = $time->format('d-m-Y');
        $due_date =  date('Y-m-d');
        $day_week = date('l', strtotime($today));
        $day_month = date('d');;

        echo "<p>Test send Cron user Special Reminder after Due Date</p>";
        echo "<p>query: [ due_date =>due_date], ['system_assigned'=>0]['repeat_training'=>1]</p>";
        
        /**
         * 
         *   
         *   day_month            day_week
         *
         *     1          AND    !saturday OR !sunday
         *
         *     2 or 3     AND    monday      
         * 
         * 
         */
        
        $result = "";
        
        
        if ( ($day_month=='1' && ( $day_week != 'Saturday' || $day_week != 'Sunday')) ||
             (($day_month=='2' || $day_month=='3')  && ( $day_week == 'Monday' ))
            ) {


                $result = $result. "<p>today is 1st of the month during the week or 2nd or 3rd on mondays</p>";

            $users = ElearningsHasUsers::find()
            ->orWhere(['and',
            ['<=', 'due_date', $due_date],
            ['system_assigned'=>0],
            ['repeat_training'=>1]
            ])
            ->all();

      
        




            foreach ($users as $key => $user) 
            {
            
                    $result = $result. "<p>".$key." user that today has a due_date:  ".$user['users_id']."</p>"  ;
                    $elearningModel = Elearning::findById($user['elearnings_id']);
         

                    //if elearning id == 1 , then true
                   if (!is_null($elearningModel)  && $elearningModel->id == 1)
                   {
                        $subject = $elearningModel->title.': Teilnahme überfällig / Data Protection Basics: participation overdue';
                    } else {
                        $subject = 'Datenschutz-Management-Portal:Teilnahme überfällig / participation overdue';
                    }
                    

                    
                    //only active users will be taken in consideration
                    $User = User::findOne([
                        "id" => $user["users_id"],
                        "status" => User::STATUS_ACTIVE,
                    ]);

                    $due_date = date('d.m.Y' , strtotime($user['due_date']));
        
                if($User){
                    

                    $userCompany = CompaniesHasUsers::find()->where([ 'user_id' => $User->id])->one();
                    $company = Company::find()->where([ 'id' => $userCompany->company_id])->one();
                    $companyName = $company->name;
                    
                       $sendMail = MailHelper::sendSchulungAgainMailSpecialReminder([
                                  'email' => $User->getDecryptedEmail(),
                                  'salutation' => $User->salutation,
                                  'firstname' => $User->getDecryptedFirstname(),
                                  'lastname' => $User->getDecryptedLastname(),
                                  'due_date' => $due_date,
                                  'elearningModel' => $elearningModel,
                                  'companyName' => (isset($companyName)) ? $company->name : '',
                                  'subject' => $subject,
                               ]);
                    



                    $result = $result. "<p> User ".$user['users_id']." : email: ". $User->getDecryptedEmail()." - firstname: ". $User->getDecryptedFirstname()." - lastname: ".$User->getDecryptedLastname()." - due_date in ElearnigsHasUsers: ".$user->due_date."- system_assigned: ".$user->system_assigned."- repeat_training: ".$user->repeat_training."- repeat_interval: ".$user->repeat_interval. " - company: ".$companyName;
                    $user_statistics = ElearningStatistics::find()->where([ 'user_id' => $User->id ])->all();
                    foreach ($user_statistics as $user_statistic)
                    {
                        $result = $result. "<p> Statistic User ID: ".$user_statistic->user_id. " result: ".$user_statistic->result." created_at: ".$user_statistic->created_at." updated_at: ".$user_statistic->updated_at." ended_at: ".$user_statistic->ended_at;

                    }

                    if ( $user_statistic->result == 1 && $user->system_assigned == 0  && $user->repeat_training == 0   ) {
                        
                        $result = $result. "<p> User ".$user['users_id']." is active with one time training. E-Mail not sent. </p>";
                    } else {


    
                        $result = $result. "<p> User ".$user['users_id']." is active. E-Mail sent. </p>";
                

                    }
                   
                } else {
                    
                    $result = $result. "<p> User ".$user['users_id']." is inactive. No E-Mail sent. </p>";
                }
               
            }


           
      
       }  //end if
       else
       {
        $result = $result. "<p>today is not 1st of the month during the week or 2nd or 3rd on mondays</p>";

       }
       $result = $result. " test sendCronUserReminderAfterDueDate is called is called with the due_date: ".$due_date." - intro: ".$input_date;
           return $result;
    
    }

}
