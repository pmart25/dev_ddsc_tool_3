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
    $salutation .= ' Herr';
} elseif ((int)$salutationId === 3) {
    $salutation .= ' Frau';
}

$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');

$assignmentModel = ArrayHelper::getValue($mailData, 'assignmentModel');
$questionnaireModel = ArrayHelper::getValue($mailData, 'questionnaireModel');

// Build invitation by
$bySalutationId = ArrayHelper::getValue($mailData, 'bySalutation');
$invitationBy = '';
if ((int)$bySalutationId === 2) {
    $invitationBy .= '';
} elseif ((int)$bySalutationId === 3) {
    $invitationBy .= '';
}

//$invitationBy .= ArrayHelper::getValue(User::SALUTATIONS, $bySalutationId) . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byFirstname') . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byLastname') . ' ';

$questionnairesLink = Yii::$app->urlManager->createAbsoluteUrl(['questionnaires/'.$questionnaireModel->id]);
?>
<p><?= $salutation; ?>,</p>
<p>Ihnen wurde folgender Fragebogen zur Bearbeitung zugewiesen:</p>
<p><?= Html::a($questionnaireModel->title, $questionnairesLink); ?></p>
<p></p>
<p> --- </p>
<?php
// Build salutation
$salutationId = ArrayHelper::getValue($mailData, 'salutation');

$salutation = 'Dear ';
if ((int)$salutationId === 2) {
    $salutation .= 'Mr. ';
} elseif ((int)$salutationId === 3) {
    $salutation .= 'Ms. ';
}

$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');

$assignmentModel = ArrayHelper::getValue($mailData, 'assignmentModel');
$questionnaireModel = ArrayHelper::getValue($mailData, 'questionnaireModel');

// Build invitation by
$bySalutationId = ArrayHelper::getValue($mailData, 'bySalutation');
$invitationBy = '';
if ((int)$bySalutationId === 2) {
    $invitationBy .= 'your  colleage ';
} elseif ((int)$bySalutationId === 3) {
    $invitationBy .= 'your  colleage ';
}

//$invitationBy .= ArrayHelper::getValue(User::SALUTATIONS, $bySalutationId) . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byFirstname') . ' ';
$invitationBy .= ArrayHelper::getValue($mailData, 'byLastname') . ' ';


?>
<p><?= $salutation; ?>,</p>
<p>the following questionnaire has been assigned to you: </p>
<p><?= Html::a($questionnaireModel->title, $questionnairesLink); ?></p>
<p></p>

