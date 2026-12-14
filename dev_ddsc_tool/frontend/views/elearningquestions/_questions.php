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
            // Build question card classes
            $questionCardClasses = ['question-card'];

            ?>

            <section class="<?= implode(' ', $questionCardClasses) ?>"
                     data-question-id="<?= $question->id; ?>">
                     
               <div class="elearning-question-card">
               <div class="elearning-question-card-options">
               
               <span class="question-card-counter"><span class="vertical-align"><?= $i; ?>.</span></span>
               <?php if (Yii::$app->user->can('updateQuestion')) : ?>
                        <?= Html::input(
                            'text',
                            null,
                            $question->sort > 0 ? $question->sort : null,
                            [
                                'class' => 'form-control question-card-sort',
                                'placeholder' => Yii::t('app', "Position"),
                                'maxlength' => 7,
                                'data' => [
                                    'question-id'    => ArrayHelper::getValue($question, 'id'),
                                ]
                            ]
                        );
                        ?>
                    <?php endif; ?>
                    <?php if (Yii::$app->user->can('updateQuestion')) : ?>
                        <!-- Edit button -->
                        <?= Html::a(
                            "<span class='fas fa-pencil-alt'></span>",
                            null,
                            [
                                'class' => 'elearning-card-edit card-option',
                                'role'  => 'button',
                                'href'   => Url::toRoute(['elearningquestions/update/', 'id' => ArrayHelper::getValue($question, 'id')]),
                                'data'  => [
                                    'question-id'    => ArrayHelper::getValue($question, 'id'),
                                    'question-index' => $i,
                                    'tooltip'        => 'tooltip'
                                ],
                                'title' => Yii::t('app', 'Frage bearbeiten')
                            ]
                        ); ?><!-- .question-card-edit -->
                    <?php endif; ?>
                    
                    <?php if (Yii::$app->user->can('updateElearningAnswer')) : ?>
                        <!-- Save answer button -->
                        <?= Html::a(
                            '<span class="fas fa-save"></span>',
                            null,
                            [
                                'class'            => 'question-card-answer card-option answer-save',
                                'role'             => 'button',
                                'data' => [
                                    'question-id' => ArrayHelper::getValue($question, 'id'),
                                    'tooltip'      => 'tooltip'
                                ],
                                'title' => Yii::t('app', 'Frage speichern')
                            ]
                        ); ?><!-- .question-card-answer -->
                    <?php endif; ?>

                    <?php if (Yii::$app->user->can('deleteQuestion')) : ?>
                        <!-- Edit button -->
                        <?= Html::a(
                            "<span class='fas fa-trash'></span>",
                            null,
                            [
                                'class' => 'elearning-card-delete card-option',
                                'role'  => 'button',
                                'data'  => [
                                    'toggle' => 'modal',
                                    'target' => '#deleteModal',
                                    'question-id' => ArrayHelper::getValue($question, 'id'),
                                    'label' => Yii::t('app', 'Frage wirklich löschen?'),
                                    'content' => Yii::t('app', 'Die Frage <b>'
                                        . Html::encode(ArrayHelper::getValue($question, 'wissen_frage'))
                                        . '</b> wirklich löschen?'),
                                    'delete-class' => 'question-card-delete',
                                    'tooltip' => 'tooltip'
                                ],
                                'title' => Yii::t('app', 'Frage löschen')
                            ]
                        ); ?><!-- .question-card-delete -->
                    <?php endif; ?>
                    </div>
                </div><!-- .question-card-options -->
                <header class="elearning-card-header">
                    <div class="question-card-title"><?=
                        Html::decode(ArrayHelper::getValue($question, 'title'));
                        ?></div>
                    <span class="card-option question-answered vertical-align">
                        <span class="fas fa-check" aria-hidden="true"></span>
                    </span>
                </header><!-- .question-card-header -->

                <div class="elearning-card-field" style="width: calc(100%)">
                    <div class="error-container"></div>
                    <?= $this->render('/elearning/_answerField', [
                        'answerGroups' => $question->elearningAnswerGroups,
                        'question' => $question
                    ]); ?>

                </div><!-- .question-card-field -->


            </section><!-- .question-card -->
            
            
            <!-- ------------------------------------------------------------------------------ -->
            
           
           
            <!-- Subquestions under this Main question --> 
            <?php if (isset($questionsSub) && count((array)$questionsSub)) : ?>
                <?php foreach ($questionsSub as $questionSub) :?>
                    <?php if (isset($questionSub->main_question) && $questionSub->main_question == $question->id) :?>
               <section class="question-card sub-question-admin"
                     data-question-id="<?= $questionSub->id; ?>">
                     
               <div class="elearning-question-card">
               <div class="elearning-question-card-options">
               
               <span class="question-card-counter"><span class="vertical-align"><?= $i; ?>.<?= $j; ?></span></span>
               <?php if (Yii::$app->user->can('updateQuestion')) : ?>
                        <?= Html::input(
                            'text',
                            null,
                            $questionSub->sort > 0 ? $questionSub->sort : null,
                            [
                                'class' => 'form-control question-card-sort',
                                'placeholder' => Yii::t('app', "Position"),
                                'maxlength' => 7,
                                'data' => [
                                    'question-id'    => ArrayHelper::getValue($questionSub, 'id'),
                                ]
                            ]
                        );
                        ?>
                    <?php endif; ?>
                    <?php if (Yii::$app->user->can('updateQuestion')) : ?>
                        <!-- Edit button -->
                        <?= Html::a(
                            "<span class='fas fa-pencil-alt'></span>",
                            null,
                            [
                                'class' => 'elearning-card-edit card-option',
                                'role'  => 'button',
                                'href'   => Url::toRoute(['elearningquestions/update/', 'id' => ArrayHelper::getValue($questionSub, 'id')]),
                                'data'  => [
                                    'question-id'    => ArrayHelper::getValue($questionSub, 'id'),
                                    'question-index' => $i,
                                    'tooltip'        => 'tooltip'
                                ],
                                'title' => Yii::t('app', 'Frage bearbeiten')
                            ]
                        ); ?><!-- .question-card-edit -->
                    <?php endif; ?>
                    
                    <?php if (Yii::$app->user->can('updateElearningAnswer')) : ?>
                        <!-- Save answer button -->
                        <?= Html::a(
                            '<span class="fas fa-save"></span>',
                            null,
                            [
                                'class'            => 'question-card-answer card-option answer-save',
                                'role'             => 'button',
                                'data' => [
                                    'question-id' => ArrayHelper::getValue($questionSub, 'id'),
                                    'tooltip'      => 'tooltip'
                                ],
                                'title' => Yii::t('app', 'Frage speichern')
                            ]
                        ); ?><!-- .question-card-answer -->
                    <?php endif; ?>

                    <?php if (Yii::$app->user->can('deleteQuestion')) : ?>
                        <!-- Edit button -->
                        <?= Html::a(
                            "<span class='fas fa-trash'></span>",
                            null,
                            [
                                'class' => 'elearning-card-delete card-option',
                                'role'  => 'button',
                                'data'  => [
                                    'toggle' => 'modal',
                                    'target' => '#deleteModal',
                                    'question-id' => ArrayHelper::getValue($questionSub, 'id'),
                                    'label' => Yii::t('app', 'Frage wirklich löschen?'),
                                    'content' => Yii::t('app', 'Die Frage <b>'
                                        . Html::encode(ArrayHelper::getValue($questionSub, 'wissen_frage'))
                                        . '</b> wirklich löschen?'),
                                    'delete-class' => 'question-card-delete',
                                    'tooltip' => 'tooltip'
                                ],
                                'title' => Yii::t('app', 'Frage löschen')
                            ]
                        ); ?><!-- .question-card-delete -->
                    <?php endif; ?>
                    </div>
                </div><!-- .question-card-options -->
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
            <?php $j++; ?>
                    <?php endif; ?>
                    
                 <?php endforeach; ?>
            <?php endif; ?>           
            <!-- end Subquestions -->   
    
                <?php $i++; $j=1;?>
        <?php endforeach; ?>
    <?php endif; ?>
</div>