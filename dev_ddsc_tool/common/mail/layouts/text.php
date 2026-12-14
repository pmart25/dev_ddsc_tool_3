<?php

use yii\helpers\Html;
use common\models\Company;

/** @var \yii\web\View $this view component instance */
/** @var \yii\mail\MessageInterface $message the message being composed */
/** @var string $content main view render result */
?>

<?php $this->beginPage(); ?>
<?php $this->beginBody(); ?>
<?= $content ?>

<?php
/* 
Mit freundlichen Grüßen

Deutsche Datenschutz Consult GmbH
Stresemannstraße 29
22769 Hamburg Germany
Telefon: +49 40 2286070 0
Fax: +49 40 2286070 99
E-Mail: beratung@ddsc.de
Web: www.ddsc.de
Geschäftsführer: Oliver Siernicki
eingetragen beim Amtsgericht Hamburg HRB 151197
*/
?>


Viele Grüße / Best regards

<?php
         $companyName = $this->params['companyName'];


         if( isset($this->params['companyInvitation']) ||
             isset($this->params['newsletterModerator'])
         )
         {
             $companyInvitation = true;
         } else {
 
             $companyInvitation = false;
         }
         
         if ($companyInvitation == false)
         {
 
             
             if (empty($companyName) || !isset($companyName)) 
             {
                 
                 echo 'Deutsche Datenschutz Consult GmbH';
                 echo 'Dies ist eine automatisiert generierte Email. Aus technischen Gründen wird sie von unserem externen Datenschutzbeauftragten, der Deutschen Datenschutz Consult GmbH, versendet. Bei Rückfragen wenden Sie sich bitte an die Person, die in unserer Organisation für die Koordinierung von Datenschutzthemen zuständig ist.'; 
                 echo 'This email has been generated automatically. For technical reasons it is being sent by our external data protection officer, the Deutsche Datenschutz Consult GmbH. For questions please refer to the person that is responsible for the coordination of data protection matters within our organization.';
 
             }
             else
             {
                 echo $companyName;
                 echo 'Dies ist eine automatisiert generierte Email. Aus technischen Gründen wird sie von unserem externen Datenschutzbeauftragten, der Deutschen Datenschutz Consult GmbH, versendet. Bei Rückfragen wenden Sie sich bitte an die Person, die in unserer Organisation für die Koordinierung von Datenschutzthemen zuständig ist.'; 
                 echo 'This email has been generated automatically. For technical reasons it is being sent by our external data protection officer, the Deutsche Datenschutz Consult GmbH. For questions please refer to the person that is responsible for the coordination of data protection matters within our organization.';
 
             }
 
         } //.if companyInvitation false
         
         
 
         if ($companyInvitation == true)
         {
            

                 
             echo Html::encode(Yii::t('app', 'Deutsche Datenschutz Consult GmbH')); 
             echo Html::encode(Yii::t('app', 'Stresemannstraße 29')); 
             echo Html::encode(Yii::t('app', '22769 Hamburg Germany')); 
             
             echo Html::encode(Yii::t('app', 'Telefon:')); 
             echo Html::encode( 'tel:+49 40 2286070 0');
             
             echo Html::encode(Yii::t('app', 'Fax: +49 40 2286070 99')); 
             
             echo Html::encode(Yii::t('app', 'E-Mail:')); 
             echo Html::encode( 'beratung@ddsc.de'); 
             
         
             echo Html::encode(Yii::t('app', 'Web:')); 
             echo Html::encode( 'http://www.ddsc.de'); 
            
         
             echo Html::encode(Yii::t('app', 'Geschäftsführer: Oliver Siernicki')); 
             echo Html::encode(Yii::t('app', 'eingetragen beim Amtsgericht Hamburg HRB 151197')); 
            
 
         }
 

        ?>

<?php $this->endBody(); ?>
<?php $this->endPage();