<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

/* @var $form yii\widgets\ActiveForm */
/* @var string $action */
/* @var string $userFormTitle */
/* @var string $userFormSave */

$this->registerCss("#help-email, #help-phone { width: inherit; }");
?>
<div>
    <p class="required-info">
        <?=  Yii::t("site_index_moderator", "Bitte wählen Sie den gegengezeichneten Scan des AV-Vertrags, den wir für die Arbeit mit diesem Datenschutz-Management-Portal bereitstellen, aus und laden ihn hier hoch.") ?>
    </p>
	<p class="required-info">
    <?=  Yii::t("site_index_moderator", 'Die Vorlage für den AV-Vertrag finden Sie <a style="color: #007bff;" href="') ?><?=Url::to(['companies/download-pdf'])?>  "> <?=  Yii::t("site_index_moderator", 'hier</a>')?>.

    </p>
    <?php $form = ActiveForm::begin(['action' => $action, 'options' => ['enctype' => 'multipart/form-data']]); ?>

    <?php
    $random = mt_rand();
    ?>
    <input type="hidden" name="random" value="<?= $random ?>" />
    
	<p class="required-info" style="margin-bottom: 1.5rem;"></p>
	<div class="row">
		
        <div class="col-md-10">
            <?= $form->field($modelFile, 'file')->fileInput(['multiple' => true, 'accept' => 'xls/*'])->label(Yii::t('site_index_moderator','Ihre Datei (max. 5 MB)')) ?>
        </div>
    </div>
	<p class="required-info"></p>

    <div class="error-container bottom"></div>
    <div class="row">
        <div class="col-md-8">
            <div class="form-group">
            <?= Html::submitButton($helpFormSave, ['class' => 'btn btn-save']) ?>
        	</div>
        </div>
	</div>     
	   
    

    <?php ActiveForm::end(); ?>
</div>
