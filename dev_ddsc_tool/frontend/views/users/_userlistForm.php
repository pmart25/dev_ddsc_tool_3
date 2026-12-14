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
	<p class="required-info">
    <?php echo Yii::t("app", "Wir können für Sie auch mehrere User auf einmal anlegen.");
          echo " ";
          echo Yii::t("app", "Hierfür würden wir die Namen und Email-Adressen der anzulegenden Mitarbeiter in Tabellenform benötigen."); 
          echo "    ";
          echo Yii::t("app", "Bitte verwenden Sie das Format unserer Vorlage und laden Sie die Datei hier hoch.");
          echo " ";
          echo Yii::t("app",  "Wir werden Ihre Mitarbeiter dann zeitnah für Sie anlegen.");  
          echo " <br><br><b>";
          echo Yii::t("app",  "Wichtig: Bevor Sie die Liste hochladen, stellen Sie bitte sicher, dass die von uns anzulegenden Benutzer wissen, dass sie von uns eine Email mit einem Registrierungslink erhalten!"); 
          echo " </b>";
          echo " ";
          echo Yii::t("app", "Anderfalls könnten die Empfänger unsere Email als mögliches Sicherheitsrisiko einstufen.");
          ?> <br><br>
    <?= Html::a(
        Yii::t('app', 'Unsere Vorlage'),
        null,
        [
            'class' => 'table-actions--button btn btn-success',
            'href' => '/users/download',
        ]
    );
    ?>
    </p>
    <?php $form = ActiveForm::begin(['action' => $action, 'options' => ['enctype' => 'multipart/form-data']]); ?>

    <?php
    $random = mt_rand();
    ?>
    <input type="hidden" name="random" value="<?= $random ?>" />
    
	<p class="required-info" style="margin-bottom: 1.5rem;"></p>
	<div class="row">
		
        <div class="col-md-10">
            <?= $form->field($modelFile, 'file')->fileInput(['multiple' => true, 'accept' => 'xls/*'])->label( Yii::t("app", "Ihre Datei") ) ?>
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
