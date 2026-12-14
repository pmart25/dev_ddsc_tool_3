<?php

use frontend\assets\ElearningsBackendAsset;
use frontend\assets\ElearningsUserAsset;
use frontend\models\SourceMessage;
use frontend\models\Message;


/* @var $this yii\web\View */
/* @var $elearningModel common\models\Elearning */
/* @var $questions \common\models\Question[] */
/* @var $files \common\models\File[] */

ElearningsUserAsset::register($this);

// Add backend assets for admins
if (Yii::$app->user->can('updateElearning')) {
    ElearningsBackendAsset::register($this);
}

$this->title = $elearningModel->title;
$this->title = Yii::t( "app_db" , $this->title );
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Elearnings'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<?= $this->render('_customerView'); ?>

<section id="questionnaire-view" class="questionnaire-container">
    <?php
    echo $this->render("_contentHeader", [
        "title" => $this->title,
        "buttonLabel" => "",
        "buttonClass" => "",
        "linkLabel" => "",
        "linkUrl" => ""
    ]);
    ?>
    <article id="eLearning-intro">
    <div id="eLearning--top" class="content-form">
        <div class="container">
        
            <!-- List of existing questions -->

    		<div id="questions-container">
    		  <div class="questions">
                <section id="eLearning-question-section" class="question-card eLearning-container"
                         data-question-id="<?= $question->id; ?>">
    
    	<!-- User Answers form -->
    
    
                    <div class="elearning-card-field">
                        <div class="error-container"></div>
                        <?= $this->render('/elearning/_answerFieldWrong', [
                            'answerGroups' => $question->elearningAnswerGroups,
                            'question' => $question,
                            'elearningModel' => $elearningModel,
                            'wrongAnswerGroup' => $wrongAnswerGroup,
                            'selectedIds' => $selectedIds
                        ]); ?>
    
                    </div>
                
                </section><!-- .question-card -->
              </div><!-- #questions-container -->
            </div>
        </div><!-- .container -->
    </div><!-- .content-body -->
    </article>
</section><!-- .elearning-create -->