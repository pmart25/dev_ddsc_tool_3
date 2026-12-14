<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $answerFields \common\models\AnswerField[] */
/* @var $showDefaults bool */

foreach ($answerFields as $key => $answerField) :

    $check = '';
    // check if this question session is set
    if (isset($wrong) && $wrong)
    {
        $answerInfo = '';
        $showField = true;
        $class = '';

        
        if ($answerField->answer_status < 0 && in_array($answerField->id, $selectedIds))
        {
            $check = ' <i class="fas fa-check-square big-check"></i>';
            $answerInfo = $answerField->answer_info;
            $color= 'red';
            
        }elseif($answerField->answer_status > 0 && in_array($answerField->id, $selectedIds))
        {
            $check = ' <i class="fas fa-check-square big-check"></i>';
            $answerInfo = Yii::t("elearning_index" , 'Richtig!');
            $color= 'green';
            
        }elseif($answerField->answer_status > 0 && !in_array($answerField->id, $selectedIds))
        {
            $check = ' <i class="fas fa-square big-empty-square"></i>';
            $answerInfo = $answerField->answer_info;
            $color= 'red';
        }
        elseif($answerField->answer_status < 0 && !in_array($answerField->id, $selectedIds))
        {
            $check = ' <i class="fas fa-square big-empty-square"></i>';
            $answerInfo = Yii::t("elearning_index" ,'Richtigerweise nicht angekreuzt - dies w&auml;re eine falsche Antwort gewesen!');
            $color= 'green';
        }
        
        $class = '<i class="fas fa-info-circle info-icon"></i>';
    }else{
        
        $wrong = false;
    }

?>
    

    <div class="elearning-answer-row">
        <div class="wfl-checkbox">
            <?= $check?>
        </div>
        <label class='wrong-answer-text <?= $color?> '><?=
            Html::encode($answerField->title); ?>
        </label>
   </div>
   
   <div class="elearning-answer-row info-row">
		<div class="wfl-checkbox"><?= $class?> </div>
        <label class='help-text <?= $color?> '>
            	<?= $answerInfo?>
    	</label>
   </div>
         
<?php endforeach; ?>
