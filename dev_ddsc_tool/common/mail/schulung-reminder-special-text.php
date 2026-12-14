<?php
use common\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use frontend\models\SourceMessage;
use frontend\models\Message;

/* @var $this yii\web\View */
/* @var $mailData array */

// Build salutation
$salutationId = ArrayHelper::getValue($mailData, 'salutation');

$salutation = 'Sehr geehrte';
if ((int)$salutationId === 2) {
    $salutation .= ' ';
} elseif ((int)$salutationId === 3) {
    $salutation .= ' ';
}

$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');

//$assignmentModel = ArrayHelper::getValue($mailData, 'assignmentModel');
$elearningModel = ArrayHelper::getValue($mailData, 'elearningModel');

/* $elearningLink = Yii::$app->urlManager->createAbsoluteUrl([
    'elearning/'.$elearningModel->id
]); */

$elearningLink ='https://tool.ddsc.de/elearning/'.$elearningModel->id;
?>
<?= $salutation; ?>,

Für die Schulung:

<?= $elearningModel->title ?>

<?php

?>


aufgrund eines ärgerlichen Fehlers in unserem System haben Sie keine Email-Erinnerung an die Datenschutz-Schulung erhalten, die Ihnen zugewiesen wurde. Das haben wir nun behoben. Wir bitten Sie, zeitnah an der Schulung unter 
<?= Html::a($elearningModel->title, $elearningLink); ?> teilzunehmen.
Sollten Sie das Passwort für Ihren Zugang vergessen haben, können Sie die “Passwort vergessen” Funktion nutzen, um sich einen Link zum Zurücksetzen zuschicken zu lassen.
Sollten Sie Ihren Benutzer-Zugang noch nicht aktiviert haben, wenden Sie sich bitte an die Person, die in Ihrer Organisation für die Koordination der Datenschutztätigkeiten zuständig ist. 

---

<?php
$salutation = 'Hello ';
if ((int)$salutationId === 2) {
    $salutation .= ' ';
} elseif ((int)$salutationId === 3) {
    $salutation .= ' ';
}

$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');

$translationCategoryTitle = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "title" );
$elearningTitleEn = SourceMessage::find()->where([ 'category' => $translationCategoryTitle ])->one();
$elearningTitleModel = Message::find()->where([ 'id' => $elearningTitleEn->id ])->one();

?>

<p><?= $salutation; ?>,</p>

due to an annoying bug in our system you haven't received email reminders for the data protection training that has been assigned to you. We fixed this now and kindly ask you to timely take part in the training under <?= Html::a($elearningTitleModel->translation, $elearningLink); ?> .
In case you have forgotten the password for your account, you can use the link “Passwort vergessen” under the login form to have the system send a link to your email address that allows you to reset it.
In case you did not activate your account yet, please contact the person that is responsible for coordinating data protection topics within your organisation.


