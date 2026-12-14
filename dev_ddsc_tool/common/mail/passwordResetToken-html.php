<?php
use yii\helpers\Html;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $mailData array */

$resetLink = Yii::$app->urlManager->createAbsoluteUrl([
    'site/reset-password',
    'token' => ArrayHelper::getValue($mailData, 'token')
]);
?>
<p>Hallo <?= Html::encode(ArrayHelper::getValue($mailData, 'firstname')); ?> <?= Html::encode(ArrayHelper::getValue($mailData, 'lastname')); ?>,</p>
<p>klicken Sie bitte auf den folgenden Link oder kopieren Sie ihn in Ihren Browser, um Ihr Passwort zurückzusetzen:</p>
<p><?= Html::a($resetLink, $resetLink); ?></p>
<p>---</p>
<p>Hello <?= Html::encode(ArrayHelper::getValue($mailData, 'firstname')); ?> <?= Html::encode(ArrayHelper::getValue($mailData, 'lastname')); ?>,</p>
<p>please click on the following link or copy-paste it into your browser in order to reset your password:</p>
<p><?= Html::a($resetLink, $resetLink); ?></p>