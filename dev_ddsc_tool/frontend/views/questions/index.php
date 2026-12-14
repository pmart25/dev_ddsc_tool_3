<?php

/* @var $this yii\web\View */
/* @var $questionnaire \common\models\Questionnaire */
/* @var $questions \common\models\Question[] */

echo $this->render('_questions', [
    'questionnaire' => $questionnaire,
    'questions' => $questions
]);
