<?php

use kartik\select2\Select2Asset;
use yii\helpers\Html;
use yii\helpers\Url;
use common\models\File;
use frontend\assets\QuestionnairesBackendAsset;

/* @var $this yii\web\View */
/* @var $questionnaireModel common\models\Questionnaire */
/* @var $questionnaireCategories \common\models\QuestionnaireCategory[] */

QuestionnairesBackendAsset::register($this);
Select2Asset::register($this);

$this->title = Yii::t('app', 'Neue Datenerfassung');
?>

<?php echo $this->render('_categoryNav'); ?>

<div class="row file-video-upload file-template hidden">
    <div class="col col-file">
        <div class="custom-file">
            <?= Html::fileInput(
                'Questionnaire[saveFileTitle][]',
                null,
                [
                    'class' => 'file-upload-select custom-file-input form-control',
                    'accept' => implode(', ', File::getAcceptedMimeTypes(File::QUESTIONNAIRE_FILES)),
                    'disabled' => true
                ]
            ); ?>
            <label class="custom-file-label"><?= Yii::t('app', 'Datei auswählen') ?></label>
            <?= Html::hiddenInput('saveFile[]', null, [ 'class' => 'file-id-input' ]); ?>
        </div><!-- .custom-file -->
    </div><!-- .col -->

    <div class="col col-upload">
        <button type="button" class="btn btn-secondary btn-file-upload" data-target="<?= Url::to([
            'files/create',
            'token' => File::getTokenForScenario(File::QUESTIONNAIRE_FILES)
        ]); ?>" disabled>
            <span class="fas fa-upload" aria-hidden="true"></span>
            <?= Yii::t('app', 'Datei hochladen') ?>
        </button>
    </div><!-- .col -->

    <div class="col col-progress">
        <div class="progress">
            <div class="progress-bar progress-bar-striped"
                 role="progressbar"
                 style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
        </div><!-- .progress -->

        <span class="file-success text-success invisible"><i class="material-icons">done</i></span>

        <a class="btn-file-delete" role="button"><span class="fas fa-trash" aria-hidden="true"></span></a>
    </div><!-- .col -->
</div><!-- .row.file-template -->

<section id="questionnaire-create" class="questionnaire-container">
    <?php
    echo $this->render("_contentHeader", [
        "title" => $this->title,
        "buttonLabel" => Yii::t('app', 'Datenerfassung speichern'),
        "buttonClass" => "create-questionnaire",
        "linkLabel" => "",
        "linkUrl" => ""
    ]);
    ?>

    <div class="content-form">
        <div class="container">
            <?= $this->render('_form', [
                'questionnaireModel' => $questionnaireModel,
                'questions' => [],
                'videos' => [],
                'files' => [],
                'industries' => [],
                'questionnaireCategories' => $questionnaireCategories,
                'questionnaireIndustries' => $questionnaireIndustries
            ]) ?>
        </div><!-- .container -->
    </div><!-- .content-body -->
</section><!-- .questionnaire-create -->
