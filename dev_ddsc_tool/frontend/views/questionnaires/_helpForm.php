<?php

use common\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $form yii\widgets\ActiveForm */
/* @var string $action */
/* @var string $userFormTitle */
/* @var string $userFormSave */

$this->registerCss("#help-email, #help-phone { width: inherit; }");
?>
<div>
	<p class="required-info"><?= Yii::t('app', $helpFormtext); ?></p>
    <?php $form = ActiveForm::begin(['action' => $action]); ?>

    <?php
    $random = mt_rand();
    ?>
    <input type="hidden" name="random" value="<?= $random ?>" />
    <input type="hidden" name="questionnaireID" value="<?= $questionnaireModel->id ?>" />

	<div class="row">
	
        <div class="col-md-12">
            <?= Html::textArea('helpemail',"",['id'=>'help-email', 'rows'=>'5', 'required'=>'required']); ?>
        </div>
    </div>
	<p class="required-info" style="margin-bottom: 1.5rem;"></p>
	<div class="row">
		<div class="col-md-5">
           <?php echo Yii::t('questionnaire' , "Sollen wir zurückrufen?"); ?>
        </div>
        <div class="col-md-7">
            <?= Html::textInput('helpphone',"",['id'=>'help-phone', 'placeholder'=>Yii::t('questionnaire' , "Ihre Nummer (optional)")]); ?>
        </div>
    </div>
	<p class="required-info"></p>

    <div class="error-container bottom"></div>

    <div class="form-group">
        <?= Html::submitButton($helpFormSave, ['class' => 'btn btn-save']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
