<?php

namespace console\controllers;


use yii\console\Controller;
use common\components\MailHelper;
use common\models\User;
use common\models\Elearning;
use common\models\ElearningStatistics;
use frontend\models\PasswordResetRequestForm;
use Yii;

/**
 * Test controller
 */
class CronController extends Controller {

    public function actionIndex() {
        echo "cron service runnning";
    }

    public function actionMail() {
        $to = "test@test.com";
        $mailData = ["email" => $to ,
        "salutation"=>"Hello ", 
        "firstname"=>"test", 
        "lastname"=>"test"
        ];  
        
        Yii::$app
                ->mailer
                ->compose(
                    [
                        'text' => 'invitation-text',
                        'html' => 'invitation-html',
                    ],
                    [
                        'mailData' => $mailData,
                    ]
                )
                ->setFrom('from@domain.com')
                ->setTo(ArrayHelper::getValue($mailData, 'email'))
                ->setSubject('test')
                ->send();
        echo "Sending mail to " . $to;
    }

    public function actionSendMail() {

        //$mailData [email, salutation, firstname, lastname]

        $mailData = ["email" => "p_mart25@outlook.com",
                     "salutation"=>"Hello ", 
                     "firstname"=>"test", 
                     "lastname"=>"test"
        ];
        $to = "ExampleUser";
        echo "Sending mail to " . $to;
        //return MailHelper::sendSchulungAgainMail($mailData);
        self::actionTest();
    }



    public static function actionTest() : bool
    
    //sendSchulungRepeatMail()

    {

      
    \Yii::$app->mailer->setTransport( [
        'class' => 'Swift_SmtpTransport',
        'host' => 'smtp.ethereal.email',
        'username' => 'alisa.marks@ethereal.email',
        'password' => 'hn7fvWkYGbc5CdbqtG',
        'port' => '587',
        'encryption' => 'tls'
      ]); 

        // get all the users assignments
       $Usersassignments =  self::getUsersAssignedList();

      
       if(count($Usersassignments) > 0) 
       {
           foreach ($Usersassignments as $assignment)
           {
               // Check if this user is exit
               //if ($User = User::findIdentity($assignment['users_id']) && $elearningModel = Elearning::findById($assignment['elearnings_id']))
             
               if(1)
               {
				   $statistics = ElearningStatistics::findLastStatisticsByElearningIdAndUserID(1,  $assignment['id']);

                   if ($statistics && $statistics['result'] == 1)
                   {
					   $sendMail = MailHelper::sendSchulungAgainMail([
						   'email' => $User->getDecryptedEmail(),
						   'salutation' => $User->salutation,
						   'firstname' => $User->getDecryptedFirstname(),
						   'lastname' => $User->getDecryptedLastname(),
						   'assignmentModel' => $assignment,
						   'elearningModel' => $elearningModel
					   ]);

                       
					}
               }
           } 
           
       }
       // Check if mail sent successfully
       echo "E-Mail send succesfully!";
       echo "\n";
       return true;
    }


    public static function getUsersAssignedList() : array
    {
        $time = new \DateTime('now');
        $today = $time->format('Y-m-d');
        $endDate =  date('Y-m-d', strtotime('+1 month', strtotime($today)));
        
        // return ElearningsHasUsers::find()
        // ->andWhere(['=', 'repeat_training', 1])
        // ->andWhere(['=', 'due_date', $endDate])
        // ->asArray()
        // ->all();

        return User::find()->where([ "id" => "777"])->asArray()->all();
    }


    public function actionTest2() {

        $model = new PasswordResetRequestForm();
        $model->sendEmail();


    }



}