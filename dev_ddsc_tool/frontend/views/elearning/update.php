<?php

use yii\helpers\Html;
use yii\helpers\Url;
use common\models\ElearningCategory;
use common\models\File;
use frontend\assets\ElearningsBackendAsset;
use frontend\models\SourceMessage;

$translationCategoryTitle = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "title" );
/* @var $this yii\web\View */
/* @var $elearningModel common\models\Elearning */
/* @var $questions \common\models\Question[] */
/* @var $elearningCategories ElearningCategory[] */
/* @var $availableCompanies array */

ElearningsBackendAsset::register($this);






$this->title = Yii::t('app', 'Schulung bearbeiten');
?>

<?= $this->render('_categoryNav'); ?>

<section id="questionnaire-update" class="questionnaire-container">
    <?= $this->render('_contentHeader', [
        'title' => $this->title,
        'translationCategoryTitle' => $translationCategoryTitle, 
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
                'messageElearningTitleModel' => $messageElearningTitleModel,
                'messageElearningIntroductionModel' => $messageElearningIntroductionModel,
                'messageElearningDetailsModel' => $messageElearningDetailsModel,
                'messageElearningFinishedModel' => $messageElearningFinishedModel,
                'messageElearningEmailTextModel' => $messageElearningEmailTextModel,
                'questions' => $questions,
                'questionsSub' => $questionsSub,
                'elearningCategories' => $elearningCategories,
                'availableCompanies' => $availableCompanies,
            ]) ?>
        </div><!-- .container -->
    </div><!-- .content-body -->
</section><!-- .elearning-update -->
