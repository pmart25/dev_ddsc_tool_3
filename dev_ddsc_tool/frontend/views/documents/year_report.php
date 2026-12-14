<?php
// @codingStandardsIgnoreFile
use common\models\Elearning;
use common\models\ElearningStatistics;
use common\models\ElearningQuestion;
use common\models\gii\ElearningCompany;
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
        $companyId =  intval(Yii::$app->session->get('companyId'));
        $elearningsAvailableByCompany = ElearningCompany::getElearningAvailableByCompany($companyId);


        foreach ($elearnings_by_company as $key => $elearning_by_company ) { //start  $elearnings_by_user foreach  
            
        $statistics = ElearningStatistics::findStatisticsByElearningIdAndCompanyIdAndYear( $elearning_by_company,  $year_report);
        
        if (!Elearning::getElearningStatus($elearning_by_company) == true || !$statistics ) {
                //echo "elearning not valid";   // the elearnings in statistics shall be all released if it has a statistic with a elearning id not released anymore will give a error 
     
            } else {
            //get status of elearning
         
        $elearning = Elearning::findById($elearning_by_company);
        // the elearnings in statistics shall be all released if it has a statistic with a elearning id not released anymore will give a error 
    
        $elearningId = $elearning->id;
     
        $totalQuestion = ElearningQuestion::getElearningTotalQuestions($elearning_by_company);
        $completeQuestion = 0;
       

      

        ?>
        <h1><?= Yii::t("app_db", $elearning->title)." - Report ".$year_report ?></h1>

        <table>
            <thead>
            <tr nobr="true">
                <th width="210" style="font-size:9px;">Name</th>
                <th width="220" style="font-size:9px;">Abteilung</th>
                <th width="75" style="font-size:9px;">zugewiesen / verfügbar</th>
                <th width="75" style="font-size:9px;">fällig</th>
                <th width="60" style="font-size:9px;">fertige Module</th>
                <th width="70" style="font-size:9px;">letzte Bearbeitung</th>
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
        
    }
}
        
        ?>
    </tbody>
</table>