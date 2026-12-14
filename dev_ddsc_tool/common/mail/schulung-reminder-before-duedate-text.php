<?php
use common\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $mailData array */

// Build salutation



/***
 * 
 
  Betr.: <Schulungsname> - Ihre Teilnahme / Your participation 

Hallo <FIRSTNAME> <LASTNAME>,

wir möchten Sie nur kurz daran erinnern, dass Ihre Teilnahme an der Veranstaltung “<Schulungsname, als Link zur Schulung ausführen>” noch aussteht. Bitte schließen Sie die Schulung bis zum <DUEDATE> ab.

Vielen Dank und viel Erfolg,

Ihr DDSC-Team

Dear <FIRSTNAME> <LASTNAME>,

this is just a quick reminder that you didn’t yet participate in the event “<Schulungsname, als Link zur Schulung ausführen>”. Please complete the training until <DUEDATE>.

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

Für die Schulung:

<?= $elearningModel->title ?>


wir möchten Sie nur kurz daran erinnern, dass Ihre Teilnahme an der Schulung "<?= Html::a($elearningModel->title, $elearningLink); ?>" noch aussteht. 
Bitte schließen Sie die Schulung bis zum <?= $due_date; ?> ab. Vielen Dank und viel Erfolg,

---

<?php

$salutation = 'Dear';
if ((int)$salutationId === 2) {
    //$salutation .= 'r Herr';
} elseif ((int)$salutationId === 3) {
   //$salutation .= ' Frau';
}

$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');


$elearningModel = ArrayHelper::getValue($mailData, 'elearningModel');
$elearningLink = ('https://tool.ddsc.de/elearning/'.$elearningModel->id);
?>
<p><?= $salutation; ?>,</p>

this is just a quick reminder that you didn’t yet participate in the training "<?= Html::a($elearningModel->title, $elearningLink); ?>".
Please complete the training until <?= $due_date; ?>. Many thanks and good luck.



