<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>
<div>
	<?php $form = ActiveForm::begin(['action' => 'update-category?id='.$categoryModel->id]); ?>

    <?php
    $random = mt_rand();
    ?>
    <input type="hidden" name="random" value="<?= $random ?>" />
    <input type="hidden" id="idToUpdate" name="idToUpdate" value="<?= $categoryModel->id?>" />
    
    <?= $form->field($categoryModel, 'name')
        ->textInput([
            "id" => "category-name-" . $random,
            "placeholder" => $categoryModel->name,
            "autocomplete" => "",
            'maxlength' => 255,
            'value' => $categoryModel->name,
     ]); ?>

    <div class="error-container bottom"></div>

    <div class="form-group">
        <?= Html::submitButton('Kategorie speichern', ['class' => 'btn btn-save']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
