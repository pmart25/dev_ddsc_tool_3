<?php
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
    $salutation .= 'r Herr';
} elseif ((int)$salutationId === 3) {
    $salutation .= ' Frau';
}

$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');

$elearningModel =  ArrayHelper::getValue($mailData, 'elearningModel');


if (!$elearningModel) 
{
    $emailText = "Allgemeine Datenschutz-Schulung";
}else{
    
    $emailText = $elearningModel->title;
}


?>
<?= $salutation; ?>,
Sie haben die Schulung erfolgreich abgeschlossen:
<?= $emailText; ?>

---
<?php
// Build salutation
$salutationId = ArrayHelper::getValue($mailData, 'salutation');

$salutation = 'Dear ';
if ((int)$salutationId === 2) {
    $salutation .= ' Mr. ';
} elseif ((int)$salutationId === 3) {
    $salutation .= ' Ms. ';
}

$salutation .= ' ' . ArrayHelper::getValue($mailData, 'firstname');
$salutation .= ' ' . ArrayHelper::getValue($mailData, 'lastname');

//get title in englisch

$translationCategoryTitle = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "title" );
$elearningTitleEn = SourceMessage::find()->where([ 'category' => $translationCategoryTitle ])->one();
$elearningTitleModel = Message::find()->where([ 'id' => $elearningTitleEn->id ])->one();

if (!$elearningTitleModel) 
{
    $emailText = "General Data Proteccion";
    
}else{
    
    $emailText = $elearningTitleModel->translation;
}
?>
<?= $salutation; ?>,
you have completed the following training:
<?= $emailText; ?>



