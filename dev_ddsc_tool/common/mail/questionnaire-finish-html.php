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
?>
<p>Hallo Beratungs-Team,</p>
<p><?= $salutation; ?> von <?= $company->name; ?> hat die Arbeit an den Fragebögen abgeschlossen und wünscht die Erstellung des Bestandsaufnahmeberichts.</p>
<p></p>