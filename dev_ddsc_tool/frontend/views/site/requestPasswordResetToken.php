<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \frontend\models\PasswordResetRequestForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = Yii::t('app', 'Passwort zurücksetzen');
$this->params['breadcrumbs'][] = $this->title;
?>
<section id="site-request-password-reset" class="site-login">

    <h3><?= Yii::t("login", "Tragen Sie Ihre E-Mail-Adresse ein:"); ?></h3>

    <?php $form = ActiveForm::begin(['id' => 'request-password-reset-form']); ?>

        <?= $form->field($model, 'email', [
                "options" => [
                    "class" => "field--email"
                ]
            ])
            ->textInput([
                'autofocus' => true,
                "placeholder" => Yii::t("login", "E-Mail Adresse")
            ])
            ->label(Yii::t("login", "E-Mail Adresse")); ?>

        <div class="form-group">
            <?= Html::submitButton(
                Yii::t("login", "Passwort zurücksetzen"),
                ['class' => 'btn btn-primary btn-max-width reset-password']
            ); ?>
        </div>

        <div class="form-group">
            <?= Html::a(
                Yii::t("login", "Zurück zum Login"),
                ['site/login'],
                ["class" => "login--link"]
            ); ?>
        </div>

    <?php ActiveForm::end(); ?>
</section>
