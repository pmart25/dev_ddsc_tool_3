<?php

use frontend\assets\ModalTablesAsset;

/* @var $this yii\web\View */
/* @var $elearningModel common\models\Elearning */
/* @var $elearningCategories \common\models\ElearningCategory[] */

ModalTablesAsset::register($this);

$this->title = Yii::t('app', 'Moderators Newsletter');
?>

<section id="questionnaire-create" class="questionnaire-container">
<?php
    echo $this->render("_contentHeader", [
        "title" => $this->title,
        "buttonLabel" => "",
        "buttonClass" => "",
        "linkLabel" => "",
        "linkUrl" => ""
    ]);
    ?>
    <div class="content-form">
        <div class="container">
            <?= $this->render('_newsletterForm', [
                'action' => '/ddsc/frontend/web/users/newsletter',
                'moderatorsList' => $moderatorsList,
                'emailSubject' => $emailSubject,
                'emailBody' => $emailBody,
                'userFormTitle' => Yii::t('app', "Bitte senden Sie uns eine E-Mail"),
                'userFormSave' => Yii::t('app', "senden")
            ]) ?>
        </div><!-- .container -->
    </div><!-- .content-body -->
</section><!-- .elearning-create -->