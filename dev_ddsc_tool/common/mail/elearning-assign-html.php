<?php
use common\models\User;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $mailData array */

// Build salutation
$salutationId = ArrayHelper::getValue($mailData, 'salutation');

$salutation = 'Hallo ';
if ((int)$salutationId === 2) {
    $salutation .= '';
} elseif ((int)$salutationId === 3) {
    $salutation .= ' ';
}

$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');

$assignmentModel = ArrayHelper::getValue($mailData, 'assignmentModel');
$elearningModel = ArrayHelper::getValue($mailData, 'elearningModel');

// Build invitation by
$bySalutationId = ArrayHelper::getValue($mailData, 'bySalutation');
$invitationBy = '';
if ((int)$bySalutationId === 2) {
    $invitationBy .= ' ';
} elseif ((int)$bySalutationId === 3) {
    $invitationBy .= ' ';
}

//$invitationBy .= ArrayHelper::getValue(User::SALUTATIONS, $bySalutationId) . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byFirstname') . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byLastname') . ' ';

$elearningLink = Yii::$app->urlManager->createAbsoluteUrl([
    'elearning/'.$elearningModel->id
]);
?>
<p><?= $salutation; ?>,</p>
<p><?= $invitationBy ?>hat Ihnen die folgende Schulung zur Bearbeitung zugewiesen:</p>
<p><?= Html::a($elearningModel->title, $elearningLink); ?></p>
<?php
if ($assignmentModel->due_date) {
            $due_date = Yii::$app->formatter->asDate($assignmentModel->due_date);
?>
<p>Bitte schließen Sie diese Schulung bis zum <?= $due_date; ?> ab.</p>
<?php }?>
<p></p>

<p> --- </p>

<?

// Build salutation
$salutationId = ArrayHelper::getValue($mailData, 'salutation');

$salutation = 'Dear';
if ((int)$salutationId === 2) {
    $salutation .= ' ';
} elseif ((int)$salutationId === 3) {
    $salutation .= ' ';
}
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');


?>
<p><?= $invitationBy ?>assigned the following training to you:</p>
<p><?= Html::a($elearningModel->title, $elearningLink); ?></p>
<?php
if ($assignmentModel->due_date) {
            $due_date = Yii::$app->formatter->asDate($assignmentModel->due_date);
?>
<p>Please complete the training until <?= $due_date; ?>.</p>
<?php }?>
<p></p>