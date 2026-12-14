<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use frontend\assets\ModalTablesAsset;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

ModalTablesAsset::register($this);

$this->title = Yii::t('app', $categoryModel->name);
$this->params['breadcrumbs'][] = $this->title;
?>

<section id="questionnaire-update" class="questionnaire-container">
<div class="content-form">
	<div class="container">

    <?= $this->render('_formupdateCategory', [
        'categoryModel' => $categoryModel,
    ]) ?>

	</div>
</div>
</section>