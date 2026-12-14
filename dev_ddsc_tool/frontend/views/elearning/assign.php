<?php

use common\models\Elearning;
use frontend\assets\ElearningsBackendAsset;
use frontend\models\ElearningAssignmentForm;
use kartik\date\DatePicker;
use yii\helpers\Html;
use yii\web\View;
use yii\widgets\ActiveForm;

/* @var $this View */
/* @var $elearning Elearning */
/* @var $model ElearningAssignmentForm */
/* @var $assignableUsers string[][] */
/* @var $assignedUsers string[][] */

ElearningsBackendAsset::register($this);
$this->registerJs(<<<JS
    $('#multiselect').multiselect({
        search: {
            left: '<input type="text" class="form-control" placeholder="Suchen..." />',
            right: '<input type="text" class="form-control" placeholder="Suchen..." />'
        },
        fireSearch: function(value) {
            return value.length > 0;
        }
    });

    $(document).on('beforeSubmit', 'form', function() {
        $(this).find('[type=submit]').attr('disabled', true).addClass('disabled');
       
    });
JS);

$this->title = Yii::t('app', 'Schulung zuweisen');

?>

<div class="container content mb-3">
    <h1 class="mb-3"><?= Yii::t('app', 'Schulung zuweisen') ?></h1>
    <h2 class="mb-3"><?= $elearning->title ?></h2>
    <div class="row h-100 mb-5">
        <div class="col-12 h-100">
            <?php $form = ActiveForm::begin(['id' => 'assignment-form', 'options' => ['class' => 'h-100 form-horizontal']]); ?>
                <div class="row mb-3" style="height: 750px;">
                    <div class="col-4 h-100">
                        <h3>Nicht zugewiesene Mitarbeiter</h3>
                        <?= Html::listBox(null, null, $assignableUsers, ['id' => 'multiselect', 'class' => 'form-control mt-2', 'style' => 'height: 650px;', 'multiple' => 'multiple']) ?>
                    </div>

                    <div class="col-2 h-100 d-flex flex-column justify-content-center align-items-center">
                        <button type="button" id="multiselect_rightAll" class="btn btn-block"><span class="fa fa-forward"></span></button>
                        <button type="button" id="multiselect_rightSelected" class="btn btn-block"><span class="fa fa-chevron-right"></span></button>
                        <button type="button" id="multiselect_leftSelected" class="btn btn-block"><span class="fa fa-chevron-left"></span></button>
                        <button type="button" id="multiselect_leftAll" class="btn btn-block"><span class="fa fa-backward"></span></button>
                    </div>

                    <div class="col-6 h-100">
                        <h3>Zugewiesene Mitarbeiter</h3>
                        <?= Html::activeListBox($model, 'selectedUsers', $assignedUsers, ['id' => 'multiselect_to', 'class' => 'form-control mt-2', 'style' => 'height: 650px;', 'multiple' => 'multiple']) ?>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-4 align-content-center">
                        <?= $form->field($model, 'dueDate')->widget(
                            DatePicker::class,
                            [
                                'model' => $model,
                                'attribute' => 'dueDate',
                        
                                
                            ]
                        ) ?>
                    </div>
                    <div class="col-4 align-content-center">
                        <?= $form->field($model, 'interval')->dropDownList([0 => 'Einmalig', 6 => '6 Monate', 12 => '12 Monate', 18 => '18 Monate', 24 => '24 Monate']) ?>
                    </div>
                    <div class="col-4 bottom">
                        <label>&nbsp;</label>
                        <?= Html::submitButton('Speichern', ['class' => 'btn btn-block']) ?>
                    </div>
                </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
