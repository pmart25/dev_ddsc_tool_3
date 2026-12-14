<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use common\models\ElearningStatistics;
use frontend\models\SourceMessage;
use frontend\models\Message;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $elearning \common\models\Elearning */
/* @var $questions \common\models\ElearningQuestion[] */

// Prepare counter
$i = 1;
$j = 1;



?>



<div class="questions">

<?php 

 


    
    if (isset($questions) && count((array)$questions)) : 
    
        $totalQuestion = count((array)$questions);
        $completeQuestion = 0;
        $completeQuestionPercent = 0;
        $remainingQuestionPercent = 0;
        


        foreach ($questions as $question)
        {
            $translationCategoryTitle = SourceMessage::getTranslationCategory( $question->id, "elearning_question", "title" );
            $question->title = Yii::t( $translationCategoryTitle , $question->title );
            $translationCategoryWissenFrage = SourceMessage::getTranslationCategory( $question->id, "elearning_question", "wissen_frage" );
            $question->wissen_frage = Yii::t( $translationCategoryWissenFrage , $question->wissen_frage );
            $isAnswered = true;
            if (isset($questionsSub) && count((array)$questionsSub)){

                foreach ($questionsSub as $questionSub) {

                    $translationCategoryTitle = SourceMessage::getTranslationCategory( $questionSub->id, "elearning_question", "title" );
                    $questionSub->title = Yii::t( $translationCategoryTitle , $questionSub->title );
                    $translationCategoryWissenFrage = SourceMessage::getTranslationCategory( $questionSub->id, "elearning_question", "wissen_frage" );
                    $questionSub->wissen_frage = Yii::t( $translationCategoryWissenFrage , $questionSub->wissen_frage );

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
        
        
        if ($completeQuestion > 0) {
            
            $perQuestionPercentage = 100/$totalQuestion;
            $completeQuestionPercent = $perQuestionPercentage * $completeQuestion;
            
            $completeQuestionPercent = round($completeQuestionPercent);
            $remainingQuestionPercent = 100 - $completeQuestionPercent;
                        
        }else {
            
            $completeQuestionPercent = 0;
            $remainingQuestionPercent = 100;
        }
        
        $module1 = ($completeQuestion > 1)?   Yii::t("elearning_index", "Module" ) : Yii::t("elearning_index", "Modul" )  ;//'Module':'Modul';
        $module2 = ($totalQuestion-$completeQuestion > 1)?  Yii::t("elearning_index", "Module" ) : Yii::t("elearning_index", "Modul" )  ;
        
        $disply = ($completeQuestion == 0)? 'style="display: none;"': '';
        $user_id = Yii::$app->user->id;
        ElearningStatistics::updateUserElearningStatus($user_id, $completeQuestion);
        
?>
        <section class="question-card eLearning-container">
    			<div class="container"  style="max-width: 100%">
                  <h2 class="progress-title"><?= Yii::t("elearning_index", "Ihr Fortschritt" ) ?></h2>
                  <div class="progress">
                    <div class="progress-bar progress-bar-success" <?= $disply ?> role="progressbar" 
                            aria-valuenow="70" aria-valuemin="0" 
                            aria-valuemax="100" style="width:<?= $completeQuestionPercent ?>%">
                            
                      <?= $completeQuestion ?> <?= $module1 ?> <?= Yii::t("elearning_index", "abgeschlossen" ) ?>
                      
                    </div>
                    
                    


                    <div class="progress-bar progress-bar-info" role="progressbar" 
                            aria-valuenow="70" aria-valuemin="0" 
                            aria-valuemax="100" style="width:<?= $remainingQuestionPercent ?>%">
                            
                      <?= $totalQuestion-$completeQuestion ?> <?= $module2 ?> <?= Yii::t("elearning_index", "übrig" ) ?>
                      
                    </div>
                  </div>
                </div>
           </section>

     
<?php endif; ?>




    <?php if (isset($questions) && count((array)$questions)) : ?>
        <?php foreach ($questions as $question) :
        
        $totalQuestion = count((array)$questions);
           // $question = $questi[$q];
            // Build question card classes
            $questionCardClasses = ['question-card'];
            if (Yii::$app->user->can('updateElearningAnswer') && $question->isUserAnswered($elearning->id)) {
                $questionCardClasses[] = 'question-finished e-question-finished';
            }
            
            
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
           
          ?> 
           
           
           <!-- Mainquestion of this schulung --> 
			<?php if ($question->isUserAnswered($elearning->id) && $isAnswered) : ?>
			<section  class="question-card question-finished  e-question-finished eLearning-container"
                     data-question-id="<?= $question->id; ?>">

    
            <!-- Subquestions under this Main question --> 
            <?php if (isset($questionsSub) && count((array)$questionsSub)) : ?>
                <?php foreach ($questionsSub as $questionSub) :?>
                    <?php if (
                                isset($questionSub->main_question) && 
                                $questionSub->main_question == $question->id
                        ):?>
               

                    <?php endif; ?>
                    <?php $j++; ?>
                 <?php endforeach; ?>
            <?php endif; ?>           
            <!-- end Subquestions --> 
            
            </section><!-- .question-card -->
            
            
            
			<?php else :?>
            <section id="eLearning-question-section" class="question-card eLearning-container"
                     data-question-id="<?= $question->id; ?>">
                <div class="elearning-question-card">
                <div class="elearning-question-card-options">
                	<span class="question-card-counter"><span class="vertical-align"><?= $i; ?>.<?= '/'.$totalQuestion; ?></span></span>
                </div>
                </div>
                <header class="container eLearning--section-header elearning-card-header">
                    <div class="question-card-title"><?=
                        Html::decode(ArrayHelper::getValue($question, 'title'));
                        ?></div>


                    <span class="card-option question-answered vertical-align">
                        <span class="fas fa-check" aria-hidden="true"></span>
                    </span>
                </header><!-- .question-card-header -->
	<!-- User Answers form -->
	<?php $form = ActiveForm::begin([ 'id' => 'elearningAnswersForm', 'action' => ['elearning/answers']]); ?>
    <?php
    $random = mt_rand();
    ?>
    <input type="hidden" name="random" class="modalTable-form--random" value="<?= $random ?>" />
    <input type="hidden" name="ElearningId" class="modalTable-form--random" value="<?= $elearning->id; ?>" />
    <input type="hidden" name="QuestionId" class="modalTable-form--random" value="<?= $question->id; ?>" />
    <input type="hidden" name="save" class="modalTable-form--random" value="1" />
    
                <div class="elearning-card-field">
                    <div class="error-container"></div>
                    <?= $this->render('/elearning/_answerFieldUser', [
                        'answerGroups' => $question->elearningAnswerGroups,
                        'question' => $question,
                        'elearningModel' => $elearning,
                        'allQuestionsAnswersFields' => $allQuestionsAnswersFields 
                    ]); ?>

                </div>
  <?php ActiveForm::end(); ?>              
            </section><!-- .question-card -->
            
            
<!-- ------------------------------------------------------------------------------ -->
    
            <!-- Subquestions under this Main question --> 
            <?php if (isset($questionsSub) && count((array)$questionsSub)) : ?>
                <?php foreach ($questionsSub as $questionSub) :?>
                    <?php if (isset($questionSub->main_question) && $questionSub->main_question == $question->id) :?>
               <section class="question-card sub-question-user"
                     	data-question-id="<?= $questionSub->id; ?>">
                     
                <header class="container elearning-card-header">
                    <div class="question-card-title"><?=
                    Html::decode(ArrayHelper::getValue($questionSub, 'title'));
                        ?></div>
                    <span class="card-option question-answered vertical-align">
                        <span class="fas fa-check" aria-hidden="true"></span>
                    </span>
                </header><!-- .question-card-header -->
    <!-- User Answers form -->            
	<?php $form = ActiveForm::begin([ 'id' => 'elearningAnswersForm', 'action' =>  ['elearning/answers']]); ?>
    <?php
    $random = mt_rand();
    ?>
    <input type="hidden" name="random" class="modalTable-form--random" value="<?= $random ?>" />
    <input type="hidden" name="ElearningId" class="modalTable-form--random" value="<?= $elearning->id; ?>" />
    <input type="hidden" name="QuestionId" class="modalTable-form--random" value="<?= $questionSub->id; ?>" />
    <input type="hidden" name="save" class="modalTable-form--random" value="1" />
    
                <div class="elearning-card-field" style="width: calc(100%)">
                    <div class="error-container"></div>
                    <?= $this->render('/elearning/_answerFieldUser', [
                        'answerGroups' => $questionSub->elearningAnswerGroups,
                        'question' => $questionSub,
                        'elearningModel' => $elearning,
                        'allQuestionsAnswersFields' => $allQuestionsAnswersFields 
                    ]); ?>

                </div><!-- .question-card-field -->
  <?php ActiveForm::end(); ?> 

            </section><!-- .question-card -->
            <?php $j++; ?>
                    <?php endif; ?>
                    
                 <?php endforeach; ?>
            <?php endif; ?>           
            <!-- end Subquestions --> 
            
            
            
            
            <?php break; ?>
            <?php endif; ?>
            <?php $i++; $j=1;?>
        <?php endforeach; ?>
    <?php endif; ?>
    
</div>