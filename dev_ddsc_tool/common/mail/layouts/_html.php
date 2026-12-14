<?php
use yii\helpers\Html;
use frontend\assets\MailAsset;
use common\models\Company;
use common\models\gii\CompaniesHasUsers;
use yii\helpers\ArrayHelper;


/* @var $this \yii\web\View view component instance */
/* @var $message \yii\mail\MessageInterface the message being composed */
/* @var $content string main view render result */

$mailAsset = MailAsset::register($this);
$assetUrl = Yii::$app->urlManager->createAbsoluteUrl($mailAsset->baseUrl);
?>
<?php $this->beginPage() ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=<?= Yii::$app->charset ?>" />
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
    <?php $this->beginBody() ?>
    <?= $content ?>
    <?php $this->endBody() ?>

    <p><?= Html::encode(Yii::t('app', 'Viele Grüße / Best Regards')); ?></p>
    <br>
    <p>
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
                echo '<br/><br/>';
                echo ''; 
                echo '<br/>';
                echo 'This email has been generated automatically. For technical reasons it is being sent by our external data protection officer, the Deutsche Datenschutz Consult GmbH. For questions please refer to the person that is responsible for the coordination of data protection matters within our organization. ';

            }
            else
            {
                echo $companyName;
                echo '<br/><br/>';
                echo 'Dies ist eine automatisiert generierte Email. Aus technischen Gründen wird sie von unserem externen Datenschutzbeauftragten, der Deutschen Datenschutz Consult GmbH, versendet. Bei Rückfragen wenden Sie sich bitte an die Person, die in unserer Organisation für die Koordinierung von Datenschutzthemen zuständig ist.'; 
                echo '<br/>';
                echo 'This email has been generated automatically. For technical reasons it is being sent by our external data protection officer, the Deutsche Datenschutz Consult GmbH. For questions please refer to the person that is responsible for the coordination of data protection matters within our organization. ';

            }

        } //.if companyInvitation false
        
        

        if ($companyInvitation == true)
        {
           
            echo '<br>';
            echo '<p><img src="';
            echo $assetUrl; 
            echo '/images/logo-pdf.jpg" alt="Logo" style="width: 150px; height: auto;"></p>';
            echo '<p>';
                
            echo Html::encode(Yii::t('app', 'Deutsche Datenschutz Consult GmbH')); 
            echo '<br/>';
            echo Html::encode(Yii::t('app', 'Stresemannstraße 29')); 
            echo '<br/>';
            echo Html::encode(Yii::t('app', '22769 Hamburg Germany')); 
            echo '<br/>';
            echo Html::encode(Yii::t('app', 'Telefon:')); 
            echo Html::a('+49 40 2286070 0', 'tel:+49 40 2286070 0');
            echo '<br/>';
            echo Html::encode(Yii::t('app', 'Fax: +49 40 2286070 99')); 
            echo '<br/>';
            echo Html::encode(Yii::t('app', 'E-Mail:')); 
            echo Html::mailto(Yii::t('app', 'beratung@ddsc.de')); 
            echo '<br/>';
        
            echo Html::encode(Yii::t('app', 'Web:')); 
            echo Html::a('www.ddsc.de', 'http://www.ddsc.de'); 
            echo '<br/>';
        
            echo Html::encode(Yii::t('app', 'Geschäftsführer: Oliver Siernicki')); 
            echo '<br/>';
            echo Html::encode(Yii::t('app', 'eingetragen beim Amtsgericht Hamburg HRB 151197')); 
            echo '</p>';

        }


        ?>
        
    </p>
</body>
</html>
<?php $this->endPage() ?>
