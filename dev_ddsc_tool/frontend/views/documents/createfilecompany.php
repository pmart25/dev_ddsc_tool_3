<?php

declare(strict_types=1);

use common\models\Company;
use common\models\Document;
use common\models\gii\Industries;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;
use yii\widgets\ActiveForm;

/* @var $this View */
/* @var $folderId int */
/* @var $companies Company[] */

$document = new Document();
?>

<div class="container">
    <div class="row">
        <div class="col-auto">

            <?php $form = ActiveForm::begin(['action' => Url::to(['documents/createfilecompany', 'folder' => $folderId,  'company_id' => $companyId])]); ?>

            <div class="error-container"></div>

            <?= $form->field($document, Document::FIELD_CONTENT)->fileInput(['class' => 'form-control']) ?>
            <?= $form->field($document, Document::FIELD_IS_PUBLISHED)->checkbox(['class' => 'form-control']) ?>
         

            <?php
            
            if (\Yii::$app->user->can('superadmin') && \Yii::$app->user->can('admin'))
             { // case  admins
               
                /*
               $form->field($document, Document::FIELD_COMPANY_ID)->widget(Select2::class, [
                'data' => ArrayHelper::map($companies, 'id', 'name'),
                'pluginOptions' => [
                    'minimumResultsForSearch' => -1,
                ],
                'options' => [
                    'placeholder' => 'Unternehmen',
                ],
              ]); 
              */
             }
              
            ?> 

          

            <div class="form-group text-center">

                <?= Html::submitButton(Yii::t('app', 'Speichern'), ['class' => 'btn btn-save']) ?>

            </div>

            <?php ActiveForm::end(); ?>

        </div>
    </div>
</div>
