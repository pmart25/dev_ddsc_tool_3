<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $elearning \common\models\Elearning */
/* @var $questions \common\models\ElearningQuestion[] */

// Prepare counter
$i = 1;
$j = 1;
?>

<div class="questions">
    <?php if (isset($questions) && count((array)$questions)) : ?>
        <?php foreach ($questions as $question) :
        
        $totalQuestion = count((array)$questions);
           // $question = $questi[$q];
            // Build question card classes
            $questionCardClasses = ['question-card'];
            if (Yii::$app->user->can('updateElearningAnswer') && $question->isUserAnswered($elearning->id)) {
                $questionCardClasses[] = 'question-finished';
            }

            // Build question card properties
            $questionCardStyle = '';
            
            ?>
			<?php if ($question->isUserAnswered($elearning->id)) : ?>
			<section  class="question-card question-finished eLearning-container"
                     data-question-id="<?= $question->id; ?>"
                     style="<?= $questionCardStyle; ?>">


                <header class="question-card-header">
                    <h3 class="question-card-title"><?=
                        Html::decode(ArrayHelper::getValue($question, 'wissen_frage'));
                        ?></h3>


                    <span class="card-option question-answered vertical-align">
                        <span class="fas fa-check" aria-hidden="true"></span>
                    </span>
                                    	<span class="question-card-counter"><span class="vertical-align"><?= $i; ?>.<?= '/'.$totalQuestion; ?></span></span>
                    
                </header><!-- .question-card-header -->
					
                <div class="elearning-card-field">
                <h3 class="question-card-title"><?=
                        Html::decode(ArrayHelper::getValue($question, 'title'));
                        ?></h3>
                    <div class="error-container"></div>
                    <?= $this->render('/elearning/_answerField', [
                        'answerGroups' => $question->elearningAnswerGroups,
                        'question' => $question
                    ]); ?>

                </div>
            </section><!-- .question-card -->
			<?php else :?>
            <section id="eLearning-question-section" class="<?= implode(' ', $questionCardClasses) ?> eLearning-container"
                     data-question-id="<?= $question->id; ?>"
                     style="<?= $questionCardStyle; ?>">
                <div class="elearning-question-card">
                <div class="elearning-question-card-options">
                	<span class="question-card-counter"><span class="vertical-align"><?= $i; ?>.<?= '/'.$totalQuestion; ?></span></span>
                </div>
                </div>
                <header class="container eLearning--section-header elearning-card-header">
                    <h3 class="question-card-title"><?=
                        Html::decode(ArrayHelper::getValue($question, 'title'));
                        ?></h3>


                    <span class="card-option question-answered vertical-align">
                        <span class="fas fa-check" aria-hidden="true"></span>
                    </span>
                </header><!-- .question-card-header -->

                <div class="elearning-card-field">
                    <div class="error-container"></div>
                    <?= $this->render('/elearning/_answerField', [
                        'answerGroups' => $question->elearningAnswerGroups,
                        'question' => $question
                    ]); ?>

                </div>
            </section><!-- .question-card -->
            
            
<!-- ------------------------------------------------------------------------------ -->
    
            <!-- Subquestions under this Main question --> 
            <?php if (isset($questionsSub) && count((array)$questionsSub)) : ?>
                <?php foreach ($questionsSub as $questionSub) :?>
                    <?php if (isset($questionSub->main_question) && $questionSub->main_question == $question->id) :?>
               <section class="question-card sub-question-user"
                     	data-question-id="<?= $questionSub->id; ?>">
                     
                <header class="elearning-card-header">
                    <div class="question-card-title"><?=
                    Html::decode(ArrayHelper::getValue($questionSub, 'title'));
                        ?></div>
                    <span class="card-option question-answered vertical-align">
                        <span class="fas fa-check" aria-hidden="true"></span>
                    </span>
                </header><!-- .question-card-header -->

                <div class="elearning-card-field" style="width: calc(100%)">
                    <div class="error-container"></div>
                    <?= $this->render('/elearning/_answerField', [
                        'answerGroups' => $questionSub->elearningAnswerGroups,
                        'question' => $questionSub
                    ]); ?>

                </div><!-- .question-card-field -->


            </section><!-- .question-card -->
                    <?php endif; ?>
                    <?php $j++; ?>
                 <?php endforeach; ?>
            <?php endif; ?>           
            <!-- end Subquestions --> 
            
            
            
            
            <?php break; ?>
            <?php endif; ?>
            <?php $i++; $j=1;?>
        <?php endforeach; ?>
    <?php endif; ?>
    
</div>