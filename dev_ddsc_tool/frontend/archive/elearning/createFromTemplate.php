<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Questionnaire;
use common\modules\WflSimpleCryptography\WflSimpleCryptography;

/* @var $this yii\web\View */
/* @var $questionnaireModel \common\models\Questionnaire */

$this->title = Yii::t('app', 'Fragebogen aus Vorlage erstellen');
?>
<div class="questionnaire-create-from-template modalTable-form">
    <?php $form = ActiveForm::begin(['id' => 'assign-user-form']); ?>
    <div class="error-container"></div>

    <?= $form->field($questionnaireModel, 'title')
        ->textInput([
            'placeholder' => Yii::t('app', 'Neuer Titel'),
            'class' => 'form-control'
        ])->label(false);
    ?>

    <div class="form-group text-center">
        <?= Html::submitButton(
            Yii::t('app', 'Speichern'),
            ['class' => 'btn btn-save']
        ); ?>
    </div><!-- .form-group -->
    
    <?php ActiveForm::end(); ?>
</div><!-- .questionnaire-assign-user -->
