<?php

use yii\helpers\Html;
use yii\helpers\Url;
use common\models\ElearningCategory;
use common\models\File;
use frontend\assets\ElearningsBackendAsset;

/* @var $this yii\web\View */
/* @var $elearningModel common\models\Elearning */
/* @var $questions \common\models\Question[] */
/* @var $elearningCategories ElearningCategory[] */

ElearningsBackendAsset::register($this);

$this->title = Yii::t('app', 'Schulung bearbeiten');
?>

<?= $this->render('_categoryNav'); ?>

<?= $this->render('_customerView'); ?>

<section id="questionnaire-update" class="questionnaire-container">
    <?= $this->render('_contentHeader', [
        'title' => $this->title,
        'buttonLabel' => Yii::t('app', 'Schulung speichern'),
        'buttonClass' => 'update-questionnaire',
        'linkLabel' => '',
        'linkUrl' => ''
    ]);
    ?>

    <div class="content-form">
        <div class="container">
            <?= $this->render('_form', [
                'elearningModel' => $elearningModel,
                'questions' => $questions,
                'questionsSub' => $questionsSub,
                'elearningCategories' => $elearningCategories
            ]) ?>
        </div><!-- .container -->
    </div><!-- .content-body -->
</section><!-- .elearning-update -->
