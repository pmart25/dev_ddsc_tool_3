<?php
namespace console\controllers;

use common\models\gii\CompaniesHasUsers;
use common\models\gii\Companies;
use Yii;
use yii\console\Controller;
use yii\console\widgets\Table;
use common\models\User;
use common\modules\WflSimpleCryptography\WflSimpleCryptography;
use common\models\ElearningStatistics;
use common\models\gii\ElearningQuestions as giiElearningQuestions;
use common\models\ElearningAnswerGroups;
use common\models\ElearningAnswerFields;
use common\models\ElearningAnswers;
use common\models\ElearningQuestion;


class ToolController extends Controller
{
    public $user_id;
    public $chapter;
    public $user_id_end;

    
    
    public function options($actionID)
    {
        return array_merge (parent::options($actionID), [
            'user_id' , 'chapter', 'user_id_end'
        ]);  
    }
    
    public function optionAliases()
    {
        return ['m' => 'user_id',
                'n' => 'chapter',
                'o' => 'user_id_end',
                ];
    }


    
    public function actionIndex()
    {
        echo "you are inside Elearning controller\n";
        echo "usage: yii elearning -m=[user_id] \n";
        $user_id = $this->user_id;
        // $chapter = $this->chapter;
        // $user_id = intval($user_id);
        // ElearningStatistics::updateUserElearningStatus($user_id, $chapter);
        // echo $this->$user_id . "\n";

        $ElearningStatistics = ElearningStatistics::find()
        ->orderBy(['id'=>SORT_ASC])
       ->all();

       foreach ($ElearningStatistics as $key => $ElearningStatistic) {
           $userId = $ElearningStatistic->id;
           $UserStatistic1 = ElearningStatistics::find()
          ->where(['id'=>$ElearningStatistic->id])
          ->one();

          $UserStatistic1->total_elearning_units = 7;
          $UserStatistic1->save();
       } 


        foreach ($ElearningStatistics as $key => $ElearningStatistic) {
            $string_id = $ElearningStatistic->id;
            $user_id = $ElearningStatistic->user_id;
            $elearning_id = $ElearningStatistic->elearning_id;
            $status_elearning_units = $ElearningStatistic->status_elearning_units;
            $total_elearning_units = $ElearningStatistic->total_elearning_units;
            echo $key.' --> id: '.$string_id." -- user_id :".$user_id." -- elearning_id :".$elearning_id." -- status_elearning_units :".$status_elearning_units." -- total_elearning_units :".$total_elearning_units."\n";
            
        }
    }


    public function actionGetUserStatus()
    {

       echo "inside actionGetUserStatus\n"; 
       echo "give the User Status by id\n"; 
       $user_id = $this->user_id; 
       $user_id = intval($user_id);
       echo "user_id: ".$user_id."\n"; 
       $userStatistics = ElearningStatistics::getUserElearningStatus($user_id);
       
       //$userStatus = $userStatistics->status_elearning_units;
       
      foreach ($userStatistics as $userStatistic) {

        $id = $userStatistic['id'];
        $elearning_id = $userStatistic['elearning_id'];
        $user_id = $userStatistic['user_id'];
        $status = $userStatistic['status'];
        $result = $userStatistic['result'];
        $created_at = $userStatistic['created_at'];
        $updated_at = $userStatistic['updated_at'];
        $ended_at = $userStatistic['ended_at'];
        $status_elearning_units = $userStatistic['status_elearning_units'];
        $total_elearning_units = $userStatistic['total_elearning_units'];
        //echo ' id: '.$id." -- elearning_id :".$elearning_id." -- user_id :".$user_id." -- status :".$status." -- result :".$result." - created_at :".$created_at." -- status_elearning_units :".$status_elearning_units." -- total_elearning_units :".$total_elearning_units."\n";

        $Statistics[] = ['id' => $id, 'elearning_id' => $elearning_id, 'user_id' => $user_id, 'result' => $result,  'created_at' => $created_at ,'updated_at' => $updated_at,
                         'ended_at'=>$ended_at, 'status_elearning_units' =>$status_elearning_units , 'total_elearning_units' =>$total_elearning_units];
         }
  
        
         return $Statistics;

      }

   


    

    public function actionSetUserStatus()
    {

       echo "inside actionSetUserStatus\n"; 
       echo "set the User Status by id\n"; 
       $user_id = $this->user_id; 
       $user_id = intval($user_id);
       echo "user_id: ".$user_id."\n"; 
       $chapter = $this->chapter;
       $chapter = intval($chapter);
       ElearningStatistics::updateUserElearningStatus($user_id, $chapter);
       echo "save status ".$chapter." for user ".$this->$user_id . "\n";
       echo "user status is: ". $userStatistics['status_elearning_units'];


    }


    public function actionSetStatusQuestions() 
    {
        echo "you are inside SetStatusQuestions\n";
        echo "SetStatusQuestions fulfilled the columns in elearning_user_statistics.\n";
       // echo "usage: yii elearning -m=[user_id_start]  -o=[user_id_end] \n";
       // - old approach --

           $UsersStatistic = ElearningStatistics::find()->all();
           foreach($UsersStatistic as $key =>$UserStatistic){

           
            $user_id =  $UserStatistic['user_id'];
         
           $user_id = intval($user_id);
           $elearningId = 1;
           $userId = $user_id;
           $questions = self::findMainQuestionsByQuestionnaireIdWithUserId($elearningId, $elearningId, $userId);
           $questionsSub = self::findSubQuestionsByQuestionnaireIdWithUserId($elearningId, $elearningId, $userId);
           $userStatistics = ElearningStatistics::getUserElearningStatus($user_id);
           $result = $userStatistics['result'];
           $totalQuestion = "7";
           $completeQuestion = 0;
           $completeQuestionPercent = 0;
           $remainingQuestionPercent = 1;

           if ( $remainingQuestionPercent === 1) {
           foreach ($questions as $question)
           {
               
               $isAnswered = true;
               if (isset($questionsSub) && count((array)$questionsSub)){
                   foreach ($questionsSub as $questionSub) {
                       if (isset($questionSub->main_question) &&
                           $questionSub->main_question == $questions[0]->id){
                               
                               if (!$questionSub->isUserIdAnswered($elearning->id, $userId))
                                   $isAnswered = false;
                       }
                   }
               }
               
               if ($question->isUserIdAnswered($elearningId, $userId) && $isAnswered)
                   $completeQuestion++;
           }
           }

           if ($result === 1) {
            $completeQuestion = 7;

           }


           $answer_status = $completeQuestion." von ".$totalQuestion;
           
           //now save the connection user to company
           $userStatistic1 = ElearningStatistics::find()->where(['user_id' => $userId])->one();
           $userStatistic1->status_elearning_units = $completeQuestion;
           $userStatistic1->total_elearning_units = $totalQuestion;
           $userStatistic1->save();
        //    foreach ($userStatistic1 as $subkey => $SubUserStatistic1){
        //       $SubUserStatistic1->status_elearning_units = $completeQuestion;
        //       $SubUserStatistic1->total_elearning_units = $totalQuestion;
        //       $SubUserStatistic1->save();
        //       echo "subId: ". $subkey ." userId:  ".$userId." - questions Status:  ".$answer_status." . \n";
        //     }
           echo "Id: ". $key ." userId:  ".$userId." - questions Status:  ".$answer_status." . \n";
        }



    }


    public function actionGetStatusUserQuestions()
     {
        echo "you are inside GetStatusUserQuestions\n";
       // echo "usage: yii elearning -m=[user_id_start]  -o=[user_id_end] \n";
       // - old approach --
            $user_id = $this->user_id; 
            $user_id = intval($user_id);
            echo "user_id: ".$user_id."\n"; 

           $UsersStatistic = ElearningStatistics::find()->where(["user_id" => $user_id] )->all();
           var_dump($UsersStatistic);
           

           
           //$user_id =  $UsersStatistic[1]['user_id'];
           //$user_id = $this->user_id; 
           $user_id = intval($user_id);
           $elearningId = 1;
           $userId = $user_id;
           $questions = self::findMainQuestionsByQuestionnaireIdWithUserId($elearningId, $elearningId, $userId);
           $questionsSub = self::findSubQuestionsByQuestionnaireIdWithUserId($elearningId, $elearningId, $userId);
           $userStatistics = ElearningStatistics::getUserElearningStatus($user_id);
           $result = $userStatistics['result'];
           $totalQuestion = "7";
           $completeQuestion = 0;
           $completeQuestionPercent = 0;
           $remainingQuestionPercent = 1;

           if ( $remainingQuestionPercent === 1) {
           foreach ($questions as $question)
           {
               
               $isAnswered = true;
               if (isset($questionsSub) && count((array)$questionsSub)){
                   foreach ($questionsSub as $questionSub) {
                       if (isset($questionSub->main_question) &&
                           $questionSub->main_question == $questions[0]->id){
                               
                               if (!$questionSub->isUserIdAnswered($elearning->id, $userId))
                                   $isAnswered = false;
                       }
                   }
               }
               
               if ($question->isUserIdAnswered($elearningId, $userId) && $isAnswered)
                   $completeQuestion++;
           }
           }

           if ($result === 1) {
            $completeQuestion = 7;

           }


           $answer_status = $completeQuestion." von ".$totalQuestion;
           
   
           echo "Id: XX " ." userId:  ".$user_id." - questions Status:  ".$answer_status." . \n";
        



    }




    public function actionGetUserData() {
        echo "you are inside GetStatusUserQuestions\n";
        echo "usage: yii elearning -m=[user_id_start]  -o=[user_id_end] \n";
       // - old approach --
            $user_id = $this->user_id; 
            $user_id = intval($user_id);
            echo "user_id: ".$user_id."\n"; 

           $UsersStatistic = user::find()->where(["id" => $user_id] )->one();
          
           
           $UserCompanyId = CompaniesHasUsers::find()->where(["user_id" => $user_id] )->one();
       
           $user_company_id = $UserCompanyId->company_id;
           $Company  = Companies::find()->where(["id" => $user_company_id] )->one();
           $user_company_name = $Company->name;
           $user_id =  $UsersStatistic[1]['user_id'];
           $user_id = $this->user_id; 
           $user_id = intval($user_id);
           
           $user_name = $UsersStatistic->getDecryptedFirstname();
           $user_surname = $UsersStatistic->getDecryptedLastname();
           $email = $UsersStatistic->getDecryptedEmail();
           //$password = $UsersStatistic->Password();
           $elearningId = 1;
           $userId = $user_id;
           $questions = self::findMainQuestionsByQuestionnaireIdWithUserId($elearningId, $elearningId, $userId);
           $questionsSub = self::findSubQuestionsByQuestionnaireIdWithUserId($elearningId, $elearningId, $userId);
           $userStatistics = ElearningStatistics::getUserElearningStatus($user_id);
           //$result = $userStatistics['result'];
           $result = 1;
           $totalQuestion = "7";
           $completeQuestion = 0;
           $completeQuestionPercent = 0;
           $remainingQuestionPercent = 1;

           if ( $remainingQuestionPercent === 1) {
           foreach ($questions as $question)
           {
               
               $isAnswered = true;
               if (isset($questionsSub) && count((array)$questionsSub)){
                   foreach ($questionsSub as $questionSub) {
                       if (isset($questionSub->main_question) &&
                           $questionSub->main_question == $questions[0]->id){
                               
                               if (!$questionSub->isUserIdAnswered($elearning->id, $userId))
                                   $isAnswered = false;
                       }
                   }
               }
               
               if ($question->isUserIdAnswered($elearningId, $userId) && $isAnswered)
                   $completeQuestion++;
           }
           }

           if ($result === 1) {
            $completeQuestion = 7;

           }


           $answer_status = $completeQuestion." von ".$totalQuestion;
           
   
          echo "Id: XX " ." userId:  ".$user_id." - user_name: ".$user_name." - user_surname:  - ".$user_surname." -company_id: ".$user_company_id." -company_name: ".$user_company_name." - questions Status:  ".$answer_status." . \n";
          echo "email:  ".$email." - password: IT shall get Pass";
        



    }


    public function actionGetCompanyUsers()
    {
        echo "you are inside GetStatusCompanyUsers\n";
        echo "usage: yii elearning -m=[user_id_start]  -o=[user_id_end] \n";
       // - old approach --
            $company_id = $this->user_id; 
            $company_id = intval($company_id);
            echo "company_id: ".$company_id."\n"; 

           $CompanyStatistic = Companies::find()->where(["id" => $company_id] )->one();
           var_dump($CompanyStatistic);
           $company_name = $CompanyStatistic->name;

           $CompanyUsers = CompaniesHasUsers::find()->where(["company_id" => $company_id] )->all();
           

           
   
          echo "CompanyId:  ".$company_id." - Company_name: ".$company_name;
          
          

          foreach ($CompanyUsers as $CompanyUser) {
            $id = $CompanyUser->user_id;
            $User = user::find()->where(["id" => $id] )->one();
            $user = $User->getDecryptedFirstname()." " .$User->getDecryptedLastname();
            echo "\n user_id: ".$id." - user: ".$user;

        } 

          foreach ($CompanyUsers as $CompanyUser) {
              $id = $CompanyUser->user_id;
              echo "\n user_id: ".$id." -----------------------------------------------------";
              self::getUserData($id);

          } 



    }





    public static function getUserData(int $user_id) 
    {
         

           $UsersStatistic = user::find()->where(["id" => $user_id] )->one();

           
           $UserCompanyId = CompaniesHasUsers::find()->where(["user_id" => $user_id] )->one();
           $user_company_id = $UserCompanyId->company_id;
           $Company  = Companies::find()->where(["id" => $user_company_id] )->one();
           $user_company_name = $Company->name;
           //$user_id =  $UsersStatistic[1]['user_id'];
           //$user_id = $this->user_id; 
           $user_id = intval($user_id);
           
           $user_name = $UsersStatistic->getDecryptedFirstname();
           $user_surname = $UsersStatistic->getDecryptedLastname();
           $elearningId = 1;
           $userId = $user_id;
           $questions = self::findMainQuestionsByQuestionnaireIdWithUserId($elearningId, $elearningId, $userId);
           $questionsSub = self::findSubQuestionsByQuestionnaireIdWithUserId($elearningId, $elearningId, $userId);
           $userStatistics = ElearningStatistics::getUserElearningStatus($user_id);
           var_dump($userStatistics);

          foreach ($userStatistics as $userStatistic) {
           $result = $userStatistic['result'];
           $totalQuestion = "7";
           $completeQuestion = 0;
           $completeQuestionPercent = 0;
           $remainingQuestionPercent = 1;

           if ( $remainingQuestionPercent === 1) {
           foreach ($questions as $question)
           {
               
               $isAnswered = true;
               if (isset($questionsSub) && count((array)$questionsSub)){
                   foreach ($questionsSub as $questionSub) {
                       if (isset($questionSub->main_question) &&
                           $questionSub->main_question == $questions[0]->id){
                               
                               if (!$questionSub->isUserIdAnswered($elearning->id, $userId))
                                   $isAnswered = false;
                       }
                   }
               }
               
               if ($question->isUserIdAnswered($elearningId, $userId) && $isAnswered)
                   $completeQuestion++;
           }
           }

           if ($result === 1) {
            $completeQuestion = 7;

           }


           $answer_status = $completeQuestion." von ".$totalQuestion;
           
   
          echo "\n UserId:  ".$user_id." - user_name: ".$user_name." - user_surname:  - ".$user_surname." -company_id: ".$user_company_id." -company_name: ".$user_company_name." - questions Status:  ".$answer_status." . \n";
        
        } //end foreach









    }  

   
    public  function actionGetDumpUser() 
    {
         
           
           $user_id = $this->user_id; 
           echo "type: yii tool/get-dump-user -m=777 - user_id: ".$user_id;
           $User = user::find()->where(["id" => $user_id] )->one();
           $user_name = $User->getDecryptedFirstname();
           $user_surname = $User->getDecryptedLastname();
           $email = $User->getDecryptedEmail();
           
           $userId = $user_id;

           echo " userId:  ".$user_id." - user_name: ".$user_name." - user_surname:  - ".$user_surname ;
           echo " email:  ".$email." - password: IT shall get Pass";
           


    }  

    public static function findMainQuestionsByQuestionnaireIdWithUserId(int $elearningId, int $answersElearningId, int $userId)
    {
        $user = $userId;
        $userId = intval($userId);
        return ElearningQuestion::find()
        ->alias('qe')
        ->select([
            'qe.*'
        ])
        ->joinWith(
            [
                // Answer Groups
                'elearningAnswerGroups ag' => function (\yii\db\ActiveQuery $query) {
                $query->onCondition([ 'ag.archived' => false ]);
                },
                
                // Answer Fields
                'elearningAnswerGroups.elearningAnswerFields af' => function (\yii\db\ActiveQuery $query) {
                $query->onCondition([ 'af.archived' => false ]);
                
                },
                'elearningAnswerGroups.elearningAnswerFields.elearningAnswers a' =>
                function (\yii\db\ActiveQuery $query) use ($elearningId, $answersElearningId, $userId) {
                    // Answers only for specific elearning
                    //$user = Yii::$app->user->identity->getId();
                    //$user = $userId;
                    $query->onCondition([
                        'AND',
                        [ '=', 'a.elearning_id', $elearningId],
                        [ '=', 'a.user_id', $userId ]
                    ]);
                    
                    $query->onCondition([ 'a.archived' => false ]);
                }
                ],
                true,
                'LEFT JOIN'
                    )
                    ->where([
                        'qe.elearning_id' => $elearningId,
                        'qe.archived' => false,
                        'qe.main_question' => false
                    ])
                    //->orderBy(new Expression('IF(qe.sort > 0, qe.sort, 999999999) ASC, id ASC'))
                    ->groupBy([
                        'qe.id'
                    ])
                    ->all();
    }


    public static function findSubQuestionsByQuestionnaireIdWithUserId(int $elearningId, int $answersElearningId, int $userId)
    {
        $user = $userId;
        $userId = intval($userId);
        

        return ElearningQuestion::find()
        ->alias('qe')
        ->select([
            'qe.*'
        ])
        ->joinWith(
            [
                // Answer Groups
                'elearningAnswerGroups ag' => function (\yii\db\ActiveQuery $query) {
                $query->onCondition([ 'ag.archived' => false ]);
                },
                
                // Answer Fields
                'elearningAnswerGroups.elearningAnswerFields af' => function (\yii\db\ActiveQuery $query) {
                $query->onCondition([ 'af.archived' => false ]);
                
                },
                'elearningAnswerGroups.elearningAnswerFields.elearningAnswers a' =>
                function (\yii\db\ActiveQuery $query) use ($elearningId, $answersElearningId, $userId) {
                    // Answers only for specific elearning
                    //$user = Yii::$app->user->identity->getId();
                    
                    $query->onCondition([
                        'AND',
                        [ '=', 'a.elearning_id', $elearningId],
                        [ '=', 'a.user_id', $userId ]
                    ]);
                    
                    $query->onCondition([ 'a.archived' => false ]);
                }
                ],
                true,
                'LEFT JOIN'
                    )
                    ->where([
                        'AND',
                        [ '=', 'qe.archived', false ],
                        [ '=', 'qe.elearning_id', $elearningId ],
                        [ '!=', 'qe.main_question', 0 ]
                    ])
                    //->orderBy(new Expression('IF(qe.sort > 0, qe.sort, 999999999) ASC, id ASC'))
                    ->groupBy([
                        'qe.id'
                    ])
                    ->all();
    }
}

?>