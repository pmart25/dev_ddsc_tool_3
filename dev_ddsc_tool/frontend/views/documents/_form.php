<?php

declare(strict_types=1);

use common\models\Company;
use common\models\Document;
use common\models\Folder;
use common\models\gii\Industries;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\web\View;
use yii\widgets\ActiveForm;

/* @var $this View */
/* @var $action string */
/* @var $document Document */
/* @var $folders Folder[] */

$document->scenario = Document::SCENARIO_UPDATE;

$this->title = $document->name;

?>

<div class="modalTable-form">

    <?php $form = ActiveForm::begin(['action' => $action]); ?>

        <div class="error-container"></div>

        <?= $form->field($document, Document::FIELD_NAME)->textInput(['class' => 'form-control']) ?>
        <?= $form->field($document, Document::FIELD_FOLDER_ID)->widget(Select2::class, [
            'data' => $folders,
            'options' => [
                'placeholder' => 'Ordner',
            ],
        ]) ?>
        <?= $form->field($document, Document::FIELD_CONTENT)->fileInput(['class' => 'form-control']) ?>
        <?= $form->field($document, Document::FIELD_IS_PUBLISHED)->checkbox(['class' => 'form-control']) ?>

        <?php if ($document->company): ?>
            <label>Unternehmen</label>
            <pre><?= $document->company->name ?></pre>
        <?php elseif ($document->belongs_company_id === 0): ?>
            <label>Branchen</label>
            <?= Html::checkboxList(
                $document->formName() . '[industries][]',
                array_column($document->industries, Industries::FIELD_ID),
                ArrayHelper::map(Company::getIndustries(), Industries::FIELD_ID, Industries::FIELD_NAME),
                ['class' => 'form-control', 'separator' => '<br>']
            ) ?>
        <?php else: ?>
        <?php endif; ?>

        <div class="form-group text-center">

            <?= Html::submitButton(Yii::t('app', 'Speichern'), ['class' => 'btn btn-save']) ?>

        </div>

    <?php ActiveForm::end(); ?>

</div>
