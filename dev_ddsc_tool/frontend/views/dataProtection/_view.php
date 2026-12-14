<?php

use frontend\assets\QuestionnairesBackendAsset;
use frontend\assets\QuestionnairesUserAsset;

/* @var $this yii\web\View */
/* @var $questionnaireModel common\models\Questionnaire */
/* @var $questions \common\models\Question[] */
/* @var $videos \common\models\gii\QuestionnaireVideos[] */
/* @var $files \common\models\File[] */

QuestionnairesUserAsset::register($this);

// Add backend assets for admins
if (Yii::$app->user->can('updateQuestionnaire')) {
    QuestionnairesBackendAsset::register($this);
}

$this->title = $questionnaireModel->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Questionnaires'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_categoryNav'); ?>

<?= $this->render('_customerView'); ?>
<?php if (Yii::$app->user->id == 21):?>
sadsadsadasdsdasdasdsa
<?php endif;?>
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

    <div class="content-form">
        <div class="container">
            <?php
            try {
                echo $this->render('_form', [
                    'questionnaireModel' => $questionnaireModel,
                    'questions' => $questions,
                    'videos' => $videos,
                    'files' => $files,
                    'questionnaireCategories' => []
                ]);
            } catch (Exception $exception) {
                Yii::error($exception->getMessage());
            }
            ?>
        </div><!-- .container -->
    </div><!-- .content-body -->
</section><!-- .questionnaire-create -->