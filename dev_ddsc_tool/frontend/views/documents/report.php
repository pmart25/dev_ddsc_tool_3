<?php
// @codingStandardsIgnoreFile
use common\models\Elearning;
use common\models\ElearningStatistics;
use common\models\ElearningQuestion;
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
    

 
    foreach ($elearnings_by_user as $key => $elearning_by_user ) { //start  $elearnings_by_user foreach  


       //get status of elearning

       if (!Elearning::getElearningStatus($elearning_by_user) == true ) {
           //echo "elearning not valid";   // the elearnings in statistics shall be all released if it has a statistic with a elearning id not released anymore will give a error 

       } else {
        
        $elearning = Elearning::findById($elearning_by_user);
        // the elearnings in statistics shall be all released if it has a statistic with a elearning id not released anymore will give a error 

        $elearningId = $elearning->id;
 
        $totalQuestion = ElearningQuestion::getElearningTotalQuestions($elearningId);
        $completeQuestion = 0;
        $statistics = ElearningStatistics::findStatisticsByElearningIdAndUserIDExtended( $elearningId , intval($user_id));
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
            <?php foreach ($statistics as $statisticNumber => $entry) :

        // date check

        $due_date = Html::encode($entry['due_date']);
        $user = $entry['user_lastname'].' ,'.$entry['user_firstname'];                
        if ( strtotime($due_date) > strtotime($today)) {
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
        ?>

        <tr>
            
            <!--Name --><td width="210"style="font-size:9px;"><?= Html::encode($entry['user_lastname'].', '.$entry['user_firstname']) ?></td>
            <!--Abteilung --><td width="220"  style="font-size:9px;"><?= Html::encode($entry['user_department']) ?></td>
            <!--zugewiesen / verfügbar --> <td width="75"style="font-size:9px;"><?= Html::encode($entry['created_at']) ?></td>
            <!--fällig --><td width="75" style="<?= $style; ?> font-size:9px;"><?= Html::encode($entry['due_date']) ?></td>
            <!--fertige Module --><td width="60" style="font-size:9px;"><?= Html::encode($entry['answer_status']) ?></td>
            <!--letzte Bearbeitung --><td width="70"style="font-size:9px;"><?= Html::encode($entry['updated_at']) ?></td>
            <!--Erfolg --><td width="30" style="font-size:9px;"><?= Html::decode($result) ?></td>
        </tr>
        <?php endforeach; 
        
          } //end  $elearnings_by_user foreach
        } //end else
         ?>


    </tbody>
</table>

