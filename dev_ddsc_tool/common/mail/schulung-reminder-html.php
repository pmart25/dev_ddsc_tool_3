<?php
use common\models\User;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $mailData array */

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

$assignmentModel = ArrayHelper::getValue($mailData, 'assignmentModel');
$elearningModel = ArrayHelper::getValue($mailData, 'elearningModel');


/* $elearningLink = Yii::$app->urlManager->createAbsoluteUrl([
 'elearning/'.$elearningModel->id
 ]); */

$elearningLink ='https://tool.ddsc.de/elearning/'.$elearningModel->id;
?>
<p><?= $salutation; ?>,</p>
<p>Für die Schulung:</p>
<p><?= Html::a($elearningModel->title, $elearningLink); ?></p>

<?php
if ($assignmentModel['due_date']) {
    $due_date = Yii::$app->formatter->asDate($assignmentModel['due_date']);
    
    $MonthBeforeDueDate =  date('Y-m-d', strtotime('-1 month', strtotime($due_date)));
    
    $MonthBeforeDueDate = Yii::$app->formatter->asDate($MonthBeforeDueDate);
?>


<p>wir haben festgestellt, dass aufgrund eines technischen Fehlers die Erinnerungs-Email 
an wiederkehrende Trainings nicht korrekt versendet wurde. Für Sie war die erneute Teilnahme an der 
allgemeinen Datenschutzschulung bis zum <?= $due_date; ?> vorgesehen, dafür hätten Sie eigentlich 
am <?= $MonthBeforeDueDate; ?> eine Erinnerungs-Email von uns erhalten müssen. 
Wir möchten Sie bitten, die ausgebliebene Erinnerung zu entschuldigen und die allgemeine 
Datenschutzschulung zeitnah abzuschließen.
</p>

<?php }?>
<p></p>