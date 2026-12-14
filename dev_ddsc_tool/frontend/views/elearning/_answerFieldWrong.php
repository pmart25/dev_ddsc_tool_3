<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use common\models\ElearningAnswerGroup;
use frontend\models\SourceMessage;
use frontend\models\Message;

/* @var $this yii\web\View */
/* @var $answerGroups ElearningAnswerGroup[] */



if (is_array($answerGroups) && count((array)$answerGroups)) :
    foreach ($answerGroups as $answerGroup) :
        //Extract fields
        
        $answerFields = $answerGroup->elearningAnswerFields;
        $hasAnswers = false;
        if (count($wrongAnswerGroup)) 
        {
            $answerFields = $wrongAnswerGroup;
        }
        $options = [ 'answerFields' => $answerFields, 'wrong' => true, 'showDefaults' => !$hasAnswers, 'selectedIds' => $selectedIds];
        
        
        foreach ($options['answerFields'] as $key => $option) 
        {

            //echo "<br>---before title-----</br>";
            $translationCategoryAnswerField = SourceMessage::getTranslationCategory( $option->id, "elearning_question", "answer_field" );
            $sourceMessageElearningQuestionAnswerField = SourceMessage::find()->where([ "category" => $translationCategoryAnswerField])->one();
            $option->title = Yii::t($translationCategoryAnswerField, $sourceMessageElearningQuestionAnswerField->message);
            //echo "<br>---after-----</br>";

            
            //echo "<br>---before help -----</br>";

            $translationCategoryAnswerHelp = SourceMessage::getTranslationCategory( $option->id, "elearning_question", "answer_help" );
            $sourceMessageElearningQuestionAnswerHelp = SourceMessage::find()->where([ "category" => $translationCategoryAnswerHelp])->one();
            $option->answer_info = Yii::t($translationCategoryAnswerHelp, $sourceMessageElearningQuestionAnswerHelp->message);
            $translationCategoryWissenFrage = SourceMessage::getTranslationCategory( $question->id, "elearning_question", "wissen_frage" );
            $question->wissen_frage = Yii::t( $translationCategoryWissenFrage , $question->wissen_frage );
            //echo "<br>---after-----</br>";

            //echo "<br>---".$key."-----</br>";
        }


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
                    echo $this->render('_checkboxeswrong', $options);
                    break;
            };
            ?>
        	
            <!-- Redo button -->
                <div class="form-group save-answer-div">
                	<?= Html::a(Yii::t('elearning_index', 'Wiederholen'), ['elearning/start', 'id' => $elearningModel->id], ['class' => 'btn btn-success save-answer-button try-again-button']) ?>
            	</div><!-- .Redo button -->
        	
        </div>
              
    <?php
    endforeach; 
endif;
?>
