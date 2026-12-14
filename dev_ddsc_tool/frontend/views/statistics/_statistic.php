<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;


/* @var \common\models\Elearning $elearning */
/* @var array $statistics */
/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $elearning \common\models\Elearning */
/* @var $questions \common\models\ElearningStatistics */
/* @var $questionsSub \common\models\ElearningStatistics */

use frontend\assets\ElearningsBackendAsset;
use frontend\assets\ElearningsUserAsset;
use common\models\gii\ElearningsHasUsers;




$currentDate = '';
$counter = 1;
$numberOfEntries = count((array)$statistics);
$changedDates = 0;
$department = "-";
$today = date('d.m.Y');
$check_date = "-";
?>


<p class="title-paragraph"><b class="title-text" style="font-weight:bold;"><?= Html::encode(Yii::t("app_db", $elearning->title)); ?></b></p>
<?php if (empty($statistics)) : ?>
    <p class="no-protocols"><?=
        Html::encode(Yii::t('app', 'Es wurden keine Statistik Einträge gefunden.'));
        ?></p>
<?php else : ?>

    <div class="text-right" style="margin:16px;">
    <?php 

    
    
    echo Html::a(
                '<strong>Download '.Yii::t('app', 'Statistik').' <span class="fas fa-download"></span></strong>',
				Url::to(['statistics/download', 'id' => $elearning->id]),
                [
                    'class' => 'row-action',
                    'role' => 'button',
                    'data' => [
                        'pjax' => '0'
                    ],
                ]
            );
    

    
    ?>
    </div>

   
    <div class="container">

      
        <table class="table">
            <thead>
              <tr>
                          
                <!-- <th width="85">Abteilung</th> -->
                <th width="100"><?php echo Yii::t("elearning_statistic", "Name, Vorname");?></th>
                <th width="75"><?php echo Yii::t("elearning_statistic", "fertige Module");?></th>
                <th width="75"><?php echo Yii::t("elearning_statistic", "fällig");?></th>
                <th width="50"><?php echo Yii::t("elearning_statistic", "Erfolg");?></th>
      
                <!--/* start development DDSC-77  */      -->    
              </tr>
            </thead>
            <tbody>
            <?php 

               
                foreach ($statistics as $key => $entry) : 


                // logic for get name void
               

                $user_id = $entry['user_id'];
                $user_firstname = $entry['user_firstname'];
                $user_lastname = $entry['user_lastname'];
                $elearningId = $elearning->id;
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
                $style = "color:black;";
                } else {
                //  echo "<p> due date is in the past. </p>";
                $style = "color:red;";
                }
                echo "<tr>";
                echo '<td width="100">'; 
                echo Html::encode($user);
                echo '</td>';
                echo '<td width="75">';
                echo Html::encode($entry['answer_status']); 
                echo '</td>';
                echo '<td width="75" style="';
                echo $style;
                echo '">';
                echo Html::encode($entry['due_date']); 
                echo "</td>";
                echo '<td width="50">';
                echo Html::decode($entry['result']); 
                echo '</td>';
                 } //end if 
                
            endforeach;    
            ?>

  

              
            <?php //endforeach; ?> 
           
          
           
        

            
           </tbody>
        </table>
    
    </div> <!-- end of containter -->


<?php endif; ?>


                    
                 