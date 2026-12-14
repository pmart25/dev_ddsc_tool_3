<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use common\models\ElearningAnswerGroup;

/* @var $this yii\web\View */
/* @var $answerGroups ElearningAnswerGroup[] */


if (is_array($answerGroups) && count((array)$answerGroups)) :
    foreach ($answerGroups as $answerGroup) :
        // Extract fields

        $answerFields = $answerGroup->elearningAnswerFields;
        $hasAnswers = false;
        $answerInfo = array();
        $user = Yii::$app->user->identity->getId();
        
        foreach ($answerFields as $answerField) {
            $answers = \yii\helpers\ArrayHelper::toArray($answerField->elearningAnswers);
            
            array_walk_recursive($answers, function ($item, $key) use (&$hasAnswers) {
                $user = Yii::$app->user->identity->getId();
                if ($key === 'user_id' && (int)$item === $user ) {
                    $hasAnswers = true;
                }
            });
            
              
        }
        
        $options = [ 'answerFields' => $answerFields, 'showDefaults' => !$hasAnswers];
        
        ?>
    
        <div class="elearning-answer-group-container"
             data-field-type="<?= $answerGroup->answer_type; ?>"
             data-group-id="<?= $answerGroup->id; ?>">
             
             <div class="wissen-frage">
             <?= Html::encode(ArrayHelper::getValue($question, 'wissen_frage')); ?>
             </div>

            <?php
            // Render field view
            switch ($answerGroup->answer_type) {
                case ElearningAnswerGroup::ANSWER_TYPE_TEXT:
                    echo $this->render('_text', $options);
                    break;
                
                case ElearningAnswerGroup::ANSWER_TYPE_DROPDOWN:
                    echo $this->render('_dropdown', $options);
                    break;
                
                case ElearningAnswerGroup::ANSWER_TYPE_RADIO:
                    echo $this->render('_radio', $options);
                    break;
                
                case ElearningAnswerGroup::ANSWER_TYPE_CHECKBOX:
                    echo $this->render('_checkboxes', $options);
                    break;
            };
            ?>

        </div>
        
        
    <?php
    endforeach; 
endif;
?>
