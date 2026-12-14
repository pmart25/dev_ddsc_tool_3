<?php
namespace console\controllers;



use common\models\gii\CompaniesHasUsers;
use common\models\gii\Companies;
use Yii;
use yii\web\Session;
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
use frontend\models\Message;
use frontend\models\SourceMessage;
use common\models\Question;
use common\models\gii\QuestionsHasUserFiles;
use common\models\Questionnaire;
use common\models\AnswerGroup;
use common\models\AnswerField;
use common\models\Answer;
use common\models\gii\ElearningsHasUsers;
use yii\db\conditions\ExistsCondition;
use yii\db\Expression;
use common\models\gii\QuestionnairesHasQuestions as giiQHQ;
use common\models\QuestionVisibilityRule;
use common\models\Company;
use yii\helpers\ArrayHelper;
use common\models\gii\QuestionnairesHasUsers;
use common\models\gii\QuestionnairesHasIndustries;
use common\models\AnswerFieldHasQuestionnaire;
use common\models\gii\QuestionnairesHasStatus;

use common\models\gii\ActivityProtocols as giiActivityProtocols;
use common\models\gii\ActivityProtocolFields;
use common\models\gii\ActivityProtocols;
use common\models\ActivityProtocol;
use common\models\TempActivityProtocol;



class ScriptController extends Controller
{
    public $min_user_id;
    public $max_user_id;
    public $user_id_end;

    const debug = 0;
    
    public function options($actionID)
    {
        return array_merge (parent::options($actionID), [
            'min_user_id' , 'max_user_id', 'user_id_end'
        ]);  
    }
    
    public function optionAliases()
    {
        return ['m' => 'min_user_id',
                'n' => 'max_user_id',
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


     /**
     * Get the ELearning-Statistic user status. A user id shall be given (-m={user_id})
     *
     * @throws \Exception
     */

    public function actionGetUserStatus()
    {

       echo "inside actionGetUserStatus\n"; 
       echo "give the User Status by id\n"; 
       $user_id = $this->user_id; 
       $user_id = intval($user_id);
       echo "user_id: ".$user_id."\n"; 
       $userStatistics = ElearningStatistics::getUserElearningStatus($user_id);

       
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


      
     /**
     * Get the ELearning-Statistic user status. A user id shall be given (-m={user_id})
     *
     * @throws \Exception
     */

    public function actionUpdateAnswersWithCompanyId()
    {

       echo "inside UpdateAnswersWithCompanyId\n"; 
       echo "give the User Status by id\n   -m=[id_user_start]   -n=[id_user_end]"; 
       $minId = $this->min_user_id; 
       $minId = intval($minId);
       $maxId = $this->max_user_id; 
       $maxId = intval($maxId);
       gc_enable();
       //echo "user_id: ".$user_id."\n"; 
       $Users = User::find()->andWhere([ ">=", "id" ,$minId ])->andWhere([ "<=", "id" ,$maxId ])->all();

      //disable
      //ALTER TABLE answers MODIFY COLUMN updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP;
       
      $connection = Yii::$app->getDb();
      $command = $connection->createCommand("ALTER TABLE answers MODIFY COLUMN updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP");
      $result = $command->queryOne();


      foreach ($Users as $User) 
         {


          
            echo "user_id: ".$User->id."\n"; 
         
       
          if($UserCompanyId = CompaniesHasUsers::find()->where(["user_id" => $User->id] )->one())
          {

            echo "inside update for answers in this user.\n"; 
            $user_company_id = $UserCompanyId->company_id;
            $Company  = Companies::find()->where(["id" => $user_company_id] )->one();
            $user_company_name = $Company->name;
            

            echo "user_id: ".$User->id."  - company Id: ".$user_company_id ." - companyName: ".$user_company_name." \n";

            $AnswersForThisUser = Answer::find()->where([ 'user_id' => $User->id ])->all();
    



            foreach ($AnswersForThisUser as $AnswerForThisUser) 
            {
    
                $AnswerForThisUser->company_id = $user_company_id;
                $AnswerForThisUser->save();
                echo "answer_id: ".$AnswerForThisUser->id." from user_id: ".$User->id." is updated to the company_id: ".$user_company_id.". \n";
                echo "memory used: ".memory_get_usage() . "\n"; 
                unset($AnswerForThisUser);

            }  
            unset($AnswersForThisUser);
            unset($User);
         }
    


         }
  
         //restore
         //ALTER TABLE answers MODIFY COLUMN updated_at datetime CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

         $connection = Yii::$app->getDb();
         $command = $connection->createCommand("ALTER TABLE answers MODIFY COLUMN updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
         $result = $command->queryOne();

         return 1;

      }


     /**
     * recalculate the values of activity_protocol_field table and save in the new table temp_activity_protocol
     *
     * @throws \Exception
     */

    public function actionReconvertActivityProtocol()
    {

       echo "inside ReconvertActivityProtocol \n"; 
       echo "Recalculate the values of activity_protocol_field table and save in the new table temp_activity_protocol\n"; 
       echo "usage: yii script/reconvert-activity-protocol -m=[min_value_of_protocol] -n=[max_value_of_protocol] \n";

       //are always multiplus of 8
       $min_value_of_protocol_id = $this->min_user_id;
       $max_value_of_protocol_id = $this->max_user_id;

       //$query = ActivityProtocolFields::find()->andWhere(['>', 'id' , $min_value_of_protocol_id] )->andWhere(['<', 'id',  $max_value_of_protocol_id ])->asArray();
       //echo "get query: ". $query->createCommand()->getRawSql();
       $user_id = '';

       $activityProtocols = ActivityProtocolFields::find()->andWhere(['>', 'id' , $min_value_of_protocol_id] )->andWhere(['<', 'id',  $max_value_of_protocol_id ])->asArray()->all();
       $activityProtocolFields = ActivityProtocolFields::find()->andWhere(['>', 'id' , $min_value_of_protocol_id] )->andWhere(['<', 'id',  $max_value_of_protocol_id ])->asArray()->all();

       //$activityProtocolFields = ActivityProtocolFields::find()->limit(1000)->asArray()->all();
      
       //var_dump($activityProtocolFields); 

       echo "activityProtocols has a count of ".count($activityProtocolFields)." of objects as array.\n";

      foreach ($activityProtocolFields as $key => $activityProtocolField) {
       $array_ids =  array_column($activityProtocolFields, "activity_protocol_id", $key);
       $array_ids  = array_unique($array_ids);
       

       //$array_ids = array_combine( $key,   array_values($array_ids)); 
     
       

      } 
      //echo "\n range number : ".range(0, count ($array_ids));

      $New_start_index = 0; 
  
      $array_ids = array_combine(range($New_start_index,  
                     count($array_ids) + ($New_start_index-1)), 
                     array_values($array_ids)); 
      
      echo "\nArray after re-indexing\n"; 
      
      // Using foreach loop to print array elements 
      foreach( $array_ids as $key => $value) {  
         echo "Index: ".$key." Value: ".$value."\n";  
      }
      print_r($array_ids);


      $results = $activityProtocolFields;

      foreach ($array_ids as $array_id )
      {

         $results = ActivityProtocolFields::find()->where(['activity_protocol_id' => $array_id])->limit(1000)->asArray()->all();
         $resultsProtocols = ActivityProtocols::find()->where(['id' => $array_id])->one();
         $user_id = $resultsProtocols->user_id;



         echo "load user_id form protocols: ".$user_id . "\n";

         var_dump($user_id);

         //print_r($results);
         // Define las variables para las columnas del array
         $id = null;
         $questionnaire_id = null;
         $questionnaire_title = null;
         $question_id = null;
         $question_title = null;
         $answer_id = null;
         $answer_value = null;
         $user_first_name = null;
         $user_last_name = null;
         $cryptographic_key_answer_value = null;
         $cryptographic_key_user_first_name = null;
         $cryptographic_key_user_last_name = null;
         $created_at = null;

            // Itera sobre los resultados y crea el array
      foreach ($results as $key => $result) {
         // Define las variables para cada columna

         //echo " it: ".$key."\n";
         //var_dump($result);

         //$id = $result['id'];
         $id = $result['activity_protocol_id'];
         $field_name = $result['field_name'];

         if ($result['cryptographic_key'] == NULL) {
             $cryptographic_key = '0';
         } else {
             $cryptographic_key = $result['cryptographic_key'];
         }

         $created_at = $result['created_at'];


         // Asigna los valores a las variables según el nombre del campo
         switch ($field_name) {
            case 'questionnaireId':
                  $questionnaire_id = $result['field_value'];
                  break;
            case 'questionnaireTitle':
                  $questionnaire_title = $result['field_value'];
                  break;
            case 'questionId':
                  $question_id = $result['field_value'];
                  break;
            case 'questionTitle':
                  $question_title = $result['field_value'];
                  break;
            case 'answerId':
                  $answer_id = $result['field_value'];
                  break;
            case 'answerValue':
                  $answer_value = $result['field_value'];
                  $cryptographic_key_answer_value = $result['cryptographic_key'];
                  break;
            case 'userFirstname':
                  $user_first_name = $result['field_value'];
                  $cryptographic_key_user_first_name = $result['cryptographic_key'];
                  break;
            case 'userLastname':
                  $user_last_name = $result['field_value'];
                  $cryptographic_key_user_last_name = $result['cryptographic_key'];
                  break;
            case 'cryptographic_key':
                  $cryptographic_key = $result['field_value'];
                  break;
            case 'created_at':
                  $created_at =  $result['created_at'];
                  break;
            
            default:
                  // Si el nombre del campo no es válido, omite la iteración
                  echo " iteration :" .$key." - field_value not found ";
                  break;
         }


      } //.end foreach 2nd

       echo "array_id - id: ".$id.
            " user_id: ".$user_id.     
            " questionnaire_id: ".$questionnaire_id.
            " questionnaire_title: ".$questionnaire_title.
            " question_id: ".$question_id.
            " question_title: ".$question_title.
            " answer_id: ".$answer_id.
            " user_first_name: ".$user_first_name.
            " user_last_name: ".$user_last_name.
            " cryptographic_key_answer_value: ".$cryptographic_key_answer_value.
            " cryptographic_key_user_first_name: ".$cryptographic_key_user_first_name.
            " cryptographic_key_user_last_name: ".$cryptographic_key_user_last_name.
            " created_at: ".$created_at.
            "\n";

            // Imprime el array para verificar los datos
         // Añade el registro al array

         

          $array_activity_protocol_field[] = [
            'id' => $id,
            'user_id' => $user_id,     
            'questionnaire_id' => $questionnaire_id,
            'questionnaire_title' => $questionnaire_title,
            'question_id' => $question_id,
            'question_title' => $question_title,
            'answer_id' => $answer_id,
            'answer_value' => $answer_value,
            'user_first_name' => $user_first_name,
            'user_last_name' => $user_last_name,
            "cryptographic_key_answer_value" => $cryptographic_key_answer_value,
            "cryptographic_key_user_first_name" => $cryptographic_key_user_first_name,
            "cryptographic_key_user_last_name" => $cryptographic_key_user_last_name,
            'created_at' => $created_at,
         ];
        
    
          //save in the table

          $tempActivityProtocol = new TempActivityProtocol();
          $tempActivityProtocol->id = $id;
          $tempActivityProtocol->user_id = $user_id;
          $tempActivityProtocol->questionnaire_id = $questionnaire_id;
          $tempActivityProtocol->questionnaire_title = $questionnaire_title;
          $tempActivityProtocol->question_id = $question_id;
          $tempActivityProtocol->question_title = $question_title;
          $tempActivityProtocol->answer_id = $answer_id;
          $tempActivityProtocol->answer_value = $answer_value;
          $tempActivityProtocol->user_first_name = $user_first_name;
          $tempActivityProtocol->user_last_name = $user_last_name;
          $tempActivityProtocol->cryptographic_key_answer_value = $cryptographic_key_answer_value;
          $tempActivityProtocol->cryptographic_key_user_first_name = $cryptographic_key_user_first_name;
          $tempActivityProtocol->cryptographic_key_user_last_name = $cryptographic_key_user_last_name;
          $tempActivityProtocol->created_at = $created_at;
          $tempActivityProtocol->save();



         } //.end foreach 1st
         print_r($array_activity_protocol_field);


       } 



    } // end function   

       

  
  


?>