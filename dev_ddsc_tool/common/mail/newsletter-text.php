<?php
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $mailData array */

// Build salutation
$salutationId = ArrayHelper::getValue($mailData, 'salutation');

$salutation = 'Hallo';
if ((int)$salutationId === 2) {
    $salutation .= ' ';
} elseif ((int)$salutationId === 3) {
    $salutation .= ' ';
}

$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');


$emailBody = ArrayHelper::getValue($mailData, 'emailBody');


$salutationId = ArrayHelper::getValue($mailData, 'salutation');

$salutationEn = 'Hello';
if ((int)$salutationId === 2) {
    $salutation .= ' ';
} elseif ((int)$salutationId === 3) {
    $salutation .= ' ';
}

$salutationEn  .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutationEn  .= ' ' . ArrayHelper::getValue($mailData, 'lastname');


?>
<?= $salutation; ?>,
<?= $salutationEn; ?>,
<?= $emailBody; ?>

Sie erhalten diese Email, weil Sie einen Moderator-Zugang zum Datenschutz-Management-Portal haben. Wenn Sie nicht mehr über wichtige Entwicklungen im Datenschutz oder Updates unseres Datenschutz-Management-Portals informiert werden möchten, können Sie dies in Ihren Profileinstellungen im Portal (durch Klick auf Ihren Namen oben rechts) ändern.

You receive this email, because you have a moderator access to the data protection management portal. In case you don’t wish to receive further notifications regarding data protection or updates to our data protection management portal, you can disable these notifications in your profile settings from within the portal (by clicking on you name top right).