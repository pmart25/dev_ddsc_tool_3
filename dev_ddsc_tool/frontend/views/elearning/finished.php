<?php

use frontend\assets\ElearningsBackendAsset;
use frontend\assets\ElearningsUserAsset;

/* @var $this yii\web\View */
/* @var $elearningModel common\models\Elearning */
/* @var $questions \common\models\Question[] */
/* @var $files \common\models\File[] */

ElearningsUserAsset::register($this);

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
        "buttonLabel" => "",
        "buttonClass" => "",
        "linkLabel" => "",
        "linkUrl" => ""
    ]);
    ?>
    <article id="eLearning-intro">
    <div id="eLearning--top" class="content-form">
        <div class="container">
            <?= $elearningModel->finished; ?>
        </div><!-- .container -->
    </div><!-- .content-body -->
    </article>
</section><!-- .elearning-create -->