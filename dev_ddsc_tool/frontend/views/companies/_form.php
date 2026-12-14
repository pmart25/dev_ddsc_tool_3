<?php

use common\models\User;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\Company */
/* @var $contactPerson common\models\User */
/* @var $industries array */
/* @var $departments array */
/* @var $form yii\widgets\ActiveForm */
/* @var $action string */
/* @var string $companyFormSave */
?>

<div class="modalTable-form">
    <?php $form = ActiveForm::begin(['action' => $action]); ?>
    
    <?php
    $random = mt_rand();
    ?>
    <input type="hidden" name="random" class="modalTable-form--random" value="<?= $random ?>" />
    
    <?php if (isset($model->id)) : ?>
        <?= Html::activeHiddenInput($model, 'id'); ?>
    <?php endif; ?>

    <?= $form->field($model, 'name')
        ->textInput([
            "id" => "company-name-" . $random,
            "placeholder" => $model->getAttributeLabel('name'),
            "autocomplete" => "company-form organization",
            'maxlength' => 255,
        ]); ?>

    <?= $form->field($model, 'industry_id')
        ->dropDownList($industries, [
            "id" => "company-industry-" . $random,
            "prompt" => Yii::t('app', "Bitte Branche wählen"),
            "autocomplete" => "company-form"
        ]) ?>

    <?= $form->field($model, 'street')
        ->textInput([
            "id" => "company-street-" . $random,
            "placeholder" => $model->getAttributeLabel('street'),
            "autocomplete" => "company-form street-address address-line1",
            'maxlength' => 255
        ]) ?>

    <?= $form->field($model, 'street_number')
        ->textInput([
            "id" => "company-street-number-" . $random,
            "placeholder" => $model->getAttributeLabel('street_number'),
            "autocomplete" => "company-form street-address address-line2",
            'maxlength' => 10
        ]) ?>

    <?= $form->field($model, 'zip_code')
        ->textInput([
            "id" => "company-zip-" . $random,
            "placeholder" => $model->getAttributeLabel('zip_code'),
            "autocomplete" => "company-form street-address address-level2 postal-code",
            'maxlength' => 10
        ]) ?>

    <?= $form->field($model, 'city')
        ->textInput([
            "id" => "company-city-" . $random,
            "placeholder" => $model->getAttributeLabel('city'),
            "autocomplete" => "company-form street-address address-level2",
            'maxlength' => 255
        ]) ?>

    <?= $form->field($model, 'phone')
        ->textInput([
            "id" => "company-phone-" . $random,
            "placeholder" => $model->getAttributeLabel('phone'),
            "autocomplete" => "company-form tel",
            'maxlength' => 50
        ]) ?>

    <?= $form->field($model, 'fax')
        ->textInput([
            "id" => "company-fax-" . $random,
            "placeholder" => $model->getAttributeLabel('fax'),
            "autocomplete" => "company-form tel fax",
            'maxlength' => 50
        ]) ?>

    <?= $form->field($model, 'url')
        ->textInput([
            "id" => "company-url-" . $random,
            "placeholder" => $model->getAttributeLabel('url'),
            "autocomplete" => "company-form organization url",
            'maxlength' => 255
        ]) ?>

    <br>
    <h2 class="modalTable-form--title"><?= Yii::t('app', "Hauptansprechpartner für Datenschutz") ?></h2>
    <?= Html::activeHiddenInput($contactPerson, 'id', ['id' => "moderator-id-" . $random]); ?>

    <?= $form->field($contactPerson, 'salutation')
        ->dropdownList(
            User::SALUTATIONS,
            [
                "id" => "user-salutation-" . $random,
                'prompt' => Yii::t('app', 'Bitte Anrede auswählen'),
            ]
        ); ?>

    <?= $form->field($contactPerson, "firstname")
        ->textInput([
            "id" => "moderator-firstname-" . $random,
            "placeholder" => $contactPerson->getAttributeLabel('firstname'),
            "autocomplete" => "moderator-form firstname",
            'maxlength' => 255
        ]) ?>

    <?= $form->field($contactPerson, 'lastname')
        ->textInput([
            "id" => "moderator-lastname-" . $random,
            "placeholder" => $contactPerson->getAttributeLabel('lastname'),
            "autocomplete" => "moderator-form lastname",
            'maxlength' => 255
        ]) ?>

    <?= $form->field($contactPerson, 'phone')
        ->textInput([
            "id" => "moderator-phone-" . $random,
            "placeholder" => $contactPerson->getAttributeLabel('phone'),
            "autocomplete" => "moderator-form phone",
            'maxlength' => 255
        ]) ?>

    <?= $form->field($contactPerson, 'email')
        ->textInput([
            "id" => "moderator-email-" . $random,
            "placeholder" => $contactPerson->getAttributeLabel('email'),
            "autocomplete" => "moderator-form email",
            'maxlength' => 255
        ]) ?>


    <?= $form->field($contactPerson, 'department_id')
        ->dropdownList(
            $departments,
            [
                "id" => "moderator-department-" . $random,
                "prompt" => $contactPerson->getAttributeLabel('department_id'),
            ]
        ); ?>

    <div class="error-container bottom"></div>

    <div class="form-group">
        <?= Html::submitButton($companyFormSave, ['class' => 'btn btn-save']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
