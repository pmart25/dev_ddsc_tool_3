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

$company = ArrayHelper::getValue($mailData, 'company');
?>
Hallo Beratungs-Team,
<?= $salutation; ?> möchte gerne, dass wir für die <?= $company->name; ?>
 eine Reihe Mitarbeiter anlegen und hat die angehängte Liste bereitgestellt.
