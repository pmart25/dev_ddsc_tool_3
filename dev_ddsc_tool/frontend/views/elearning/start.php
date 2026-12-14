<?php

use frontend\assets\ElearningsBackendAsset;
use frontend\assets\ElearningsUserAsset;
use common\models\ElearningQuestion;
use frontend\models\SourceMessage;
use frontend\models\Message;

/* @var $this yii\web\View */
/* @var $elearningModel common\models\Elearning */
/* @var $questions \common\models\Question[] */
/* @var $files \common\models\File[] */

ElearningsUserAsset::register($this);

// Add backend assets for admins
if (Yii::$app->user->can('updateElearning') && !(Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId'))) {
    ElearningsBackendAsset::register($this);
}


$translationCategoryTitle = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "title" );
$this->title = Yii::t( $translationCategoryTitle , $elearningModel->title);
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
                    <?php

                    
                    try {
                        echo $this->render('/elearningquestions/_questionsAnswers', [
                            'elearning' => $elearningModel,
                            'questions' => $questions,
                            'questionsSub' => $questionsSub,
                            'allQuestionsAnswersFields' => $allQuestionsAnswersFields 
                        ]);
                     

                       
                    } catch (Exception $exception) {
                        Yii::error($exception->getMessage());
                    }
                    ?>
                </div><!-- #questions-container -->
        </div><!-- .container -->
    </div><!-- .content-body -->
    </article>
</section><!-- .elearning-create -->