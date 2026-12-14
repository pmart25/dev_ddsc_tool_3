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
<p>Der Kunde <?= $salutation; ?> (<?= $company->name; ?>) hat einen unterzeichneten Scan des AV-Vertrags hochgeladen. Bitte diesen kurz prüfen!</p>
<p></p>
