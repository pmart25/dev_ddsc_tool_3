<?php
use common\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $mailData array */

// Build salutation
$salutationId = ArrayHelper::getValue($mailData, 'salutation');

$salutation = 'Hello ';
if ((int)$salutationId === 2) {
    $salutation .= '';
} elseif ((int)$salutationId === 3) {
    $salutation .= '';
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

$invitationBy .= ArrayHelper::getValue(User::SALUTATIONS, $bySalutationId) . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byFirstname') . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byLastname') . ' ';

$elearningLink = Yii::$app->urlManager->createAbsoluteUrl([
    'questionnaires/'.$elearningModel->id
]);
?>
<?= $salutation; ?>,
<?= $invitationBy ?>hat Ihnen die folgende Schulung zur Bearbeitung zugewiesen:
<?= Html::a($elearningModel->title, $elearningLink); ?>
<?php
if ($assignmentModel->due_date) {
            $due_date = Yii::$app->formatter->asDate($assignmentModel->due_date);
?>
Bitte schließen Sie diese Schulung bis zum <?= $due_date; ?> ab.
<?php }?>


 --- 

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


$assignmentModel = ArrayHelper::getValue($mailData, 'assignmentModel');
$elearningModel = ArrayHelper::getValue($mailData, 'elearningModel');

// Build invitation by
$bySalutationId = ArrayHelper::getValue($mailData, 'bySalutation');
$invitationBy = '';
if ((int)$bySalutationId === 2) {
    $invitationBy .= ' your colleage ';
} elseif ((int)$bySalutationId === 3) {
    $invitationBy .= ' your colleage ';
}

$invitationBy .= ArrayHelper::getValue(User::SALUTATIONS, $bySalutationId) . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byFirstname') . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byLastname') . ' ';

$elearningLink = Yii::$app->urlManager->createAbsoluteUrl([
    'questionnaires/'.$elearningModel->id
]);


?>
<?= $invitationBy ?>assigned the following training to you:
<?= Html::a($elearningModel->title, $elearningLink); ?>
<?php
if ($assignmentModel->due_date) {
            $due_date = Yii::$app->formatter->asDate($assignmentModel->due_date);
?>
Please complete the training until <?= $due_date; ?>.
<?php }?>
