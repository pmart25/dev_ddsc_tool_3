<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Elearning;
use common\modules\WflSimpleCryptography\WflSimpleCryptography;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $elearningModel \common\models\Elearning */
/* @var $assignmentModel \common\models\gii\ElearningsHasUsers */
/* @var $assignableUsers array */

$this->title = Yii::t('app', 'Zuweisung');

// Used in later reference
$random = mt_rand();
$months = [6,12,18,24];
foreach ($months as $month)
    $repeat_interval[$month] = $month.' Monate';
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
    $label = Yii::t('app', 'Bitte auswählen (Mehrfachauswähl moglich)');
}
?>
<div class="questionnaire-assign-user modalTable-form">
    <?php $form = ActiveForm::begin(['id' => 'assign-user-form']); ?>

    <p class="assign-info">
        <strong class="assign-title"><?= Html::encode($elearningModel->title); ?></strong>
    </p>

      <?=
      $form->field($assignmentModel, "users_id", [
          "template" => "{label}\n{input}",
          'labelOptions' => [ 'class' => 'dropdown-text' ],
            "options"  => [
                'multiple'=>'multiple',
                "aria-labelledby" => "dropdown-button-{$random}"
            ]
        ])
        ->dropDownList($assignableUsers, [
        "multiple"=>"multiple",
        "options" => $assignableUsersSelected,
        "prompt" => Yii::t('app', $label)
        ]) 
        ->label('Bitte auswählen (Mehrfachauswähl moglich)',['class'=>'dropdown-text'])
     ?>

    <?=
    $form->field($assignmentModel, 'due_date', [
        "options" => [
            "class" => "assign-due-date",
        ]
    ])->textInput([
        "placeholder" => Yii::t('app', 'Fälligkeitsdatum (im Format {0})', Yii::$app->formatter->asDate('now')),
		"value" => Yii::t('app', 'Fälligkeitsdatum (im Format {0})', Yii::$app->formatter->asDate('now')),
        "class" => "form-control assign-datepicker"
    ])->label(false);
    ?>
    
    <?= 
    $form->field($assignmentModel, 'repeat_training')
    ->checkbox([
        1 => Yii::t("app", "Wiederkehrende Schulung"),
    ]) ->label(false);
     ?>
            
    <?= 
    $form->field($assignmentModel, 'repeat_interval', [
        "options" => [
            "class" => "assign-due-date",
        ]
    ])->dropDownList($repeat_interval, [
            "prompt" => Yii::t("app", "Schulungsintervall")
    ]) ->label(false);
    ?>
    

    <div class="form-group text-center">
        <?= Html::submitButton(
            Yii::t('app', 'Schulung zuweisen'),
            ['class' => 'btn btn-save']
        ); ?>
    </div>
    
    <?php ActiveForm::end(); ?>
</div><!-- .elearning-assign-user -->
