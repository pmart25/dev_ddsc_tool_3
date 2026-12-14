<?php

use common\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\User */
/* @var $departments array */
/* @var $form yii\widgets\ActiveForm */
/* @var string $action */
/* @var string $userFormTitle */
/* @var string $userFormSave */

// get role value if only one exists
if (isset($assignableRoles) && count((array)$assignableRoles) === 1) {
    reset($assignableRoles);
    $roleKeyName = key($assignableRoles);
    $model->role = $roleKeyName;
}

$fields = ArrayHelper::getValue($model->scenarios(), $model->scenario);


?>

<div class="modalTable-form">
    <?php $form = ActiveForm::begin(['action' => $action]); ?>

    <?php
    $random = mt_rand();


    //translation
    $salutations = User::SALUTATIONS;
    foreach ($salutations as $key => $salutation){

        $salutations[$key] = Yii::t('app', $salutation );

    

    }


    $departments = ArrayHelper::map(User::getDepartments(), 'id', 'name');
    foreach ($departments as $key => $department) 
    {
        $department = Yii::t("app", $department );
        
        $departments[$key] = $department;
    }

    
    ?>
    <input type="hidden" name="random" class="modalTable-form--random" value="<?= $random ?>" />

    <?php if (isset($model->id)) : ?>
        <?= Html::activeHiddenInput($model, 'id'); ?>
    <?php endif; ?>

    <?php if (array_search('salutation', $fields) !== false) : ?>
        <?= $form->field($model, 'salutation')
            ->dropdownList(
                
                $salutations,
                [
                    "id" => "user-salutation-" . $random,
                    'prompt' => Yii::t('app', 'Bitte Anrede auswählen'),
                ]
            ); ?>
    <?php endif; ?>

    <?php if (array_search('firstname', $fields) !== false) : ?>
        <?= $form->field($model, 'firstname')
            ->textInput([
                "id" => "user-firstname-" . $random,
                "class" => "form-control user-firstname",
                "placeholder" => $model->getAttributeLabel('firstname'),
                "autocomplete" => "user-form given-name"
            ]); ?>
    <?php endif; ?>

    <?php if (array_search('lastname', $fields) !== false) : ?>
        <?= $form->field($model, 'lastname')
            ->textInput([
                "id" => "user-lastname-" . $random,
                "class" => "form-control user-lastname",
                "placeholder" => $model->getAttributeLabel('lastname'),
                "autocomplete" => "user-form family-name"
            ]); ?>
    <?php endif; ?>

    <?php if (array_search('email', $fields) !== false) : ?>
        <?= $form->field($model, 'email')
            ->textInput([
                "id" => "user-email-" . $random,
                'maxlength' => 255,
                "placeholder" => $model->getAttributeLabel('email'),
                "autocomplete" => "user-form email"
            ]); ?>
    <?php endif; ?>

    <?php if (array_search('phone', $fields) !== false) : ?>
        <?= $form->field($model, 'phone')
            ->textInput([
                "id" => "user-phone-" . $random,
                'maxlength' => 50,
                "placeholder" => $model->getAttributeLabel('phone'),
                "autocomplete" => "user-form tel tel-national"
            ]); ?>
    <?php endif; ?>

    <?php if (array_search('department_id', $fields) !== false) : ?>
        <?= $form->field($model, 'department_id')
            ->dropdownList(
                $departments,
                [
                    "id" => "user-department-" . $random,
                    //"prompt" => $model->getAttributeLabel('department_id'),
                    "prompt" => Yii::t('app', 'Sonstige Abteilung'),
                ]
            ); ?>
    <?php endif; ?>

    <?php if (array_search('executive', $fields) !== false) : ?>
        <?= $form->field($model, 'executive')
            ->radioList([
                    1 => Yii::t('app', 'Ja'),
                    0 => Yii::t('app', 'Nein'),
            ]); ?>
    <?php endif; ?>

    <?php if ($action == '/users/self-update') : ?>
    <?php if (array_search('newsletter', $fields) !== false) : ?>
        <?php if (isset($moderatorsNewsletter) && count($moderatorsNewsletter) == 1 && array_key_exists(Yii::$app->user->id, $moderatorsNewsletter) ) : ?>
        <div title="Sie können die Einstellungen zum Versand von Emails nicht ändern, weil Sie derzeit der einzige Benutzer mit der Rolle 'Moderator' sind, der diese Emails aktiviert hat.">
		<?= $form->field($model, 'newsletter')
            ->radioList([
                    1 => Yii::t('app', 'Ja'),
                    0 => Yii::t('app', 'Nein'),
            ], [
                'item' => function($index, $label, $name, $checked, $value) {
                return '<label>' . Html::radio($name, $checked, ['value'  => $value, 'disabled'=>'disabled', 'title'=>'Sie können die Einstellungen zum Versand von Emails nicht ändern, weil Sie derzeit der einzige Benutzer mit der Rolle "Moderator" sind, der diese Emails aktiviert hat.']) . $label . '</label>';
                }
                ]); ?>
		</div>
          <?php else : ?>      
          <?= $form->field($model, 'newsletter')
            ->radioList([
                    1 => Yii::t('app', 'Ja'),
                    0 => Yii::t('app', 'Nein'),
            ]); ?>      
          <?php endif; ?>
    <?php endif; ?>
    <?php endif; ?>
    
    
    
    <?php if (isset($model->role) && $model->role == User::ROLE_MODERATOR) : ?>
    <?php if (array_search('newsletter', $fields) !== false) : ?>
    	
    	<?php if (isset($moderatorsNewsletter) && count($moderatorsNewsletter) == 1 && array_key_exists(Yii::$app->user->id, $moderatorsNewsletter) ) : ?>
       <div title="Sie können die Einstellungen zum Versand von Emails nicht ändern, weil Sie derzeit der einzige Benutzer mit der Rolle 'Moderator' sind, der diese Emails aktiviert hat.">
	   <?= $form->field($model, 'newsletter')
            ->radioList([
                    1 => Yii::t('app', 'Ja'),
                    0 => Yii::t('app', 'Nein'),
            ], [
                'item' => function($index, $label, $name, $checked, $value) {
                return '<label>' . Html::radio($name, $checked, ['value'  => $value, 'disabled'=>'disabled', 'title'=>'Sie können die Einstellungen zum Versand von Emails nicht ändern, weil Sie derzeit der einzige Benutzer mit der Rolle "Moderator" sind, der diese Emails aktiviert hat.']) . $label . '</label>';
                }
                ]); ?>
		</div>
          <?php else : ?>      
          <?= $form->field($model, 'newsletter')
            ->radioList([
                    1 => Yii::t('app', 'Ja'),
                    0 => Yii::t('app', 'Nein'),
            ]); ?>      
          <?php endif; ?>
                
    <?php endif; ?>
    <?php endif; ?>



    <?php if (array_search('position', $fields) !== false) : ?>
        <?= $form->field($model, 'position')
            ->textInput([
                "id" => "user-position-" . $random,
                'maxlength' => 100,
                "placeholder" => $model->getAttributeLabel('position'),
                "autocomplete" => "user-form position"
            ]); ?>
    <?php endif; ?>

    <?php if (array_search('password', $fields) !== false) : ?>
        <?= $form->field($model, 'password')
            ->passwordInput([
                "id" => "user-password-" . $random,
                'value' => '',
                'maxlength' => 255,
                "placeholder" => $model->getAttributeLabel('password'),
                "autocomplete" => "off"
            ]); ?>
    <?php endif; ?>

    <?php if (array_search('repeatPassword', $fields) !== false) : ?>
        <?= $form->field($model, 'repeatPassword')
            ->passwordInput([
                "id" => "user-repeatPassword-" . $random,
                "value" => "",
                "maxlength" => 255,
                "placeholder" => $model->getAttributeLabel('repeatPassword'),
                "autocomplete" => "off"
            ]); ?>
    <?php endif; ?>

    <?php if (array_search('role', $fields) !== false) : ?>
        <?php if (isset($assignableRoles) && count((array)$assignableRoles) > 1) : ?>
            <?= $form->field($model, 'role')
                ->dropDownList(
                    $assignableRoles,
                    [
                        "id" => "user-role-" . $random,
                        'prompt' => Yii::t('app', 'Bitte Rolle wählen')
                    ]
                ); ?>

        <?php elseif (isset($assignableRoles) && count((array)$assignableRoles) === 1) : ?>
            <?= Html::activeHiddenInput($model, 'role', [
                "id" => "user-role-" . $random,
            ]); ?>
        <?php endif; ?>
    <?php endif; ?>

    <p class="required-info"><small><?= Yii::t('app', "* sind Pflichtfelder"); ?></small></p>

    <div class="error-container bottom"></div>

    <div class="form-group">
        <?= Html::submitButton($userFormSave, ['class' => 'btn btn-save']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
