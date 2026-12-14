<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \frontend\models\ResetPasswordForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = Yii::t('app', 'Passwort zurücksetzen');
$this->params['breadcrumbs'][] = $this->title;
?>
<section id="site-reset-password" class="site-login">
    <h3><?= Yii::t("login", "Bitte geben Sie ihr neues Passwort an:"); ?></h3>
    
    <?php $form = ActiveForm::begin(['id' => 'reset-password-form']); ?>

        <?= $form->field($model, 'password')->passwordInput(['autofocus' => true]) ?>
        <?= $form->field($model, 'repeatPassword')->passwordInput() ?>

        <div class="form-group">
            <?= Html::submitButton(
                Yii::t("login", "Passwort ändern"),
                ['class' => 'btn btn-primary btn-max-width']
            ); ?>
        </div>

    <?php ActiveForm::end(); ?>
</section>
