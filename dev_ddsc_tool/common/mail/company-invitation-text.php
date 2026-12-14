<?php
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
} else {
    
    die();
}
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');

$userEmail = ArrayHelper::getValue($mailData, 'email');

$expireDate = ArrayHelper::getValue($mailData, 'expireDate');
?>
<?= $salutation; ?>,

herzlich willkommen bei der Deutschen Datenschutz Consult GmbH! 
Ihr Zugang zu unserem Datenschutzmanagement-Portal wurde gerade angelegt.

Bitte nutzen Sie den folgenden Link, um Ihren Account zu aktivieren:

<?= $registrationLink; ?>

Dieser Link ist gültig bis: <?= $expireDate; ?>. Nach Ihrer Registrierung können Sie sich mit der 
Email-Adresse <?= $userEmail; ?> unter folgendem Link beim Portal anmelden:

https://portal.ddsc.de
