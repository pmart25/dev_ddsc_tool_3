<?php

use frontend\assets\ElearningsBackendAsset;

/* @var $this yii\web\View */
/* @var $elearningModel common\models\Elearning */
/* @var $elearningCategories \common\models\ElearningCategory[] */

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
                'questions' => [],
                'videos' => [],
                'files' => [],
                'elearningCategories' => $elearningCategories
            ]) ?>
        </div><!-- .container -->
    </div><!-- .content-body -->
</section><!-- .elearning-create -->
