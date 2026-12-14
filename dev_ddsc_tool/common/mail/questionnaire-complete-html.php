<?php
use yii\helpers\Html;
use yii\helpers\ArrayHelper;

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
<p>Hallo Beratungs-Team,</p>
<p><?= $salutation; ?> von <?= $company->name; ?> hat die Arbeit an dem Fragebogen <?= Html::a($questionnaireModel->title, $questionnaireLink); ?> abgeschlossen. Dadurch ergibt sich eine Aufgabe für das Beratungsteam.</p>
<p></p>