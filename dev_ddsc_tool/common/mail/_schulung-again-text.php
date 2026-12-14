<?php
use common\models\User;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $mailData array */

// Build salutation
$salutationId = ArrayHelper::getValue($mailData, 'salutation');

$salutation = 'Hallo';
if ((int)$salutationId === 2) {
    //$salutation .= 'r Herr';
} elseif ((int)$salutationId === 3) {
    //$salutation .= ' Frau';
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

wie schnell die Zeit vergeht - die Schulung 

<?= $elearningModel->title ?>

<?php
//if ($assignmentModel['due_date']) {
//    $due_date = Yii::$app->formatter->asDate($assignmentModel['due_date']);
//}
?>
steht wieder für Sie bereit. Bitte schließen Sie die Schulung bis zum <?= $due_date; ?>erneut ab.

Hier geht es zur Schulung: <?= $elearningLink ?>

Tip: Wenn Sie Ihr Passwort vergessen haben, nutzen Sie einfach die "Passwort vergessen"-Funktion. Ihr Login-Name ist die Email-Adresse, die auch für diese Erinnerung genutzt wurde.

Viele Grüße und viel Erfolg!

---

<?
$salutation = 'Dear';
if ((int)$salutationId === 2) {
    //$salutation .= 'r Herr';
} elseif ((int)$salutationId === 3) {
    //$salutation .= ' Frau';
}

$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');

$assignmentModel = ArrayHelper::getValue($mailData, 'assignmentModel');
$elearningModel = ArrayHelper::getValue($mailData, 'elearningModel');

/* $elearningLink = Yii::$app->urlManager->createAbsoluteUrl([
    'elearning/'.$elearningModel->id
]); */

$elearningLink ='https://tool.ddsc.de/elearning/'.$elearningModel->id
?>
<?= $salutation; ?>,

how time flies - the training <?= $elearningModel->title ?>

<?php
//if ($assignmentModel['due_date']) {
//    $due_date = Yii::$app->formatter->asDate($assignmentModel['due_date']);
?>
 is available for you again! Please complete the training by <?= $due_date; ?>.

 You'll find the training here: <?= $elearningLink ?>

Hint: in case you forgot your password, you can use the "forgot password" function. Your login name is the email address that we also used for this reminder.

Best regards and good luck!


<?php //}?>
