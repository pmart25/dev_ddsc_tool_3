<?php
use common\models\User;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $mailData array */


// Build salutation
$salutationId = ArrayHelper::getValue($mailData, 'salutation');

$salutation = 'Sehr geehrte';
if ((int)$salutationId === 2) {
    $salutation .= 'r Herr';
} elseif ((int)$salutationId === 3) {
    $salutation .= ' Frau';
}

$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');

$assignmentModel = ArrayHelper::getValue($mailData, 'assignmentModel');
$questionnaireModel = ArrayHelper::getValue($mailData, 'questionnaireModel');

// Build invitation by
$bySalutationId = ArrayHelper::getValue($mailData, 'bySalutation');
$invitationBy = '';
if ((int)$bySalutationId === 2) {
    $invitationBy .= 'Ihr Kollege ';
} elseif ((int)$bySalutationId === 3) {
    $invitationBy .= 'Ihre Kollegin ';
}

$invitationBy .= ArrayHelper::getValue(User::SALUTATIONS, $bySalutationId) . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byFirstname') . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byLastname') . ' ';


$questionnairesLink = Yii::$app->urlManager->createAbsoluteUrl(['questionnaires/'.$questionnaireModel->id]);
?>
<?= $salutation; ?>,
Ihnen wurde folgender Fragebogen zur Bearbeitung zugewiesen:
<?= Html::a($questionnaireModel->title, $questionnairesLink); ?>

 --- 
<?
// Build salutation
$salutationId = ArrayHelper::getValue($mailData, 'salutation');

$salutation = 'Dear ';
if ((int)$salutationId === 2) {
    $salutation .= ' Mr.';
} elseif ((int)$salutationId === 3) {
    $salutation .= ' Ms.';
}

$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');

$assignmentModel = ArrayHelper::getValue($mailData, 'assignmentModel');
$questionnaireModel = ArrayHelper::getValue($mailData, 'questionnaireModel');

// Build invitation by
$bySalutationId = ArrayHelper::getValue($mailData, 'bySalutation');
$invitationBy = '';
if ((int)$bySalutationId === 2) {
    $invitationBy .= 'Ihr Kollege ';
} elseif ((int)$bySalutationId === 3) {
    $invitationBy .= 'Ihre Kollegin ';
}

$invitationBy .= ArrayHelper::getValue(User::SALUTATIONS, $bySalutationId) . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byFirstname') . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byLastname') . ' ';

$questionnairesLink = Yii::$app->urlManager->createAbsoluteUrl([
    'questionnaires/'.$questionnaireModel->id
]);
?>
<?= $salutation; ?>,
the following questionnaire has been assigned to you: 
<?= Html::a($questionnaireModel->title, $questionnairesLink); ?>


