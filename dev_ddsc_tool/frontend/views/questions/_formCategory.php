<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use frontend\assets\QuestionnairesBackendAsset;

/* @var $form yii\widgets\ActiveForm */
/* @var string $action */
/* @var string $FormSave */

QuestionnairesBackendAsset::register($this);
?>
<div>
    <?php $form = ActiveForm::begin(['action' => $action]); ?>

    <?php
    $random = mt_rand();
    ?>
    <input type="hidden" name="random" value="<?= $random ?>" />
    <input type="hidden" id="idToUpdate" name="idToUpdate" value="<?= $categoryId?>" />
    
    <?= $form->field($model, 'name')
        ->textInput([
            "id" => "category-name-" . $random,
            "placeholder" => $categoryName,
            "autocomplete" => "",
            'maxlength' => 255,
     ]); ?>

    <div class="error-container bottom"></div>

    <div class="form-group">
        <?= Html::submitButton($FormSave, ['class' => 'btn btn-save']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
