<?php
// @codingStandardsIgnoreFile
use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use common\models\ElearningAnswerGroup;
use common\models\ElearningAnswerField;
use dosamigos\ckeditor\CKEditor;

/* @var $this yii\web\View */
/* @var $questionModel common\models\Question */
/* @var $answerGroupModel common\models\ElearningAnswerGroup */
/* @var $answerTypes array */
/* @var $form yii\widgets\ActiveForm */
/* @var $questionnairesArray array */
/* @var $questionsArray array|\common\models\Question[] */
/* @var $visibilityRules array|\common\models\QuestionVisibilityRule[] */

$currentAnswerType = $answerGroupModel->answer_type;
$multiFieldsAnswerTypes = ElearningAnswerGroup::ANSWER_TYPE_WITH_MULTIPLE_FIELDS;
$canHaveMultiFields = in_array($currentAnswerType, $multiFieldsAnswerTypes);

// Classes for answer fields and text field options
$answerFieldsClasses = 'answer-fields ';
$textFieldOptionsClass = 'text-field-options';

// Check if current answer type can have multiple fields
if ($canHaveMultiFields) {
    $answerFieldsClasses .= ' active';
} else {
    $textFieldOptionsClass .= ' active';
}
?>

<script>
    wfl.questionsArray = <?= json_encode(ArrayHelper::map($questionsArray, 'id', 'answerGroups.0.answerFields')) ?>;
</script>
<div class="field-template field-option hidden">
    <?php $answerFieldRandom = mt_rand(); ?>
    <div class="form-group">
        <?= Html::label(
            Yii::t('app', "Option"),
            "template-answer-field-$answerFieldRandom"
        ); ?>
        <?= Html::textInput(
            "answerFields[create][__new__]",
            null,
            [
                "id" => "template-answer-field-$answerFieldRandom",
                "class" => "form-control answer-field",
                "disabled" => true
            ]
        ); ?>
    </div>
    
        <div class="user-upload-select form-group">
        <?php $random = mt_rand(); ?>
        <label class="control-label"><?= Yii::t('app', "Antworten"); ?></label>

        <div class="dropdown">
            <button id="dropdown-button-<?= $random; ?>" class="dropdown-toggle form-control"
                    type="button" data-toggle="dropdown" role="button"
                    aria-haspopup="true" aria-expanded="false">
                <span class="dropdown-text"><?= Yii::t('app', 'Bitte auswählen'); ?></span>
            </button>

            <?= Html::radioList(
                'answerStatus[__new__]',
                null,
                ElearningAnswerField::getSelectableUserUpload(),
                [
                    "class" => "dropdown-menu",
                    "item" => function ($index, $label, $name, $checkedStatus, $value) {
                        $random = mt_rand();
                        if ($checkedStatus) {
                            $checked = "checked";
                        } else {
                            $checked = "";
                        }

                        return "<a class='dropdown-item'>
                                            <input type='radio' name='$name'
                                                   id='dropdown-item-$random' class='dropdown-radio'
                                                   value='$value' $checked/>
                                            
                                            <label for='dropdown-item-$random' class='text'>
                                                $label
                                                <span class='dropdown-checked fas fa-check' aria-hidden='true'></span>
                                            </label>
                                        </a>";
                    }
                ]
            ); ?>
        </div><!-- .dropdown -->
    </div>

    <div class="user-upload-help form-group">
        <label class="control-label" for="<?= "answerHelp[__new__]"; ?>"><?= Yii::t('app', "Antworten Hilfe");
            ?></label>
        <?= Html::textInput(
            "answerHelp[__new__]",
            null,
            [
                'class' => 'form-control user-upload-help-text',
                'id' => "answerHelp[__new__]"
            ]
        ); ?>
    </div>




    <span class="answer-delete delete-icon fas fa-trash" aria-hidden="true"></span>

    <div class="selected-child-questionnaires"></div>
</div><!-- .field-template -->

<div id="questionModal" class="elearningForm" tabindex="-1" role="dialog"
     data-backdrop="static"
     aria-labelledby="#questionModal-label">
<div class="question-form">
    <?php $form = ActiveForm::begin(['id' => 'questionForm', 'action' => Url::current() ]); ?>
    <?php
    $random = mt_rand();
    ?>
    
    <input type="hidden" name="random" class="modalTable-form--random" value="<?= $random ?>" />
    <input type="hidden" name="save" class="modalTable-form--random" value="1" />
    <input type="hidden" name="elearningId" class="modalTable-form--random" value="<?= $elearningModel->id; ?>" />

    <!-- question Page Top button -->
	<div class="form-group text-right">
	   <!-- Back to Main Schuluing button -->
        <?= Html::a(Yii::t('app', 'Zur&uuml;ck zu Schulung'), [
            '/elearning/update/'.$elearningModel->id], [
             'class'=>'btn']);?>
             
        <?= Html::submitButton(
            "<span class='fas fa-save' aria-hidden='true'></span> "
            . Yii::t('app', 'Frage speichern'),
            ['class' => 'btn btn-save']
        );
        ?>
    </div>
    
        <?= $this->render('/layouts/_dropdown', [
            "label" => Yii::t("elearningsQuestion", "Hauptfrage"),
            "buttonText" => isset($mainQuestionsArray[$questionModel->main_question])
                ? $mainQuestionsArray[$questionModel->main_question]
                : $questionModel->getAttributeLabel('main_question'),
            "form" => $form,
            "attribute" => "main_question",
            "model" => $questionModel,
            "items" => $mainQuestionsArray
        ]); ?>
            
     <?= $form->field($questionModel, 'title')
         ->widget(CKEditor::className(), 
            [
              'options' => ['rows' => 6],
              'preset' => 'custom',
              'clientOptions' => [
                  'extraPlugins' => 'embed,autoembed,image2,uploadimage,preview',
                  'height' => 500,
                  'image2_alignClasses' => [ 'image-align-left', 'image-align-center', 'image-align-right' ],
                  
                  // Setup content provider. See https://docs.ckeditor.com/ckeditor4/docs/#!/guide/dev_media_embed
                  'embed_provider' => '//ckeditor.iframe.ly/api/oembed?url={url}&callback={callback}',

                  //Here you give the action who will handle the image upload 
                  //'filebrowserUploadUrl' => '/uploads/elearnings',
                  'filebrowserUploadUrl' => Url::to(['/site/upload']),

                  'toolbarGroups' => [
                      ['name' => 'undo'],
                      ['name' => 'basicstyles', 'groups' => ['basicstyles', 'cleanup']],
                      ['name' => 'paragraph', 'groups' => ['list', 'indent', 'blocks', 'align', 'bidi' ]],
                      ['name' => 'styles'],
                      ['name' => 'links', 'groups' => ['Maximize']],
                      ['name' => 'tools', 'groups' => ['links', 'insert']],
                      ['name' => 'document', 'groups'=> [ 'mode', 'document', 'doctools', 'Source' ]]
                  ]

              ]

            ])
            ->label(Yii::t('app', 'Schulung Frage Text')); 

    ?>    

	<?= $form->field($questionModel, 'wissen_frage')
        ->textInput()
        ->label(Yii::t('app', 'Wissen Frage Text'));  ?>
    <div>
        <?php $random = mt_rand(); ?>
        <label class="control-label"><?= Yii::t('app', "Antwortoption"); ?></label>

        <div class="dropdown">
            <button id="dropdown-button-<?= $random; ?>" class="dropdown-toggle form-control"
                    type="button" data-toggle="dropdown" role="button"
                    aria-haspopup="true" aria-expanded="false">
                <?php

                if (isset($answerTypes[$answerGroupModel->answer_type])) {
                    $label = $answerTypes[$answerGroupModel->answer_type];
                } else {
                    $label = Yii::t('app', 'Bitte auswählen');
                }

                ?>
                <span class="dropdown-text"><?= $label; ?></span>
            </button>

            <?= $form->field($answerGroupModel, "answer_type", [
                "template" => "{input}",
                "options" => [
                    "class" => "dropdown-menu",
                    "aria-labelledby" => "dropdown-button-$random"
                ]
            ])
                ->radioList(
                    $answerTypes,
                    [
                        "item" => function ($index, $label, $name, $checkedStatus, $value) {
                            $randomInputId = mt_rand();

                            if ($checkedStatus) {
                                $checked = "checked";
                            } else {
                                $checked = "";
                            }

                            return "<a class='dropdown-item'>
                                <input type='radio' name='$name'
                                       id='dropdown-item-$randomInputId' class='dropdown-radio'
                                       value='$value' $checked/>
                                
                                <label for='dropdown-item-$randomInputId' class='text'>
                                    $label
                                    <span class='dropdown-checked fas fa-check' aria-hidden='true'></span>
                                </label>
                            </a>";
                        }
                    ]
                ); ?>
        </div><!-- .dropdown -->
    </div>

    <!-- .text-field-options -->
    <!-- Field builder for answer types with multiple fields like radio, checkboxes and select field -->
    <div class="<?= $answerFieldsClasses; ?>"
         data-multiple-fields="<?= json_encode($multiFieldsAnswerTypes, true); ?>">

        <?php if ($canHaveMultiFields) : ?>
            <?php foreach ($answerGroupModel->elearningAnswerFields as $answerField) : ?>
                <?php
                $selected = [];
                ?>
                <div class="field-option field-option-<?= $answerField->id; ?>">
                    <div class="form-group">
                        <?= Html::label(
                            Yii::t('app', "Option"),
                            "field-option-condition-$answerField->id"
                        ); ?>
                        <?= Html::textInput(
                            "answerFields[update][{$answerField->id}]",
                            $answerField->title,
                            [
                                "id" => "field-option-condition-$answerField->id",
                                "class" => "form-control answer-field",
                                'data-field-id' => $answerField->id
                            ]
                        ); ?>
                    </div>

                  <div class="user-upload-select form-group">
                        <?php $random = mt_rand(); ?>
                        <label class="control-label"><?= Yii::t('app', "Antworten"); ?></label>

                        <div class="dropdown">
                            <button id="dropdown-button-<?= $random; ?>" class="dropdown-toggle form-control"
                                    type="button" data-toggle="dropdown" role="button"
                                    aria-haspopup="true" aria-expanded="false">
                                <?php
                                if (isset(ElearningAnswerField::getSelectableUserUpload()[$answerField->answer_status])) {
                                    $label = ElearningAnswerField::getSelectableUserUpload()[$answerField->answer_status];
                                } else {
                                    $label = Yii::t('app', 'Bitte auswählen');
                                }
                                ?>
                                <span class="dropdown-text"><?= $label; ?></span>
                            </button>

                            <?= Html::radioList(
                                "answerStatus[{$answerField->id}]",
                                $answerField->answer_status,
                                ElearningAnswerField::getSelectableUserUpload(),
                                [
                                    "class" => "dropdown-menu",
                                    "item" => function ($index, $label, $name, $checkedStatus, $value) {
                                        $random = mt_rand();
                                        if ($checkedStatus) {
                                            $checked = "checked";
                                        } else {
                                            $checked = "";
                                        }

                                        return "<a class='dropdown-item'>
                                            <input type='radio' name='$name'
                                                   id='dropdown-item-$random' class='dropdown-radio'
                                                   value='$value' $checked/>
                                            
                                            <label for='dropdown-item-$random' class='text'>
                                                $label
                                                <span class='dropdown-checked fas fa-check' aria-hidden='true'></span>
                                            </label>
                                        </a>";
                                    }
                                ]
                            ); ?>
                        </div><!-- .dropdown -->
                    </div>
                    
                    <div class="user-upload-help form-group">
                        <label class="control-label" for="<?= "answerHelp[{$answerField->id}]"; ?>"><?= Yii::t('app', "Antworten Hilfe");
                        ?></label>
                        <?= Html::textInput(
                            "answerHelp[{$answerField->id}]",
                            $answerField->answer_info,
                            [
                                'class' => 'form-control user-upload-help-text',
                                'id' => "answerHelp[{$answerField->id}]"
                            ]
                        ); ?>
                    </div>

                    <span class="answer-delete delete-icon fas fa-trash" aria-hidden="true"></span>
                    
                    
                </div><!-- .field-option -->
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="field-options flex-auto">
            <?= Html::button(
                "<span class='fas fa-plus' aria-hidden='true'></span>",
                ['class' => 'btn addField']
            ); ?>
        </div><!-- .field-options -->
    </div><!-- .answer-fields -->

    

    <?php ActiveForm::end(); ?>
</div><!-- .question-form -->
</div>