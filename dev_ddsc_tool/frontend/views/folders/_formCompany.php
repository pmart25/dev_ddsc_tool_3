<?php

declare(strict_types=1);

use common\models\Folder;
use yii\helpers\Html;
use yii\web\View;
use yii\widgets\ActiveForm;

/* @var $this View */
/* @var $action string */
/* @var $folder Folder */

?>

<div class="modalTable-form">
    <?php $form = ActiveForm::begin(['action' => $action]); ?>
      
        <div class="error-container"></div>

        <?= $form->field($folder, Folder::FIELD_NAME)->textInput(['class' => 'form-control']) ?>
      
        <div class="form-group text-center">

            <?= Html::submitButton(Yii::t('app', 'Speichern'), ['class' => 'btn btn-save']) ?>

        </div>

    <?php ActiveForm::end(); ?>

</div>
