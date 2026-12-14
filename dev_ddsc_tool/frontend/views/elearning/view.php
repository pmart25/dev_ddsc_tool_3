<?php

use frontend\assets\ElearningsBackendAsset;
use frontend\assets\ElearningsUserAsset;
use frontend\models\SourceMessage;


/* @var $this yii\web\View */
/* @var $elearningModel common\models\Elearning */
/* @var $questions \common\models\Question[] */
/* @var $files \common\models\File[] */
/* @var $availableCompanies array */

ElearningsUserAsset::register($this);


$translationCategoryTitle = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "title" );
$translationCategoryIntroduction = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "introduction" );
$translationCategoryDetails = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "details" );

$elearningModel->introduction = Yii::t($translationCategoryIntroduction, $elearningModel->introduction );
$elearningModel->details = Yii::t($translationCategoryDetails, $elearningModel->details );



// Add backend assets for admins
if (Yii::$app->user->can('updateElearning') && !(Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId'))) {
    ElearningsBackendAsset::register($this);
}

$this->title = $elearningModel->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Elearnings'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<?= $this->render('_categoryNav'); ?>

<?= $this->render('_customerView'); ?>

<section id="questionnaire-view" class="questionnaire-container">
    <?php
    echo $this->render("_contentHeader", [
        "title" => $this->title,
        'translationCategoryTitle' => $translationCategoryTitle, 
        "buttonLabel" => "",
        "buttonClass" => "",
        "linkLabel" => "",
        "linkUrl" => ""
    ]);
    ?>
    <article id="eLearning-intro">
    <div id="eLearning--top" class="content-form">
        <div class="container">
            <?php

            
            try {
                echo $this->render('_form', [
                    'elearningModel' => $elearningModel,
                    'questions' => $questions,
                    'questionsSub' => $questionsSub,
                    'elearningCategories' => [],
                    'nextTeilnehmenDate' => $nextTeilnehmenDate,
                    'availableCompanies' => $availableCompanies,
                ]);
            } catch (Exception $exception) {
                Yii::error($exception->getMessage());
            }
            ?>
        </div><!-- .container -->
    </div><!-- .content-body -->
    </article>
</section><!-- .elearning-create -->

<?= $this->render('/layouts/_modal', [
    'modalId'    => 'questions-video-modal',
    'modalLabel' => Yii::t('app', 'Video'),
    'modalSize' => 'video',
    'modalContent' => '<div class="vimeo" data-video-index="1" style="margin-top: 20px;">
            <iframe src="https://player.vimeo.com/video/317252947" frameborder="0"
                    webkitallowfullscreen mozallowfullscreen allowfullscreen class="iframe"></iframe>
        </div>'
]); ?>
