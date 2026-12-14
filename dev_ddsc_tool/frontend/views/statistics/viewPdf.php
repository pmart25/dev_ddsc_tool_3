<?php
// @codingStandardsIgnoreFile
use common\models\Elearning;
use common\models\gii\ElearningsHasUsers;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $elearning Elearning */
/* @var $statistics array */


$today = date('d.m.Y');
?>
<style>
    * {
        line-height: 1.5;
    }
    h1 {
        margin-bottom: 0;
    }
    th {
        border-bottom: 1px solid black;
    }
</style>
<?php 
    //if (isset($questions) && count((array)$questions)) : 
    
        $totalQuestion = count((array)$questions);
        $completeQuestion = 0;
        $completeQuestionPercent = 0;
        $remainingQuestionPercent = 0;
        
        foreach ($questions as $question)
        {
            $isAnswered = true;
            if (isset($questionsSub) && count((array)$questionsSub)){
                foreach ($questionsSub as $questionSub) {
                    if (isset($questionSub->main_question) &&
                        $questionSub->main_question == $question->id){
                            
                            if (!$questionSub->isUserAnswered($elearning->id))
                                $isAnswered = false;
                    }
                }
            }
            
            if ($question->isUserAnswered($elearning->id) && $isAnswered)
                $completeQuestion++;
        }

        
        $answerStatus = $completeQuestion." ".Yii::t("elearning_statistic","von")." ".$totalQuestion;
        ?>
<h1><?= Yii::t("app_db", $elearning->title) ?></h1>
<table>
    <thead>
        <tr nobr="true">
            <th width="210" style="font-size:9px;"><?php echo Yii::t("elearning_statistic", "Name");?></th>
            <th width="220" style="font-size:9px;"><?php echo Yii::t("elearning_statistic", "Abteilung");?></th>
            <th width="75" style="font-size:9px;"><?php echo Yii::t("elearning_statistic", "zugewiesen / verfügbar");?></th>
            <th width="75" style="font-size:9px;"><?php echo Yii::t("elearning_statistic", "fällig");?></th>
            <th width="60" style="font-size:9px;"><?php echo Yii::t("elearning_statistic", "fertige Module");?></th>
            <th width="70" style="font-size:9px;"><?php echo Yii::t("elearning_statistic", "letzte Bearbeitung");?></th>
            <th width="30" style="font-size:9px;"></th> <!-- Erfolg -->
        </tr>
    </thead>
    <tbody>
        <?php 
            $last_entry_user_firstname = "";
            $last_entry_user_lastname = "";
        
        
            foreach ($statistics as $key => $entry) :

            // date check
            $user_id = $entry['user_id'];
            $user_firstname = $entry['user_firstname'];
            $user_lastname = $entry['user_lastname'];
            $elearningId = 1;
            $assignedUsers = ElearningsHasUsers::find()
            ->where([ 'elearnings_id' => $elearningId, 'users_id' =>  $user_id])
            ->one();
                
            if ( $key === 0) {  // if it is the first iteration; user name shall be stored
                $user_firstname = $entry['user_firstname'];
                $user_lastname = $entry['user_lastname'];
                $last_entry_user_firstname = $user_firstname;
                $last_entry_user_lastname = $user_lastname;
                $user = $entry['user_lastname'].' ,'.$entry['user_firstname'];
              
                
            } elseif ($key > 0  &&     //if it is the 2nd itearation or more; user has the same name than previous iteration -->
                    strcmp($user_firstname,  $last_entry_user_firstname )  === 0 &&
                    strcmp($user_lastname,  $last_entry_user_lastname )  === 0  )
                    {  // if it is the second iteration or more compare; username shall be stored in 
                    $user_firstname = $entry['user_firstname'];
                    $user_lastname = $entry['user_lastname'];
                    $user = "";
                  

            }elseif ($key > 0  &&     //if it is the 2nd itearation or more; user has the different name than previous iteration -->
                    strcmp($user_firstname,  $last_entry_user_firstname )  !== 0 &&
                    strcmp($user_lastname,  $last_entry_user_lastname )  !== 0  )
                    {  // if it is the second iteration or more compare; username shall be stored in 
                    $user_firstname = $entry['user_firstname'];
                    $user_lastname = $entry['user_lastname'];
                    $last_entry_user_firstname = $user_firstname;
                    $last_entry_user_lastname = $user_lastname;
                    $user = $entry['user_lastname'].' ,'.$entry['user_firstname']; 
            } else {

                    $user_firstname = $entry['user_firstname'];
                    $user_lastname = $entry['user_lastname'];
                    $last_entry_user_firstname = $user_firstname;
                    $last_entry_user_lastname = $user_lastname;
                    $user = $entry['user_lastname'].' ,'.$entry['user_firstname'];
            }

            $due_date = Html::encode($entry['due_date']);

            if ( !str_contains($due_date, "-") && $assignedUsers)
            {
                           
            if ( strtotime($due_date) > strtotime($today) || strcmp($entry['answer_status'], "7 von 7") === 0 ) {
            // echo "<p> due date is in the future </p>";
            $style = "color: rgb(0, 0, 0);";
            } else {
            //  echo "<p> due date is in the past. </p>";
            $style = "color: rgb(255, 0, 0);";
            }

            // schulung completed

            if($entry['result'] == '<span class="status-statik-pass fas fa-check-circle"></span>') {
                $result = 'ja';
                $result = '<span style="font-family:zapfdingbats;color: rgb(0, 128, 64);">4</span>';
            }
            elseif($entry['result'] == '<span class="status-statik-fail fas fa-times-circle"></span>') 
            {
                $result = 'nein';
                $result = '<span style="font-family:zapfdingbats;color: rgb(255, 0, 0);">8</span>';
            }
            else
            {

                $result = '-';
                $result = '<span style="color: rgb(255, 0, 0);">-</span>';
            }


           echo '<tr>';
           echo '<td width="210"style="font-size:9px;">';
           echo Html::encode($user);
           echo '</td>';
           
           echo '<!--Abteilung --><td width="220"style="font-size:9px;">';
           echo Html::encode($entry['user_department']);
           echo '</td>';
          
           echo '<!-- zugewiesen / verfügbar --> <td width="75"style="font-size:9px;">';
           echo Html::encode($entry['created_at']); 
           echo '</td>';
           

           echo '<!--fällig --><td width="75" style="';
           echo ($style); 
           echo ' font-size:9px;">';
           echo Html::encode($entry['due_date']);
           echo '</td>';

           echo '<!--fertige Module --><td width="60" style="font-size:9px;">';
           echo Html::encode($entry['answer_status']);
           echo '</td>';

           echo '<!--letzte Bearbeitung --><td width="70"style="font-size:9px;">';
           echo Html::encode($entry['updated_at']);
           echo '</td>';

           echo '<!--Erfolg --><td width="30" style="font-size:9px;">';
           echo Html::decode($result);
           echo '</td>';
           
           echo '</tr>';


        }  // end if
        
            ?>

           
        <?php endforeach; ?>
    </tbody>
</table>
