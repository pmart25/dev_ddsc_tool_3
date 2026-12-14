<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */


use yii\bootstrap\ActiveForm;
use yii\helpers\Html;


$this->title = 'Login';

?>
<section id="site-login" class="site-login">

    <h3><?= Yii::t("login", "Melden Sie sich mit Ihren Userdaten an:"); ?></h3>

    <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

        <?= $form->field(
            $model,
            'username',
            [
                "options" => [
                    "class" => "field--user-name"
                ]
            ]
        )
        ->textInput(['autofocus' => true, "placeholder" => Yii::t("login", "E-Mail Adresse")]); ?>

        <?= $form->field($model, 'password')->passwordInput(
            ["placeholder" => Yii::t("login", "Passwort")]
        ); ?>

        <?= $form->field($model, 'rememberMe')->checkbox(); ?>

        <div class="form-group">
            <?= Html::a(
                Yii::t("login", "Passwort vergessen"),
                ['site/request-password-reset'],
                ["class" => "login--link"]
            ); ?>
        </div>

        <div class="form-group">
            <?= Html::submitButton(
                'Login',
                ['class' => 'btn btn-primary login--button', 'name' => 'login-button']
            ); ?>
        </div>

    <?php ActiveForm::end(); ?>
</section>
