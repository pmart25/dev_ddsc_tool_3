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

$companyName = ArrayHelper::getValue($mailData, 'companyName');
$questionnaireModel = ArrayHelper::getValue($mailData, 'questionnaireModel');
$helpText = ArrayHelper::getValue($mailData, 'helpText');
$helpphone = ArrayHelper::getValue($mailData, 'helpphone');


$questionnairesLink = Yii::$app->urlManager->createAbsoluteUrl([
    'questionnaires/'.$questionnaireModel->id
]);
?>
<p>Sehr geehrter Herr Administrator,</p>
<p><?= $salutation; ?> stellt für <?= $companyName; ?> zum Fragebogen <?= Html::a($questionnaireModel->title, $questionnairesLink); ?> folgende Frage:</p>
<p><?= Html::decode($helpText); ?></p>
<?php if (isset($helpphone)) : ?>
<p>Telefonnummer: <?= Html::decode($helpphone); ?></p>
<?php endif; ?>
<p></p>