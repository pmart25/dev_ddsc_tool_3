<?php


use frontend\assets\ElearningsBackendAsset;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use yii\widgets\Pjax;
use common\models\Elearning;
use frontend\assets\ElearningsUserAsset;
use frontend\models\SourceMessage;

echo "<p>send test sendSuccessMail </p>";

$elearningModel = Elearning::find()->where([ 'id' => 1])->one();

Elearning::sendSuccessMail($elearningModel);
?>

