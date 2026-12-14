<?php
use common\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $mailData array */

// Build salutation


/***
 * 
 
Betr.: <Schulungsname> - Teilnahme überfällig / participation overdue

Hallo <FIRSTNAME> <LASTNAME>,

leider haben Sie die Veranstaltung “<Schulungsname, als Link zur Schulung ausführen>” noch nicht abgeschlossen. Die Teilnahme war zum <DUEDATE> fällig. Bitte holen Sie das möglichst bald nach!

Vielen Dank und viel Erfolg,

Ihr DDSC-Team

Dear <FIRSTNAME> <LASTNAME>,

unfortunately you haven’t yet completed the event “<Schulungsname, als Link zur Schulung ausführen>”. Your participation was due until <DUEDATE>, please complete the training soon!

Many thanks and good luck,

Your DDSC Team
 * 
 * 
 * 
 * 
 */


$salutationId = ArrayHelper::getValue($mailData, 'salutation');

$salutation = 'Hallo';
if ((int)$salutationId === 2) {
    $salutation .= ' Herr';
} elseif ((int)$salutationId === 3) {
    $salutation .= ' Frau';
}

$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');

$assignmentModel = ArrayHelper::getValue($mailData, 'assignmentModel');
$elearningModel = ArrayHelper::getValue($mailData, 'elearningModel');

$due_date = ArrayHelper::getValue($mailData, 'due_date');

$elearningLink ='https://tool.ddsc.de/elearning/'.$elearningModel->id;
?>
<?= $salutation; ?>,


leider haben Sie die Schulung  "<?= Html::a($elearningModel->title, $elearningLink); ?>"  noch nicht abgeschlossen.
Bitte holen Sie das möglichst bald nach!

Vielen Dank und viel Erfolg!


---

<?
$salutationId = ArrayHelper::getValue($mailData, 'salutation');

$salutation = 'Dear';
if ((int)$salutationId === 2) {
    $salutation .= ' Mr.';
} elseif ((int)$salutationId === 3) {
    $salutation .= ' Ms.';
}

$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');

?>

<?= $salutation; ?>,

this is just a quick reminder that you didn’t yet participate in the training "<?= Html::a($elearningModel->title, $elearningLink); ?>".
Please complete the training until <?= $due_date; ?>. Many thanks and good luck.



