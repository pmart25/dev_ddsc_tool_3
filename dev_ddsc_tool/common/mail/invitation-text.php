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

// Build invitation by
$bySalutationId = ArrayHelper::getValue($mailData, 'bySalutation');
$invitationBy = '';
if ((int)$bySalutationId === 2) {
    $invitationBy .= 'Ihr Kollege ';
} elseif ((int)$bySalutationId === 3) {
    $invitationBy .= 'Ihre Kollegin ';
}

$invitationBy .= ArrayHelper::getValue(User::SALUTATIONS, $bySalutationId) . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byFirstname') . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byLastname') . ' ';

$userEmail = ArrayHelper::getValue($mailData, 'email');

if (!empty(ArrayHelper::getValue($mailData, 'companyName'))) {
    $invitationBy .= 'von der Firma ' . ArrayHelper::getValue($mailData, 'companyName') . ' ';
}
?>
<?= $salutation; ?>,
<?= $invitationBy ?>hat gerade einen Account bei dem Datenschutz-Management-Portal der Deutschen Datenschutz Consult GmbH angelegt.
Dies sollte Ihnen bereits angekündigt worden sein - wenn Sie dies nicht bereits erwartet haben, lassen Sie sich das sicherheitshalber 
bitte von dieser Person bestätigen (es ist ja allgemein keine gute Idee, auf einen Link in einer Email zu klicken, die man nicht erwartet hat).
Sie können dann folgenden Link benutzen, um Ihren Account zu aktivieren:
<?= Html::a($registrationLink, $registrationLink); ?>
Dieser Link ist gültig bis: <?= $expireDate; ?>. Nach Ihrer Registrierung können Sie sich mit der 
Email-Adresse <?= $userEmail; ?> unter folgendem Link beim Portal anmelden:
<?= Html::a('https://portal.ddsc.de', 'https://portal.ddsc.de'); ?>

---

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

Hello <?= $salutation; ?>,
your colleague <?= $invitationBy ?>just created an account for you at the data protection management portal of the Deutsche Datenschutz Consult GmbH.
This should have been already announced to you. If you didn’t expect this, please refer to this person for reassurance (as it is generally not a good idea to click on a link in an unexpected email).
You can then use the following link to activate your account:
<?= Html::a($registrationLink, $registrationLink); ?>
This link will be valid until <?= $expireDate; ?>. After completing the registration, you will be able to log in to our portal with your email address <?= $userEmail; ?> at the following site:
<?= Html::a('https://portal.ddsc.de', 'https://portal.ddsc.de'); ?>