<?php

use kartik\date\DatePicker;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Questionnaire;
use common\modules\WflSimpleCryptography\WflSimpleCryptography;

/* @var $this yii\web\View */
/* @var $questionnaireModel \common\models\Questionnaire */
/* @var $assignmentModel \common\models\gii\QuestionnairesHasUsers */
/* @var $assignableUsers array */

$this->title = Yii::t('app', 'Zuweisung');

// Used in later reference
$random = mt_rand();

// Define assignment label
if (ArrayHelper::getValue($assignmentModel, 'users') && $assignmentModel->users) {
    // Users first name
    $label = WflSimpleCryptography::decryptData(
        $assignmentModel->users->firstname,
        $assignmentModel->users->cryptographic_key
    );
    
    // Spaaaaaace
    $label .= ' ';
    
    // Users last name
    $label .= WflSimpleCryptography::decryptData(
        $assignmentModel->users->lastname,
        $assignmentModel->users->cryptographic_key
    );
} else {
    $label = Yii::t('app', 'Bitte auswählen');
}
?>
<div class="questionnaire-assign-user modalTable-form">
    <?php $form = ActiveForm::begin(['id' => 'assign-user-form']); ?>

    <p class="assign-info">
        <?php
        switch ($questionnaireModel->getStatus()) :
            case Questionnaire::STATUS_OUTSTANDING:
                $icon = "<span class='assign-status status--outstanding fas fa-minus-square'></span>";
                break;
            case Questionnaire::STATUS_IN_WORK:
                $icon = "<span class='assign-status status--in-work fas fa-clock'></span>";
                break;
            case Questionnaire::STATUS_FINISHED:
                $icon = "<span class='assign-status status--finished fas fa-clipboard-check'></span>";
                break;
            default:
                $icon = "";
        endswitch;
        ?>
        
        <?= $icon; ?>
        <strong class="assign-title"><?= Html::encode($questionnaireModel->title); ?></strong>
    </p>

    <p class="assign-text"><?= Html::encode(Yii::t('app', 'Diese Datenerfassung einem User zuweisen:')); ?></p>

    <div class="select-user">
        <div class="dropdown">
            <button id="dropdown-button-<?= $random; ?>" class="dropdown-toggle form-control"
                    type="button" data-toggle="dropdown" role="button"
                    aria-haspopup="true" aria-expanded="false">
                <span class="dropdown-text"><?= Html::encode($label); ?></span>
            </button>
            
            <?=
            $form->field($assignmentModel, "users_id", [
                "template" => "{input}",
                "options"  => [
                    "class"           => "dropdown-menu",
                    "aria-labelledby" => "dropdown-button-{$random}"
                ]
            ])
                ->radioList(
                    $assignableUsers,
                    [
                        "item" => function ($index, $label, $name, $checkedStatus, $value) {
                            $randomInputId = mt_rand();
                            
                            if ($checkedStatus) {
                                $checked = "checked";
                            } else {
                                $checked = "";
                            }
                            
                            return "<a class='dropdown-item'>
                                    <input type='radio' name='{$name}'
                                        id='dropdown-item-{$randomInputId}' class='dropdown-radio'
                                        value='{$value}' {$checked}/>
                                    
                                    <label for='dropdown-item-{$randomInputId}' class='text'>
                                        {$label}
                                        <span class='dropdown-checked fas fa-check' aria-hidden='true'></span>
                                    </label>
                                </a>";
                        }
                    ]
                );
            ?>
        </div><!-- .dropdown -->
    </div>

    <?= $form->field(
        $assignmentModel,
        'due_date',
        [
            "options" => [
                "class" => "assign-due-date",
            ],
        ]
    )->widget(
        DatePicker::class,
        [
            'model' => $assignmentModel,
            'attribute' => 'due_date',
            'options' => [
                "placeholder" => Yii::t('app', 'Fälligkeitsdatum (im Format {0})', Yii::$app->formatter->asDate('now')),
            ],
        ]
    )->label(false) ?>

    <div class="form-group text-center">
        <?= Html::submitButton(
            Yii::t('app', 'Datenerfassung zuweisen'),
            ['class' => 'btn btn-save']
        ); ?>
    </div>
    
    <?php ActiveForm::end(); ?>
</div><!-- .questionnaire-assign-user -->
