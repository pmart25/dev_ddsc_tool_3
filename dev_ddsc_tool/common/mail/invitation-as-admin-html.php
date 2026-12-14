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

$salutation = 'Hallo';
if ((int)$salutationId === 2) {
    $salutation .= '';
} elseif ((int)$salutationId === 3) {
    $salutation .= '';
}

$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');

$expireDate = ArrayHelper::getValue($mailData, 'expireDate');

// Build invitation by
$bySalutationId = ArrayHelper::getValue($mailData, 'bySalutation');
$invitationBy = '';
if ((int)$bySalutationId === 2) {
    $invitationBy .= '';
} elseif ((int)$bySalutationId === 3) {
    $invitationBy .= '';
}


$invitationBy .= ArrayHelper::getValue($mailData, 'byFirstname') . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byLastname') . ' ';

$userEmail = ArrayHelper::getValue($mailData, 'email');

if (!empty(ArrayHelper::getValue($mailData, 'companyName'))) {
    $invitationBy .= 'von der Firma ' . ArrayHelper::getValue($mailData, 'companyName') . ' ';
}
?>
<p><?= $salutation; ?>,</p>
<p>für Sie wurde gerade ein Account bei dem Datenschutz-Management-Portal der Deutschen Datenschutz Consult GmbH angelegt.</p>
<p>Dies sollte typischerweise bereits mit Ihnen abgestimmt worden sein. Sollte dies ausnahmsweise einmal nicht der Fall sein, 
stimmen Sie das gerne intern mit der Person ab, die die Koordination von Datenschutzthemen übernimmt. 
Es ist ja allgemein keine gute Idee, auf einen Link in einer Email zu klicken, die man nicht erwartet hat. 
Sie können dann folgenden Link benutzen, um Ihren Account zu aktivieren: </p>
<p><?= Html::a($registrationLink, $registrationLink); ?></p>
<p>Dieser Link ist gültig bis: <?= $expireDate; ?>. Nach Ihrer Registrierung können Sie sich mit der 
Email-Adresse <?= $userEmail; ?> unter folgendem Link beim Portal anmelden:</p>
<p><?= Html::a('https://portal.ddsc.de', 'https://portal.ddsc.de'); ?></p>

<p>---</p>

<?php
$salutationId = ArrayHelper::getValue($mailData, 'salutation');
//for english
$salutation = '';
if ((int)$salutationId === 2) {
    $salutation .= '';
} elseif ((int)$salutationId === 3) {
    $salutation .= '';
}

$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');

$expireDate = ArrayHelper::getValue($mailData, 'expireDate');

// Build invitation by
$bySalutationId = ArrayHelper::getValue($mailData, 'bySalutation');
$invitationBy = '';
if ((int)$bySalutationId === 2) {
    $invitationBy .= '';
} elseif ((int)$bySalutationId === 3) {
    $invitationBy .= '';
}

$invitationBy .= ArrayHelper::getValue($mailData, 'byFirstname') . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byLastname') . ' ';
?>

<p>Hello <?= $salutation; ?>,</p>
<p>an account has been created for you at the data protection management portal of the Deutsche Datenschutz Consult GmbH.</p>
<p>This should have been already announced to you. In case this hasn't happened by way of exception, please refer to the person responsible for coordinating data protection topics in your organization for reassurance. It is generally not a good idea to click on a link in an unexpected email. You can then use the following link to activate your account:</p>
<p>You can then use the following link to activate your account:</p>
<p><?= Html::a($registrationLink, $registrationLink); ?></p>
<p>This link will be valid until <?= $expireDate; ?>. After completing the registration, you will be able to log in to our portal with your email address <?= $userEmail; ?> at the following site:</p>
<p><?= Html::a('https://portal.ddsc.de', 'https://portal.ddsc.de'); ?></p>