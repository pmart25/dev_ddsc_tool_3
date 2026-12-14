<?php
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $mailData array */

// Build salutation
$salutationId = ArrayHelper::getValue($mailData, 'salutation');

$salutation = '';

if ((int)$salutationId === 2) {
    $salutation .= 'Herr';
} elseif ((int)$salutationId === 3) {
    $salutation .= 'Frau';
}

$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');

$company = ArrayHelper::getValue($mailData, 'company');
$questionnaireModel = ArrayHelper::getValue($mailData, 'questionnaireModel');
$questionnaireLink = Yii::$app->urlManager->createAbsoluteUrl([
    'questionnaires/'.$questionnaireModel->id
]);
?>
Hallo Beratungs-Team,
<?= $salutation; ?> von <?= $company->name; ?> hat die Arbeit an dem Fragebogen <?= $questionnaireLink; ?> abgeschlossen. Dadurch ergibt sich eine Aufgabe für das Beratungsteam.