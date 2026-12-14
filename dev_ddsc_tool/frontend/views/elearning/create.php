<?php

use frontend\assets\ElearningsBackendAsset;

/* @var $this yii\web\View */
/* @var $elearningModel common\models\Elearning */
/* @var $elearningCategories \common\models\ElearningCategory[] */
/* @var $availableCompanies array */

ElearningsBackendAsset::register($this);

$this->title = Yii::t('app', 'Neue Schulung');
?>

<?php echo $this->render('_categoryNav'); ?>

<section id="questionnaire-create" class="questionnaire-container">
    <?php
    echo $this->render("_contentHeader", [
        "title" => $this->title,
        "buttonLabel" => Yii::t('app', 'Schulung speichern'),
        "buttonClass" => "create-questionnaire",
        "linkLabel" => "",
        "linkUrl" => ""
    ]);
    ?>

    <div class="content-form">
        <div class="container">
            <?= $this->render('_form', [
                'elearningModel' => $elearningModel,
                'messageElearningTitleModel' => $messageElearningTitleModel,
                'messageElearningIntroductionModel' => $messageElearningIntroductionModel,
                'messageElearningDetailsModel' => $messageElearningDetailsModel,
                'messageElearningFinishedModel' => $messageElearningFinishedModel,
                'messageElearningEmailTextModel' => $messageElearningEmailTextModel,
                'questions' => [],
                'questionsSub' => [],
                'videos' => [],
                'files' => [],
                'elearningCategories' => $elearningCategories,
                'availableCompanies' => $availableCompanies,
            ]) ?>
        </div><!-- .container -->
    </div><!-- .content-body -->
</section><!-- .elearning-create -->
