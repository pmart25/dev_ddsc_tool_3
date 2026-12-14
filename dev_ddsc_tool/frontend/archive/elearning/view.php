<?php

use frontend\assets\ElearningsBackendAsset;
use frontend\assets\ElearningsUserAsset;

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
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Elearnings'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_categoryNav'); ?>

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
            <?php
            try {
                echo $this->render('_form', [
                    'elearningModel' => $elearningModel,
                    'questions' => $questions,
                    'questionsSub' => $questionsSub,
                    'elearningCategories' => []
                ]);
            } catch (Exception $exception) {
                Yii::error($exception->getMessage());
            }
            ?>
        </div><!-- .container -->
    </div><!-- .content-body -->
    </article>
</section><!-- .elearning-create -->