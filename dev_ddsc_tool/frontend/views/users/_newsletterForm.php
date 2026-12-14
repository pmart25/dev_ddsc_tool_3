<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
//use dosamigos\ckeditor\CKEditor;
//use dosamigos\ckeditor\CKEditorInline;


use frontend\assets\ModalTablesAsset;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $industries array */
/* @var $departments array */
/* @var $contactPerson \common\models\User */

ModalTablesAsset::register($this);

$this->title = Yii::t('app', 'Import Users for Companies');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="questionnaire-form">
    <?php $form = ActiveForm::begin([ 'id' => 'questionnaireForm', 'action' => Url::current(), 'options' => ['enctype' => 'multipart/form-data'] ]); ?>
    <?php
    $random = mt_rand();
    ?>
    <input type="hidden" name="random" value="<?= $random ?>" />
    
    <div class="row">
        <div class="form-group col-md-8">
        <label class="control-label" for="subject">E-Mail Betreff *</label>
            <!-- Enter Newsletter Subject -->
            <!-- type, input name, input value, options -->
            <?= Html::input('text', 'newsletter-subject', $emailSubject, ['class' => 'form-control', 'required' => 'required']) ?>
        </div>
    </div>
    
    <div class="row">
        <div class="form-group col-md-12">
        <label class="control-label" for="newsletter-body">Nachrichtentext *</label>
        <!-- Enter Newsletter Body -->
        <?php 
        //echo CKEditor::widget([ 'name' => "newsletter-body", 'id' => 'newsletter-email-body', 'preset' => 'full', 'value' => $emailBody, 'clientOptions' => ['height' => 200], 'class' => 'form-control']);

    /*
        echo froala\froalaeditor\FroalaEditorWidget::widget([
            'name' => "newsletter-body",
            'model' =>  $emailBody,
            'attribute' => 'content',
            'options' => [
                // html attributes
                'id'=>'content'
            ],
            'clientOptions' => [
                'toolbarInline' => false,
                'theme' => 'royal', //optional: dark, red, gray, royal
                'language' => 'en_gb' // optional: ar, bs, cs, da, de, en_ca, en_gb, en_us ...
            ]
        ]);
  */
      echo \yii2jodit\JoditWidget::widget([
        'name' => "newsletter-body",
        'model' => $emailBody,
        'attribute' => 'content',
        'settings' => [
            'hidePoweredByJodit' => 'false'
        ],
    ])
        ?>
        </div>
    </div>

    <div class="row">
        <div class="form-group col-md-12">
            <?= Html::fileInput(
                'files[]',
                null,
                [
                    'multiple' => true,
                ]
            ); ?>
        </div>
    </div>
    
    <div class="row">
    	<div class="form-group col-md-8">
        	<?=  Html::label('Test-Email (E-Mail nur an Testadresse senden): ' . Html::checkbox('send-test', '1', ['false']), null, ['class' => 'inline checkbox']);?>
        </div>
    </div>
    
    <div class="row">
    	<div class="form-group col-md-8">
        	<?=  Html::label('An alle Moderatoren senden: ' . Html::checkbox('send-moderators', '', ['false']), null, ['class' => 'inline checkbox']);?>
        </div>
    </div>
    
    <div class="form-group">
        <?= Html::submitButton($userFormSave, ['class' => 'btn btn-save',
            'data' => [
                'confirm' => 'Möchten Sie diese E-Mail-Nachricht wirklich senden?'
                      ]
            ]) ?>
    </div>
    
    <?php ActiveForm::end(); ?>
</div>
