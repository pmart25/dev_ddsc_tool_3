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
    $emailText = "<p>Sie haben die Schulung erfolgreich abgeschlossen:</p>
    <p>Allgemeine Datenschutz-Schulung</p>";
    
}else{
    
    $emailText = "<p>Sie haben die Schulung erfolgreich abgeschlossen:</p>
    <p>".$elearningModel->title."</p>";
}


?>
<p><?= $salutation; ?>,</p>
<?= $emailText; ?>
<p>---</p>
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
    $emailText = "<p> you have completed the following training:</p>
    <p>General Data Proteccion</p>";
    
}else{
    
    $emailText = "<p> you have completed the following training:</p>
    <p>".$elearningTitleModel->translation."</p>";
}
?>

<p><?= $salutation; ?>,</p>
<?= $emailText; ?>