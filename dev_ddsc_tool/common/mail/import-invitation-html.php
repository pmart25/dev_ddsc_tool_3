<?php
use common\models\User;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $mailData array */

$registrationLink = Yii::$app->urlManager->createAbsoluteUrl([
    'site/signup',
    'token' => ArrayHelper::getValue($mailData, 'token')
]);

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

$expireDate = ArrayHelper::getValue($mailData, 'expireDate');


$userEmail = ArrayHelper::getValue($mailData, 'email');
$fileName = ArrayHelper::getValue($mailData, 'fileName');
$fileEmail = ArrayHelper::getValue($mailData, 'fileEmail');

?>
<p><?= $salutation; ?>,</p>
<p><?= $fileName; ?> hat für Sie einen Account bei dem Datenschutz-Management-Portal der Deutschen Datenschutz Consult GmbH angelegt. Für Rückfragen wenden Sie sich gerne an <?= $fileEmail; ?>.</p>
<p>Bitte nutzen Sie den folgenden Link, um Ihren Account zu aktivieren:</p>
<p><?= Html::a($registrationLink, $registrationLink); ?></p>
<p>Dieser Link ist gültig bis: <?= $expireDate; ?>. Nach Ihrer Registrierung können Sie sich mit der 
Email-Adresse <?= $userEmail; ?> unter folgendem Link beim Portal anmelden:</p>
<p><?= Html::a('https://portal.ddsc.de', 'https://portal.ddsc.de'); ?></p>
<?
// Build salutation
$salutationId = ArrayHelper::getValue($mailData, 'salutation');
$salutation = 'Dear';
if ((int)$salutationId === 2) {
    $salutation .= ' Mr. ';
} elseif ((int)$salutationId === 3) {
    $salutation .= ' Ms. ';
}
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');
?>
<p><?= $salutation; ?>,</p>
<p><?= $fileName; ?> created an account for you at the data protection management portal of the Deutsche Datenschutz Consult GmbH. For further information please contact <?= $fileEmail; ?>.</p>
<p>Please use the following link to activate your account:</p>
<p><?= Html::a($registrationLink, $registrationLink); ?></p>
<p>This link is valid until: <?= $expireDate; ?>. After your registration you can log in to the portal with the email address <?= $userEmail; ?> at the following link:</p>
<p><?= Html::a('https://portal.ddsc.de', 'https://portal.ddsc.de'); ?></p>