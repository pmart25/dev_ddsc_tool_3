<?php
/* @var $label string */
/* @var $buttonText string */
/* @var $attribute string */
/* @var $form yii\widgets\ActiveForm */
/* @var $model \yii\db\ActiveRecord */
/* @var $items array */
?>

<?php $random = mt_rand(); ?>

<label for="dropdown-button-<?= $random; ?>" class="control-label"><?= $label ?></label>

<div class="dropdown">
    <button id="dropdown-button-<?= $random; ?>" class="dropdown-toggle form-control"
            type="button" data-toggle="dropdown" role="button"
            aria-haspopup="true" aria-expanded="false">
        <span class="dropdown-text"><?= $buttonText; ?>
        </span>
    </button>
    
    <?= $form->field($model, $attribute, [
        "template" => "{input}",
        "options"  => [
            "class"           => "dropdown-menu",
            "aria-labelledby" => "dropdown-button-{$random}"
        ]
    ])
        ->radioList(
            $items,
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