<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $answerFields \common\models\AnswerField[] */
/* @var $showDefaults bool */

foreach ($answerFields as $key => $answerField) :
    // Get default value for checkbox field
    $checked = false;
    $answerInfo = '';
    $name = 'name=field-group['.$answerField->answer_group_id.']['.$answerField->id.']';
    if (Yii::$app->user->can('updateElearningAnswer'))
    {
        $user = Yii::$app->user->identity->getId();
        foreach ($answerField->elearningAnswers as $answer) {
            if ($answer->is_answered && !$showDefaults && $answer->user_id ===$user) {
                $checked = true;
                $name = '';
            }
            if ($answer['answer_field_id'] == $answerField->id && $answer['user_id'] == $user
                && $answerField->answer_info!='' && $answerField->answer_status==0)
                $answerInfo = $answerField->answer_info;
        }
    }
    
?>
	<?php if ($answerInfo != ''):?>
    <div class="user-answer-help">
    	(<?= $answerInfo?>)
    </div>
    <?php endif;?>
    <div class="elearning-answer-row">
        <div class="wfl-checkbox">
            <input type="checkbox"
                   id="field-<?= $answerField->id; ?>"
                   data-field-id="<?= $answerField->id; ?>"
                   <?= $name; ?>
                   value="<?= $answerField->id; ?>"
                <?= $checked ? 'checked="checked"' :  ''; ?> 
                <?= $checked ? 'disabled' :  ''; ?> />
            <div><span class="wfl-check"></span></div>
        </div>

        <label for="field-<?= $answerField->id; ?>"><?=
            Html::encode($answerField->title); ?>
        </label>
    </div>
       
<?php endforeach; ?>
