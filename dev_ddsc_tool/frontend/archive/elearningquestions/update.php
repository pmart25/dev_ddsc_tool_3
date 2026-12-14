<?php

use yii\helpers\Html;
use frontend\assets\ElearningsBackendAsset;

/* @var $this yii\web\View */
/* @var $questionModel common\models\Question */
/* @var $answerGroupModel common\models\AnswerGroup */
/* @var $answerTypes array */
/* @var $questionnairesArray array */
/* @var $questionsArray array|\common\models\Question[] */
/* @var $visibilityRules array|\common\models\QuestionVisibilityRule[] */

ElearningsBackendAsset::register($this);

$this->title = Yii::t('app', 'Update Question: {nameAttribute}', [
    'nameAttribute' => $questionModel->title,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Questions'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $questionModel->title, 'url' => ['view', 'id' => $questionModel->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>

<section id="questionnaire-create" class="questionnaire-container">
<div class="content-form">
<div class="container">
<div class="question-update">

    <?= $this->render('_form', [
        'questionModel' => $questionModel,
        'answerGroupModel' => $answerGroupModel,
        'answerTypes' => $answerTypes,
        'elearningModel'=>$elearningModel,
        'mainQuestionsArray' => $mainQuestionsArray,
        'questionsArray' => $questionsArray,
        'visibilityRules' => $visibilityRules
    ]) ?>

</div>
</div><!-- .question-create -->
</div><!-- .question-create -->
</section><!-- .elearning-create -->
