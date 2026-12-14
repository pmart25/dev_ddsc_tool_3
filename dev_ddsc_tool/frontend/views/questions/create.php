<?php

use common\models\Document;

/* @var $this yii\web\View */
/* @var $questionModel common\models\Question */
/* @var $answerGroupModel common\models\AnswerGroup */
/* @var $answerTypes array */
/* @var $questionnairesArray array */
/* @var $questionsArray array|\common\models\Question[] */
/* @var $visibilityRules array|\common\models\QuestionVisibilityRule[] */
/* @var $documents Document[] */

$this->title = Yii::t('app', 'Frage 1');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Questions'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="question-create">

    <?= $this->render('_form_create', [
        'questionModel' => $questionModel,
        'messageQuestionTitleModel' => $messageQuestionTitleModel,
        'messageQuestionInfoTextModel' => $messageQuestionInfoTextModel, 
        'messageQuestionVideoUrlModel' => $messageQuestionVideoUrlModel, 
        'messageAnswerFieldTitleModel'  => $messageAnswerFieldTitleModel,
        'messageAnswerFieldUserUploadInfoModel' => $messageAnswerFieldUserUploadInfoModel,
        'answerGroupModel' => $answerGroupModel,
		'questionsCategories' => $questionsCategories,
        'answerTypes' => $answerTypes,
        'questionnairesArray' => $questionnairesArray,
        'questionsArray' => $questionsArray,
        'visibilityRules' => $visibilityRules,
        'documents' => $documents,
    ]) ?>

</div><!-- .question-create -->
