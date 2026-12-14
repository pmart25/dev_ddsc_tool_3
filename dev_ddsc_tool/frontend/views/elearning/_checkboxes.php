<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use frontend\models\SourceMessage;
use frontend\models\Message;

/* @var $this yii\web\View */
/* @var $answerFields \common\models\AnswerField[] */
/* @var $showDefaults bool */


foreach ($answerFields as $key => $answerField) :
    // Get default value for checkbox field
    $translationCategoryAnswerField = SourceMessage::getTranslationCategory( $answerField->id, "elearning_question", "answer_field" );
    $translationCategoryAnswerHelp = SourceMessage::getTranslationCategory( $answerField->id, "elearning_question", "answer_help" );
    $answerField->title = Yii::t( $translationCategoryAnswerField , $answerField->title  );
    $answerField->answer_info = Yii::t( $translationCategoryAnswerHelp , $answerField->answer_info );

    
    $checked = false;
    $answerInfo = '';
    $showField = true;
   
    $name = 'name=field-group['.$answerField->answer_group_id.']['.$answerField->id.']';
    $nameShown = 'name=field-group-shown['.$answerField->answer_group_id.']['.$answerField->id.']';
    if (Yii::$app->user->can('updateElearningAnswer'))
    {
        $user = Yii::$app->user->identity->getId();
        foreach ($answerField->elearningAnswers as $answer) {
            if ($answer->is_answered && !$showDefaults && $answer->user_id ===$user) {
                $checked = true;
                $name = '';
            }
            
            if ($answer->answer_field_id == $answerField->id && $answer->user_id == $user
                && $answerField->answer_info!='' && $answer->is_answered){
                    $answerInfo = $answerField->answer_info;
            }
        }
        
        if (!$showDefaults)
        {
            if (empty($answerField->elearningAnswers))
                $showField = false;
        }
    }
    
    if ( null !== Yii::$app->session->get('Qfocus'))
    {
        $focus = 'autofocus';
        $session = Yii::$app->session;
        $session->remove('Qfocus');
    }else{
        $focus = '';
    }
?>
<?php if ($showField):?>

    <div class="elearning-answer-row">
        <div class="wfl-checkbox">
            <input type="checkbox"
                   id="field-<?= $answerField->id; ?>"
                   data-field-id="<?= $answerField->id; ?>"
                   <?= $name; ?>
                   value="<?= $answerField->answer_status; ?>"
                <?= $checked ? 'checked="checked"' :  ''; ?> 
                <?= $checked ? 'disabled' :  ''; ?> 
                <?= $focus; ?>/>
            <div><span class="wfl-check"></span></div>
        </div>

        <label for="field-<?= $answerField->id; ?>"><?=
            Html::encode($answerField->title); ?>
        </label>
    </div>
    
    <?php if( Yii::$app->user->can('user') || Yii::$app->user->can('moderator')): ?>
    <input type="hidden"
    <?= $nameShown; ?>
       value="<?= $answerField->answer_status; ?>"/>
    <?php endif;?>
    
<?php endif;?>       
<?php endforeach; ?>
