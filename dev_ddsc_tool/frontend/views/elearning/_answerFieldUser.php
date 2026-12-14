<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use common\models\ElearningAnswerGroup;
use frontend\models\SourceMessage;
use frontend\models\Message;
use common\models\User;

/* @var $this yii\web\View */
/* @var $answerGroups ElearningAnswerGroup[] */



if (is_array($answerGroups) && count((array)$answerGroups)) :
    foreach ($answerGroups as $answerGroup) :
        //Extract fields

        
        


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

        
        if (count($allQuestionsAnswersFields)) 
        {
            $answerFields = $allQuestionsAnswersFields[$question->id];
            
        }
        $options = [ 'answerFields' => $answerFields, 'showDefaults' => !$hasAnswers];
        
        

        foreach ($options['answerFields'] as $key => $option) 
        {

            $translationCategoryAnswerField = SourceMessage::getTranslationCategory( $option->id, "elearning_question", "answer_field" );
            if ($sourceMessageElearningQuestionAnswerField = SourceMessage::find()->where([ "category" => $translationCategoryAnswerField])->one())
            {
                $option->title = Yii::t($translationCategoryAnswerField, $sourceMessageElearningQuestionAnswerField->message);
            } else {
                $option->title = "translation not present in source message";
            }
           

            $translationCategoryAnswerHelp = SourceMessage::getTranslationCategory( $option->id, "elearning_question", "answer_help" );
            if ($sourceMessageElearningQuestionAnswerHelp = SourceMessage::find()->where([ "category" => $translationCategoryAnswerHelp])->one())
            {
                $option->answer_info = Yii::t($translationCategoryAnswerHelp, $sourceMessageElearningQuestionAnswerHelp->message);
            } else {
                $option->answer_info =  "translation not present in source message";
            }
           
       
        }
        
        
        
        ?>
    
        <div class="elearning-answer-group-container"
             data-field-type="<?= $answerGroup->answer_type; ?>"
             data-group-id="<?= $answerGroup->id; ?>">
             
             <div id="wissenfrage" class="wissen-frage">
             
             
             
             <?= Html::encode(ArrayHelper::getValue($question, 'wissen_frage')); ?>
             
             
             
             
             
             </div>
             <?php if ($hasAnswers) : ?>
             <div class="wissen-frage-under">
             <i class="fas fa-check-square correct-field"></i>
             <?=  Yii::t('app', 'Frage richtig beantwortet')?>
             </div>
             <?php endif; ?>
             
            <?php if (!$hasAnswers) : ?>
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
        	
            <!-- Save answer button -->
            <?php if (Yii::$app->user->can('updateElearningAnswer') && !$hasAnswers) : ?>
            <div class="form-group save-answer-div">
                <?= Html::submitButton(Yii::t("elearning_index", "Abschicken"), 
                    ['class' => 'btn btn-success save-answer-button']) ?>
        	</div><!-- .question-card-answer -->
        	<?php endif; ?>
        	
        	<?php endif; ?>
        </div>
        
        
    <?php
    endforeach; 
endif;
?>
