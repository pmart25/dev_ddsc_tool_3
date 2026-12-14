<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;
use common\models\Elearning;
use common\models\gii\ElearningsHasUsers;
use common\models\gii\CompaniesHasUsers;
use common\models\gii\Departments;
use common\models\gii\Users;
use common\models\User;
use yii\data\Sort;
use common\models\gii\ElearningUsersStatistics as giiElearningUsersStatistics;


/**
 * Statistics model
 */
class ElearningStatistics extends giiElearningUsersStatistics
{
    
    const STATISTIC_START = 1;
    const STATISTIC_UPDATE = 2;
    const STATISTIC_FINISHED = 3;
    
    const STATISTIC_RESULT_NOTSET = 0;
    const STATISTIC_RESULT_PASS = 1;
    const STATISTIC_RESULT_FAIL = 2;
    
    





    /**
     * @param int $elearningId
     * @param int $companyId
     *
     * @return array
     * @throws \yii\base\InvalidConfigException
     */
    public static function findElearningStatisticsByCompany(int $elearningId, int $companyId) : array
    {
        // Get elearning
        if (!$elearningModel = Elearning::findById($elearningId)) {
            Yii::warning(Yii::t('app', 'Der E-learning wurde nicht gefunden.'));
            return false;
        }
        
        
        // Load Statistics entries
        $assignmentUsers = Elearning::findElearningAllAssignmentByCompanyId($elearningId, $companyId);
        
        // Check if there are any entries
        if (!is_array($assignmentUsers) || empty($assignmentUsers)) {
            return [];
        }
        
        foreach ($assignmentUsers as $assignmentUser)
        {
            $users = User::findIdentity($assignmentUser['users_id']);
			
            $userName = '';
            if ($users) {
                $userName = $users->getDecryptedFirstname()
                                . ' '. $users->getDecryptedLastname();
            }
						
            
            $dueDate = '-';
            $result = '-';
            if ($assignmentUser['due_date'] != '')
            $dueDate = Yii::$app->formatter->asDate($assignmentUser['due_date']);
            
            $userLastStatistics = self::findElearningStatisticsByElearningIdAndUserID($elearningId, $assignmentUser['users_id']);
            if (count((array)$userLastStatistics))
            {
                
                $participate = Yii::$app->formatter->asDate($userLastStatistics['updated_at']);
                if($userLastStatistics['result'] == 1)
                    $result = '<span class="status-statik-pass fas fa-check-circle"></span>';
                elseif($userLastStatistics['result'] == 2)
                    $result = '<span class="status-statik-fail fas fa-times-circle"></span>';
                else
                    $result = '-';
                
                $Statistics[] = ['name' => $userName, 'due_date' => $dueDate,
                    'result' =>$result, 'participate' =>$participate];
                
            }else{
                $Statistics[] = ['name' => $userName, 'due_date' => $dueDate,
                    'result' =>$result, 'participate' => '-'];
            }
            
            
        }
        return $Statistics;
    }
    
    /** Get all the statistics by Elearning Id
     * 
     * @param int $elearningId     *
     * @return array
     * @throws \yii\base\InvalidConfigException
     */
    public static function findStatisticsByElearningId(int $elearningId) : array
    {
        // Get elearning
        if (!$elearningModel = Elearning::findById($elearningId)) {
            Yii::warning(Yii::t('app', 'Der E-learning wurde nicht gefunden.'));
            return [];
        }
        
        // Get current users company
        if (!$companyId = Yii::$app->session->get('companyId')) {
            Yii::warning(Yii::t('app', 'Wir konnten Ihr Unternehmen nicht finden.'));
            return [];
        }
        
        // Find assign-able users
        if (!$assignmentUsers = User::findUsersByCompanyId($companyId)) {
            Yii::warning(Yii::t('app', 'Wir konnten keine zuweisbaren Mitarbeiter finden.'));
            return [];
        }

        
        foreach ($assignmentUsers as $assignmentUser)
        {
            $users = User::findIdentity($assignmentUser->id);
            $userName = $users->getDecryptedFirstname()
            . ' '. $users->getDecryptedLastname();
            
            $dueDate = '-';
            $result = '-';
            
            $assignedUsers = ElearningsHasUsers::find()
            ->where([ 'elearnings_id' => $elearningId, 'users_id' =>  $assignmentUser->id])
            ->one();
            
            
            if ($assignedUsers && $assignedUsers->due_date != '') 
            {
                $dueDate = Yii::$app->formatter->asDate($assignedUsers->due_date );
            }
                            
                
                $userLastStatistics = self::findElearningStatisticsByElearningIdAndUserID($elearningId, $assignmentUser->id);
                if (count((array)$userLastStatistics))
                {
                    
                    $participate = Yii::$app->formatter->asDate($userLastStatistics['updated_at']);
                    if($userLastStatistics['result'] == 1)
                        $result = '<span class="status-statik-pass fas fa-check-circle"></span>';
                        elseif($userLastStatistics['result'] == 2)
                        $result = '<span class="status-statik-fail fas fa-times-circle"></span>';
                        else
                            $result = '-';
                            
                            $Statistics[] = ['name' => $userName, 'due_date' => $dueDate,
                                'result' =>$result, 'participate' =>$participate];
                            
                }
                
                
        }
        $Statistics = (isset($Statistics))? $Statistics : [];
        return $Statistics;
    }



    /** Get all the statistics by Elearning Id
     * 
     * @param int $elearningId     *
     * @return array
     * @throws \yii\base\InvalidConfigException
     */
    public static function findStatisticsByElearningIdAndUserIDExtended(int $elearningId, int $userId) : array
    {
        // Get elearning
        if (!$elearningModel = Elearning::findById($elearningId)) {
            Yii::warning(Yii::t('app', 'Der E-learning wurde nicht gefunden.'));
            return [];
        }
        
        // Get current users company
        if (!$companyId = Yii::$app->session->get('companyId')) {
            Yii::warning(Yii::t('app', 'Wir konnten Ihr Unternehmen nicht finden.'));
            return [];
        }
        
        // Find assign-able users user id.
        if (!$assignmentUsers = User::findIdentity($userId)) {
            Yii::warning(Yii::t('app', 'Wir konnten keine zuweisbaren Mitarbeiter finden.'));
            return [];
        }




        // Get department from userId
        $userDepartment = 'field_department';




        

       //start foreach
            $userId = $userId;
            $users = User::findIdentity($userId);
            $userFirstname = $users->getDecryptedFirstname();
            $userLastname = $users->getDecryptedLastname();
            
            $dueDate = '-';
            $result = '-';
            
            $assignedUsers = ElearningsHasUsers::find()
            ->where([ 'elearnings_id' => $elearningId, 'users_id' =>  $userId])
            ->one();

                

            //get $department
            $departmentId = User::find()
            ->select(['department_id'])
            ->where(['id'=> $userId])
            ->one();
            
            //check if it is null

            if (is_null($departmentId)) {
            
                $userDepartment = Yii::t('elearning_statistic', 'unbekannt');
           
            } else {
            
               $departmentId = $departmentId['department_id'];
               $department = Departments::find()
               ->select(['name'])
               ->where(['id'=>  $departmentId])
               ->one();
   
               if (is_null($department)) {
                $userDepartment = Yii::t('elearning_statistic', 'unbekannt');
                } else {
                 $userDepartment = $department['name'];
                }
 
            }
            
    
            //get answeredStatus

           


           //get total questions by Id
            $totalQuestion = ElearningQuestion::getElearningTotalQuestions($elearningId);
            $completeQuestion = 0;
 
             //$userId = $assignmentUser->id;
             $userStatistics = self::getUserElearningStatus($elearningId, $userId);  // get a Array with all elearning_statistics
              
             // implementation of logic
             

            

             foreach($userStatistics as $key => $userStatistic) {  
              
               
                if ($userStatistic === NULL) {
                 $completeQuestion = 0;

              } else {
                  
                  $completeQuestion = $userStatistic['status_elearning_units'];
                  if ( $completeQuestion === "") {
                    $completeQuestion = 0;

                  }

                

                  if ($key === 0 && $dueDate) {  //it is the first entry (the newest one) and has due_date present, then get due_date

                         if ( isset($assignedUsers['due_date']) )
                         { 
                            $dueDate = Yii::$app->formatter->asDate($assignedUsers['due_date']);  //if it is set then load due date
                         } else
                         {
                            $dueDate = "-";  //if it is not set then user is not assigned -> due_date = "-"; user will not show
                         }

                        
                            
                    
                  }  else {
                       
                    $dueDate = "";            // if not leave due_date void; if can be a completed schulung
                  }

                  if ($key !== 0 && $userStatistic['result'] == 0) {  //it is not the first key and the result is still 2., then schulung is interrupted
                    $dueDate = Yii::t('elearning_statistic', 'abgebrochen'); 
                    
                  }  else {
                       
                              
                  }



              }// end for each userStatistic
            
              $answerStatus = $completeQuestion." ".Yii::t("elearning_statistic","von")." ".$totalQuestion;
            
             $statisticId =  $userStatistic['id'];
             $userId =  $userStatistic['user_id'];
            
            
             $createdAt = Yii::$app->formatter->asDate($userStatistic['created_at'] );
             $updatedAt = Yii::$app->formatter->asDate($userStatistic['updated_at'] );
             $participate = Yii::$app->formatter->asDate($userStatistic['updated_at']);
             $result = "";

                if($userStatistic['result'] == 1)
                {
                     $result = '<span class="status-statik-pass fas fa-check-circle"></span>';
                     //$result = OK
                     $answerStatus = $totalQuestion." ".Yii::t("elearning_statistic","von")." ".$totalQuestion;
                 }
                 elseif($userStatistic['result'] == 2)
                 {
                     $result = '<span class="status-statik-fail fas fa-times-circle"></span>';
                     //$result = NOK
                 }
                 else
                 {
                 $result = '<span class="status-statik-fail fas fa-times-circle"></span>';
                     //$result = '-';
                 }          
                      
              $Statistics[] = [ 'statistic_id' => $statisticId,
                                'user_id' => $userId, 
                                'user_firstname' => $userFirstname, 
                                'user_lastname' => $userLastname, 
                                'due_date' => $dueDate, 
                                'created_at' => $createdAt,
                                'updated_at' => $updatedAt,
                                'result' =>$result, 
                                'user_department' =>$userDepartment, 
                                'answer_status'=>$answerStatus, 
                                'participate' =>$participate];
                
             } // endforeach  userStatistic    
                
        

        ArrayHelper::multisort($Statistics, ['user_lastname'], [SORT_ASC]);
       
        $Statistics = (isset($Statistics))? $Statistics : [];
        return $Statistics;
    }



    public static function findStatisticsByElearningIdAndCompanyIdAndYear(int $elearningId, int $year_report) : array
    {
        
        $companyId = Yii::$app->session->get('companyId');
        
        // Get elearning
        if (!$elearningModel = Elearning::findById($elearningId)) {
            Yii::warning(Yii::t('app', 'Der E-learning wurde nicht gefunden.'));
            return [];
        }
        
        // Get current users company
        if (!$companyId = Yii::$app->session->get('companyId')) {
            Yii::warning(Yii::t('app', 'Wir konnten Ihr Unternehmen nicht finden.'));
            return [];
        }
        
     

        $assignmentUsers = User::findUsersByCompanyId($companyId);
        if (!$assignmentUsers = User::findUsersByCompanyId($companyId)) {
            Yii::warning(Yii::t('app', 'Wir konnten keine zuweisbaren Mitarbeiter finden.'));
            return [];
        }

       //echo "<p> users assigned: ".count($assignmentUsers)." </p>";
    
    

       foreach ($assignmentUsers as $key => $assignmentUser)
       {


        

        

            //start foreach
            $userId =  $assignmentUser->id;
            $users = User::findIdentity($userId);
            $userFirstname = $users->getDecryptedFirstname();
            $userLastname = $users->getDecryptedLastname();
            
            $dueDate = '-';
            $result = '-';
            
            $assignedUsers = ElearningsHasUsers::find()
            ->where([ 'elearnings_id' => $elearningId, 'users_id' =>  $userId])
            ->one();

                

            //get $department
            $departmentId = User::find()
            ->select(['department_id'])
            ->where(['id'=> $userId])
            ->one();
            
            //check if it is null

            if (is_null($departmentId)) {
            
                $userDepartment = Yii::t('elearning_statistic', 'unbekannt');
           
            } else {
            
               $departmentId = $departmentId['department_id'];
               $department = Departments::find()
               ->select(['name'])
               ->where(['id'=>  $departmentId])
               ->one();
   
               if (is_null($department)) {
                $userDepartment = Yii::t('elearning_statistic', 'unbekannt');
                } else {
                 $userDepartment = $department['name'];
                }
 
            }
            
    
            //get answeredStatus

           



            $totalQuestion = ElearningQuestion::getElearningTotalQuestions($elearningId);
            $completeQuestion = 0;
            if ( isset($assignedUsers['due_date']) )
            { 
                $dueDate = Yii::$app->formatter->asDate($assignedUsers['due_date']);  //if it is set then load due date
            } else
            {
                $dueDate = "-";  //if it is not set then user is not assigned -> due_date = "-"; user will not show
            }

 
             //$userId = $assignmentUser->id;
             //echo "<p>  outside of userStatistics  - it: ".$key." id:".$userId."  user_firstName: ".$userFirstname ."  user_lastname: ".$userLastname ." - dueDate ".$dueDate." </p>\n";
             
             
             if (  $userStatistics = self::getUserElearningStatusByYear($elearningId, $userId, $year_report))
             {

                //echo "<p>   -->  inside User statisicis it: ".$key." id:".$userId."  user_firstName: ".$userFirstname ."  user_lastname: ".$userLastname ." </p>\n";

                    

                    foreach($userStatistics as $key => $userStatistic) {  
                    
                            //$userFirstname = $userFirstname."[".$userStatistic['result']."]";
                            if ($userStatistic === NULL) {
                            $completeQuestion = 0;

                            } else {
                            
                            $completeQuestion = $userStatistic['status_elearning_units'];
                            if ( $completeQuestion === "") {
                                $completeQuestion = 0;

                            }

                            

                            if ($key === 0 && $dueDate) {  //it is the first entry (the newest one) and has due_date present, then get due_date

                                    if ( isset($assignedUsers['due_date']) )
                                    { 
                                        $dueDate = Yii::$app->formatter->asDate($assignedUsers['due_date']);  //if it is set then load due date
                                    } else
                                    {
                                        $dueDate = "-";  //if it is not set then user is not assigned -> due_date = "-"; user will not show
                                    }

                                    
                                        
                                
                            }  else {
                                
                                $dueDate = "";            // if not leave due_date void; if can be a completed schulung
                            }

                            if ($key !== 0 && $userStatistic['result'] == 0) {  //it is not the first key and the result is still 2., then schulung is interrupted
                                $dueDate = Yii::t('elearning_statistic', 'abgebrochen');
                                
                            }  else {
                                
                                        
                            }



                    }// end for each userStatistic
            

                
                $answerStatus = $completeQuestion." ".Yii::t("elearning_statistic","von")." ".$totalQuestion;
                
                $statisticId =  $userStatistic['id'];
                
                //$dueDate = Yii::$app->formatter->asDate($assignedUsers['due_date']);
                
                $createdAt = Yii::$app->formatter->asDate($userStatistic['created_at'] );
                $updatedAt = Yii::$app->formatter->asDate($userStatistic['updated_at'] );
                $participate = Yii::$app->formatter->asDate($userStatistic['updated_at']);
                $result = "";

                    if($userStatistic['result'] == 1)
                    {
                        $result = '<span class="status-statik-pass fas fa-check-circle"></span>';
                        //$result = OK
                        $answerStatus = $totalQuestion." ".Yii::t("elearning_statistic","von")." ".$totalQuestion;
                    }
                    elseif($userStatistic['result'] == 2)
                    {
                        $result = '<span class="status-statik-fail fas fa-times-circle"></span>';
                        //$result = NOK
                    }
                    else
                    {
                    $result = '<span class="status-statik-fail fas fa-times-circle"></span>';
                        //$result = '-';
                    }          
                        
                    $Statistics[] = [ 'statistic_id' => $statisticId,
                                    'user_id' => $userId, 
                                    'user_firstname' => $userFirstname, 
                                    'user_lastname' => $userLastname, 
                                    'due_date' => $dueDate, 
                                    'created_at' => $createdAt,
                                    'updated_at' => $updatedAt,
                                    'result' =>$result, 
                                    'user_department' =>$userDepartment, 
                                    'answer_status'=>$answerStatus, 
                                    'participate' =>$participate];
                    
                            
               } // endforeach  userStatistic    
            }//.$userStatistics
            else 
            {  //case user has not userStatistics in this year
                $answerStatus = $completeQuestion." ".Yii::t("elearning_statistic","von")." ".$totalQuestion;
                
                $statisticId =  "no stats this year";
                //$userId =  $userStatistic['user_id'];
                //$dueDate = Yii::$app->formatter->asDate($assignedUsers['due_date']);
                
              
                $createdAt = '-';
                $updatedAt = '-';
                $participate = '-';
                $result = "";
              
             
                $result = '<span class="status-statik-fail fas fa-times-circle"></span>';
                        //$result = '-';
                         
                        
                    $Statistics[] = [ 'statistic_id' => $statisticId,
                                    'user_id' => $userId, 
                                    'user_firstname' => $userFirstname, 
                                    'user_lastname' => $userLastname, 
                                    'due_date' => $dueDate, 
                                    'created_at' => $createdAt,
                                    'updated_at' => $updatedAt,
                                    'result' =>$result, 
                                    'user_department' =>$userDepartment, 
                                    'answer_status'=>$answerStatus, 
                                    'participate' =>$participate];
                    


            }


             //
             //print_r ($Statistics);

        } // end foreach company users 

        ArrayHelper::multisort($Statistics, ['user_lastname'], [SORT_ASC]);
       
        $Statistics = (isset($Statistics))? $Statistics : [];
        return $Statistics;
    }





   /** Get all the statistics by Elearning Id
     * 
     * @param int $elearningId     *
     * @return array
     * @throws \yii\base\InvalidConfigException
     */
    public static function findStatisticsByElearningIdExtended(int $elearningId) : array
    {
        // Get elearning
        if (!$elearningModel = Elearning::findById($elearningId)) {
            Yii::warning(Yii::t('app', 'Der E-learning wurde nicht gefunden.'));
            return [];
        }
        
        // Get current users company
        if (!$companyId = Yii::$app->session->get('companyId')) {
            Yii::warning(Yii::t('app', 'Wir konnten Ihr Unternehmen nicht finden.'));
            return [];
        }
        
        // Find assign-able users
        if (!$assignmentUsers = User::findUsersByCompanyId($companyId)) {
            Yii::warning(Yii::t('app', 'Wir konnten keine zuweisbaren Mitarbeiter finden.'));
            return [];
        }




        // Get department from userId
        $userDepartment = 'field_department';





        foreach ($assignmentUsers as  $key => $assignmentUser)
        {
            $userId = $assignmentUser->id;
            $users = User::findIdentity($assignmentUser->id);
            $userFirstname = $users->getDecryptedFirstname();
            $userLastname = $users->getDecryptedLastname();
            $dueDate = '-';
            $result = '-';
            



            $assignedUsers = ElearningsHasUsers::find()
            ->where([ 'elearnings_id' => $elearningId, 'users_id' =>  $assignmentUser->id])
            ->one();

            

            //get $department
            $departmentId = User::find()
            ->select(['department_id'])
            ->where(['id'=>  $assignmentUser->id])
            ->one();
            
            //check if it is null

            if (is_null($departmentId)) {
            
                $userDepartment = Yii::t('elearning_statistic', 'unbekannt');
           
            } else {
            
               $departmentId = $departmentId['department_id'];
               $department = Departments::find()
               ->select(['name'])
               ->where(['id'=>  $departmentId])
               ->one();
   
               if (is_null($department)) {
                $userDepartment = Yii::t('elearning_statistic', 'unbekannt');
                } else {
                 $userDepartment = $department['name'];
                }
 
            }
            
    
            //get answeredStatus

           

            //get totalQuestions of the elearning Depending the Id
             $totalQuestion = ElearningQuestion::getElearningTotalQuestions($elearningId);
             $completeQuestion = 0;
 
             $userId = $assignmentUser->id;
             $userStatistics = self::getUserElearningStatus($elearningId, $userId);  // get a Array with all elearning_statistics
              
             // implementation of logic
            

             foreach($userStatistics as $key => $userStatistic) {  
              
              
                if ($userStatistic === NULL) {
                 $completeQuestion = 0;

              } else {
                  
                  $completeQuestion = $userStatistic['status_elearning_units'];
                  if ( $completeQuestion === "") {
                    $completeQuestion = 0;

                  }

             

                  if ($key === 0 && $dueDate) {  //it is the first entry (the newest one) and has due_date present, then get due_date

                         if ( isset($assignedUsers['due_date']) )
                         { 
                            $dueDate = Yii::$app->formatter->asDate($assignedUsers['due_date']);  //if it is set then load due date
                         } else
                         {
                            $dueDate = "-";  //if it is not set then user is not assigned -> due_date = "-"; user will not show
                         }

                        
                            
                    
                  }  else {
                       
                    $dueDate = "";            // if not leave due_date void; if can be a completed schulung
                  }

                  if ($key !== 0 && $userStatistic['result'] == 0) {  //it is not the first key and the result is still 2., then schulung is interrupted
                    $dueDate = Yii::t('elearning_statistic', 'abgebrochen'); 
                    
                  }  else {
                       
                              
                  }



              }// end for each userStatistic
            
              $answerStatus = $completeQuestion." ".Yii::t("elearning_statistic","von")." ".$totalQuestion;
            
             $statisticId =  $userStatistic['id'];
             $userId =  $userStatistic['user_id'];
             //$dueDate = Yii::$app->formatter->asDate($assignedUsers['due_date']);
            
             $createdAt = Yii::$app->formatter->asDate($userStatistic['created_at'] );
             $updatedAt = Yii::$app->formatter->asDate($userStatistic['updated_at'] );
             $participate = Yii::$app->formatter->asDate($userStatistic['updated_at']);
             $result = "";

                if($userStatistic['result'] == 1)
                {
                     $result = '<span class="status-statik-pass fas fa-check-circle"></span>';
                     //$result = OK
                     $answerStatus = $totalQuestion." ".Yii::t("elearning_statistic","von")." ".$totalQuestion;
                 }
                 elseif($userStatistic['result'] == 2)
                 {
                     $result = '<span class="status-statik-fail fas fa-times-circle"></span>';
                     //$result = NOK
                 }
                 else
                 {
                 $result = '<span class="status-statik-fail fas fa-times-circle"></span>';
                     //$result = '-';
                 }          
                      
              $Statistics[] = [ 'statistic_id' => $statisticId,
                                'user_id' => $userId, 
                                'user_firstname' => $userFirstname, 
                                'user_lastname' => $userLastname, 
                                'due_date' => $dueDate, 
                                'created_at' => $createdAt,
                                'updated_at' => $updatedAt,
                                'result' =>$result, 
                                'user_department' =>$userDepartment, 
                                'answer_status'=>$answerStatus, 
                                'participate' =>$participate];
                
             } // endforeach  userStatistic    
                
        }

        ArrayHelper::multisort($Statistics, ['user_lastname'], [SORT_ASC]);
       
        $Statistics = (isset($Statistics))? $Statistics : [];
        return $Statistics;
    }









    /**
     * Find All elearning Statistics for a given Elearning ID and user ID
     *
     * @param int $elearningId
     * @param int $userId
     *
     * @return null|\yii\db\ActiveRecord|ElearningsHasUsers
     */
    public static function findALLElearningStatisticsByElearningIdAndUserID(int $elearningId, int $userId)
    {
        return self::find()
        ->alias('eu')
        ->where([
            'AND',
            [ '=', 'eu.elearning_id', $elearningId ],
            [ '=', 'eu.user_id', $userId ]
        ])
        ->asArray()->all();
        
    }
    
    /**
     * Find One elearning Statistics for a given Elearning ID and user ID
     *
     * @param int $elearningId
     * @param int $userId
     *
     * @return null|\yii\db\ActiveRecord|ElearningsHasUsers
     */
    public static function findElearningStatisticsByElearningIdAndUserID(int $elearningId, int $userId)
    {
        return self::find()
        ->alias('eu')
        ->where([
            'AND',
            [ '=', 'eu.elearning_id', $elearningId ],
            [ '=', 'eu.user_id', $userId ]
        ])
		->orderBy(['eu.id' => SORT_DESC])
        ->asArray()
        ->limit(1)
        ->one();
        
    }
    /**
     * Find Last Pass elearning Statistics for a given Elearning ID and user ID
     *
     * @param int $elearningId
     * @param int $userId
     *
     * @return null|\yii\db\ActiveRecord|ElearningsHasUsers
     */
    public static function findLastNotFinshiedStatisticsByElearningIdAndUserID(int $elearningId, int $userId)
    {
        return self::find()
        ->alias('eu')
        ->where([
            'AND',
            [ '=', 'eu.elearning_id', $elearningId ],
            [ '=', 'eu.user_id', $userId ],
            [ '!=', 'eu.status', self::STATISTIC_FINISHED ],
            [ '=', 'eu.result', self::STATISTIC_RESULT_NOTSET ]
        ])
        ->orderBy(['eu.id' => SORT_DESC])
        ->asArray()
        ->limit(1)
        ->one();
        
    }
    
    /**
     * Find Last Pass elearning Statistics for a given Elearning ID and user ID
     *
     * @param int $elearningId
     * @param int $userId
     *
     * @return null|\yii\db\ActiveRecord|ElearningsHasUsers
     */
    public static function findLastStatisticsByElearningIdAndUserID(int $elearningId, int $userId)
    {
        return self::find()
        ->alias('eu')
        ->where([
            'AND',
            [ '=', 'eu.elearning_id', $elearningId ],
            [ '=', 'eu.user_id', $userId ]
        ])
        ->orderBy(['eu.id' => SORT_DESC])
        ->asArray()
        ->limit(1)
        ->one();
        
    }
    /**
     * Add new statistics with finished Statistics for one User with its ID and given Elearning with its ID
     *
     * @param int $elearningId
     * @param int $userId
     *
     * @return bool
     * @throws \yii\db\Exception
     */
    public static function createNewFinishedStatistic(int $elearningId, int $userId ) : bool
    {
        if(!Elearning::isUserAssigned($elearningId, $userId))
        {
            if (!self::saveUserAssignment($elearningId, $userId))
             {
                Yii::warning("Die Zuordnung der Benutzer zu diesem Lernprozess ist ein Problem.");
                return false;
            }
            
            return self::saveStatistic($elearningId, $userId, self::STATISTIC_FINISHED, self::STATISTIC_RESULT_PASS);
            
        }else{
            
            $lastStatistic = self::findLastNotFinshiedStatisticsByElearningIdAndUserID($elearningId, $userId);

            if (is_array($lastStatistic) && !empty($lastStatistic))
            {
                return self::updateStatistic($lastStatistic['id'], self::STATISTIC_FINISHED, self::STATISTIC_RESULT_PASS);
            }else{
                
                return self::saveStatistic($elearningId, $userId, self::STATISTIC_FINISHED, self::STATISTIC_RESULT_PASS);
            }
            
                return true;
        }

        return false;
    }
    /**
     * Create new statistics for one User with its ID and given Elearning with its ID
     * 
     * @param int $elearningId
     * @param int $userId
     *
     * @return bool
     * @throws \yii\db\Exception
     */
    public static function createNewStatistic(int $elearningId, int $userId) : bool
    {
       
        // Load assigned users
        $elearningsHasUsers = ElearningsHasUsers::find()
        ->where([ 'elearnings_id' => $elearningId, 'users_id' =>  $userId])
        ->asArray()
        ->one();
        
        // Couldn't find assigned user
        if (!$elearningsHasUsers) {
            Yii::warning("Could not Add Users Statistics. User with Elearning ID {$elearningId} not found.");
            return false;
        }
        
        // Load statistics
        $usersHasStatistic = self::find()
        ->where([ 'elearning_id' => $elearningId, 'user_id' =>  $userId, 'status' => self::STATISTIC_START])
        ->asArray()
        ->one();
       // print_r($usersHasStatistic);exit;
        // Couldn't find answer
        if ($usersHasStatistic) {
            Yii::warning("Users already has Statistics for this Elearning ID {$elearningId}.");
            return true;
        }
        
        // Create Statistics entry
        return self::saveStatistic($elearningId, $userId, self::STATISTIC_START, self::STATISTIC_RESULT_NOTSET);
    }
    
    /**
     * update User statistics for given Elearning with its ID
     *
     * @param int $elearningId
     * @param int $userId
     *
     * @return bool
     * @throws \yii\db\Exception
     */
    public static function updateUserStatisticsForShulung(int $elearningId) : bool
    {
        
        $userId = Yii::$app->user->id;
        // Load assigne user
        $elearningsHasUsers = ElearningsHasUsers::find()
        ->where([ 'elearnings_id' => $elearningId, 'users_id' =>  $userId])
        ->asArray()
        ->one();
        
        // Couldn't find assigned user
        if (!$elearningsHasUsers) {
            Yii::warning("Could not Add Users Statistics. User with Elearning ID {$elearningId} not found.");
            return false;
        }
        
        // Load user statistic
        $usersHasStatistic = self::findLastStatisticsByElearningIdAndUserID( $elearningId, $userId);

        // Couldn't find statistics for the shulung
        if (!$usersHasStatistic || (isset($usersHasStatistic['status']) && $usersHasStatistic['status'] == 3)) {
            self::createNewStatistic($elearningId, $userId);
        }
        // load last unfinised statistic
        $statistic = self::findLastNotFinshiedStatisticsByElearningIdAndUserID($elearningId, $userId);
        
        // load questions for this elearning
        $questionsList = ElearningQuestion::findAllQuestionsByElearningId($elearningId);
        $totalQuestions = count($questionsList);
        
        $result = array();
        $answersIDs = array();
        $i = 0;
        if ($questionsList) 
        {
            
            foreach ($questionsList as $question)
            {
                // load answers for this question
                $answersList = ElearningQuestion::userQuestionAnswers($elearningId, $question['id']);
                
                if (is_array($answersList) && !empty($answersList)) 
                {
                    
                    
                    $result[$question['id']] = self::answersResult($answersList);
                    foreach ($answersList as $answer)
                    {
                        $answersIDs[]= $answer['id'];
                    }
                    
                }else {
                    $statisticStatus = self::STATISTIC_UPDATE;
                    $statisticResult = self::STATISTIC_RESULT_NOTSET;
                    break;
                }
                
                $i++;
            }
        }
        // analysis total result
        if ($totalQuestions == $i && !empty($answersIDs)) {

            $statisticStatus = self::STATISTIC_FINISHED;
            $statisticResult = (self::totalResult($result))?self::STATISTIC_RESULT_PASS : self::STATISTIC_RESULT_FAIL;
                        
            if($statistic)
            {
                foreach ($answersIDs as $answerId)
                {
                   $archived = ElearningAnswer::saveAnswerArchived($answerId, $statistic['id']);
                   // Couldn't saved the statistic update
                   if (!$archived) {
                       Yii::warning("Could not update Users Answers. User with Elearning ID {$elearningId}.");
                       return false;
                   }
                }
            }
        }
        
        // update statistic
        if ($statistic && isset($statisticStatus) && isset($statisticResult)) 
        {
          $saved = self::updateStatistic($statistic['id'], $statisticStatus, $statisticResult);
            // Couldn't saved the statistic update
           if (!$saved) {
                Yii::warning("Could not update Users Statistics. User with Elearning ID {$elearningId}.");
                return false;
           }else{
               
               if ($statisticStatus == self::STATISTIC_FINISHED)
               {
                   Elearning::updateAssignedUserDate( $userId, $elearningId );
                   return true;
               }
                  
               
           }
            
            return false;
        }
        
        return false;
    }
    
    /**
     * Save Statistics entry
     *
     * @param int $elearningId
     * @param int $userId
     * @param int $statisticStatus
     * @param int $statisticResult
     *
     * @return bool
     * @throws \yii\db\Exception
     */
    private static function saveStatistic(int $elearningId, int $userId, int $statisticStatus, int $statisticResult) : bool
    {
        // Start with a transaction
        $transaction = Yii::$app->db->beginTransaction();
        $totalElearningUnits = ElearningQuestion::getElearningTotalQuestions($elearningId);
        // Create new Statistics entry
        $elearningStatistics = new ElearningStatistics();
        $elearningStatistics->elearning_id = $elearningId;
        $elearningStatistics->user_id = $userId;
        $elearningStatistics->status  = $statisticStatus;
        $elearningStatistics->result  = $statisticResult;
        $elearningStatistics->status_elearning_units = "0";
        $elearningStatistics->total_elearning_units = $totalElearningUnits;



        // Catch exceptions
        try {
            // Try to save the entry
            if (!$elearningStatistics->save()) {
                $transaction->rollBack();
                
                return false;
            }
            
            // Everything went right
            $transaction->commit();
            return true;
        } catch (\Exception $e) {
            // Log
            Yii::error($e->getMessage());
            
            // Revert
            $transaction->rollBack();
        }
        
        // Seems like saving went wrong
        return false;
    }
    
    /*
     * update the given statistic by ID 
     */
    private static function updateStatistic(int $statisticID, int $statisticStatus, int $statisticResult) : bool
    {
        // Start with a transaction
        $transaction = Yii::$app->db->beginTransaction();
        
        // Create new Statistics entry
        $elearningStatistics = self::findById($statisticID);
        $elearningStatistics->status  = $statisticStatus;
        $elearningStatistics->result  = $statisticResult;



        // fix the status_elearning_units in db when result = 1 and status_elearning_unit = 7
        if(($statisticResult == 1) && ($elearningStatistics->elearning_id == 1) ) {
            $elearningStatistics->status_elearning_units  = 7;
        }
        
        // Catch exceptions
        try {
            // Try to save the entry
            if (!$elearningStatistics->save()) {
                $transaction->rollBack();
                
                return false;
            }
            
            // Everything went right
            $transaction->commit();
            return true;
        } catch (\Exception $e) {
            // Log
            Yii::error($e->getMessage());
            
            // Revert
            $transaction->rollBack();
        }
        
        // Seems like saving went wrong
        return false;
    }
    
    /**
     * New User Assignment for the Elearning entry (For Example Moderator)
     *
     * @param int $elearningId
     * @param int $userId
     * @param int $statisticStatus
     * @param int $statisticResult
     *
     * @return bool
     * @throws \yii\db\Exception
     */
    private static function saveUserAssignment(int $elearningId, int $userId) : bool
    {
        // Start with a transaction
        $transaction = Yii::$app->db->beginTransaction();
        
        // Create new assignments
        $assignmentModel = new ElearningsHasUsers();
        
        // Create new Statistics entry
        $assignmentModel->elearnings_id = $elearningId;
        $assignmentModel->users_id = $userId;
        $assignmentModel->relation_type  = 3;
        
        // Catch exceptions
        try {
            // Try to save the entry
            if (!$assignmentModel->save()) {
                $transaction->rollBack();
                
                return false;
            }
            
            // Everything went right
            $transaction->commit();
            return true;
        } catch (\Exception $e) {
            // Log
            Yii::error($e->getMessage());
            
            // Revert
            $transaction->rollBack();
        }
        
        // Seems like saving went wrong
        return false;
    }
    
    /**
     * Get Statistic by id
     *
     * @param int $statisticId
     *
     * @return ElearningStatistics|\yii\db\ActiveRecord
     */
    public static function findById(int $statisticId)
    {
        // Prepare status filter
        $status = [self::STATISTIC_START, self::STATISTIC_UPDATE];
     
        // Begin with query
        return self::find()
        ->alias('s')
        ->where([
            'AND',
            [ '=', 's.id', $statisticId ],
            [ 'IN', 's.status', $status ]
        ])
        ->limit(1)
        ->one();
    }
    /**
     * analysis the answers to get question result 
     *
     * @param array $answersList
     *
     * @return bool
     */
    private static function answersResult(array $answersList) : string
    {
      
        /*
         * Logic to calculate question result.
         * 1) all the positive values selected will be weighted 0
         * 2) all the positive values not selected will be converted its value in minus 
         * 3) all the minut values selected will ve weighted as its minus value
         * 4) all the minus values not selected will be weighted 0
         */
        
        $result = 0;
        foreach ($answersList as $answer)
        {
            if ($answer['is_answered'] == 1)
            {
                if ($answer['value'] <= 0)
                {
                    $result += $answer['value'];
                }
                    
            }/* else{
                
                if ($answer['value'] >= 0)
                {
                    $result -= $answer['value'];
                }
            } */
        }
        
        if ($result >= 0) {
            return 'pass';
        }
        
        return 'fail';
    }
    
    /**
     * analysis and calculate the Total result of this Schulung
     *
     * @param array $results
     *
     * @return bool
     */
    private static function totalResult(array $results) : bool
    {
        $results = array_count_values($results);

        if (isset($results['pass']) && !isset($results['fail']))
            return true;
        
        if (!isset($results['pass']) && isset($results['fail']))
            return false;
            
        if ($results['pass'] > $results['fail'] )
        {
            return true;
            
        }else{
            return false;
        }
        
        return false;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public static function updateUserElearningStatus( int $userId, int $elearning_chapter)
    {
         

        try {
            //now save the connection user to company
            $userStatistic = self::find()->where(['user_id' => $userId])->orderBy(['created_at'=>SORT_DESC])->one();
            $userStatistic->status_elearning_units = $elearning_chapter;
            return $userStatistic->save();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }



    /**
     * @return \yii\db\ActiveQuery
     */

    public static function getUserElearningStatus(int $elearningId, int $userId):array
    {
 

        try {
            //get the elearning status by user
            $userStatistics = self::find()->where(['elearning_id' => $elearningId,  'user_id' => $userId])->all();
            foreach ($userStatistics as $userStatistic) {

                $id = $userStatistic->id;
                $elearningId = $userStatistic->elearning_id;
                $userId = $userStatistic->user_id;
                $status = $userStatistic->status;
                $result = $userStatistic->result;
                $createdAt = $userStatistic->created_at;
                $updatedAt = $userStatistic->updated_at;
                $endedAt = $userStatistic->ended_at;
                $statusElearningUnits = $userStatistic->status_elearning_units;
                $totalElearningUnits = $userStatistic->total_elearning_units;
               
        
                $Statistics[] = ['id' => $id,
                                 'elearning_id' => $elearningId, 
                                 'user_id' => $userId, 
                                 'status' => $status, 
                                 'result' => $result,  
                                 'created_at' => $createdAt ,
                                 'updated_at' => $updatedAt,
                                 'ended_at'=>$endedAt, 
                                 'status_elearning_units' =>$statusElearningUnits , 
                                 'total_elearning_units' =>$totalElearningUnits];
             } // end foreach
               
             ArrayHelper::multisort($Statistics, ['created_at'], [SORT_DESC]);
             $Statistics = (isset($Statistics))? $Statistics : [];
             return $Statistics;
        
              
              
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return [];
        }
    }


    public static function getElearningsAvailableByUserId($userId):array
    {

        return self::find()
        ->where([ 'user_id' => $userId])
        ->all();

    }


    /**
     * @return \yii\db\ActiveQuery
     */

    public static function getUserElearningStatusByYear(int $elearningId, int $userId, int $year_report):array
    {
 

        try {
            //now save the connection user to company
          
           $userStatistics = self::find()->where(['elearning_id' => $elearningId, 'user_id' => $userId, "YEAR(created_at)" => $year_report] )->all();
          
            foreach ($userStatistics as $userStatistic) {

                $id = $userStatistic->id;
                $elearningId = $userStatistic->elearning_id;
                $userId = $userStatistic->user_id;
                $status = $userStatistic->status;
                $result = $userStatistic->result;
                $createdAt = $userStatistic->created_at;
                $updatedAt = $userStatistic->updated_at;
                $endedAt = $userStatistic->ended_at;
                $statusElearningUnits = $userStatistic->status_elearning_units;
                $totalElearningUnits = $userStatistic->total_elearning_units;
             
                $Statistics[] = ['id' => $id,
                                 'elearning_id' => $elearningId, 
                                 'user_id' => $userId, 
                                 'status' => $status, 
                                 'result' => $result,  
                                 'created_at' => $createdAt ,
                                 'updated_at' => $updatedAt,
                                 'ended_at'=>$endedAt, 
                                 'status_elearning_units' =>$statusElearningUnits , 
                                 'total_elearning_units' =>$totalElearningUnits];
             } // end foreach
               
             ArrayHelper::multisort($Statistics, ['created_at'], [SORT_DESC]);
             $Statistics = (isset($Statistics))? $Statistics : [];
             return $Statistics;
        
              
              
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return [];
        }
    }



}
