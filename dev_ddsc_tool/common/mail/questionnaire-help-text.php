<?php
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
?>
Sehr geehrter Herr Administrator,
<?= $salutation; ?> stellt für <?= $companyName; ?> zum Fragebogen <?= $questionnaireModel->title ?> folgende Frage:
<?= $helpText; ?>
<?php if (isset($helpphone)) : ?>
Telefonnummer: <?= $helpphone; ?>
<?php endif; ?>