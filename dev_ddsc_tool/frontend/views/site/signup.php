<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use common\models\User;

/* @var $this yii\web\View */
/* @var $userModel common\models\User */

$this->title = Yii::t('app', 'Registrierung');

$formVariables = [
    'model' => $userModel,
    'action' => Url::to([ 'signup', 'token' => $userModel->auth_key ]),
    'userFormTitle' => Yii::t('app', "Registrierung"),
    'userFormSave' => Yii::t('app', "Speichern"),
    'departments' => ArrayHelper::map(User::getDepartments(), 'id', 'name')
];

?>
<div class="user-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('/users/_form', $formVariables) ?>
</div>
