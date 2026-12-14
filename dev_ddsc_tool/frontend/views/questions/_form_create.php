<?php
// @codingStandardsIgnoreFile
use common\models\AnswerField;
use common\models\AnswerGroup;
use common\models\Document;
use common\models\Question;
use common\models\QuestionVisibilityRule;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $questionModel common\models\Question */
/* @var $answerGroupModel common\models\AnswerGroup */
/* @var $answerTypes array */
/* @var $form yii\widgets\ActiveForm */
/* @var $questionnairesArray array */
/* @var $questionsArray array|Question[] */
/* @var $visibilityRules array|\common\models\QuestionVisibilityRule[] */
/* @var $documents Document[] */

$global_key = 0;

$currentAnswerType = $answerGroupModel->answer_type;
$multiFieldsAnswerTypes = AnswerGroup::ANSWER_TYPE_WITH_MULTIPLE_FIELDS;
$canHaveMultiFields = in_array($currentAnswerType, $multiFieldsAnswerTypes);

// Classes for answer fields and text field options
$answerFieldsClasses = 'answer-fields';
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
    <?php $answerFieldRandom = mt_rand(); 
    ?>
    <div class="form-group">
        <?= Html::label(
            Yii::t("questionnaires", "Bedingung (wenn)"),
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

    <div class="answer-field-questionnaire form-group">
        <?= Html::label(Yii::t("questionnaires", "Regel (dann)")); ?>
        <div class="dropdown">
            <button id="dropdown-button-<?= $answerFieldRandom; ?>"
                    class="dropdown-toggle form-control"
                    type="button" data-toggle="dropdown" role="button"
                    aria-haspopup="true" aria-expanded="false">
                            <span class="dropdown-text">
                            <?php echo Yii::t("questionnaires", "Weitere Fragenkatalog"); ?>
                            </span>
            </button>
            
            <?php echo
            Html::checkboxList(
                'answerFieldQuestionnaires[__new__][]',
                null,
                $questionnairesArray,
                [
                    "class" => "dropdown-menu",
                    "aria-labelledby" => "dropdown-button-$answerFieldRandom",
                    "data" => [
                        "multiple" => "true",
                    ],
                    "item" => function ($index, $label, $name, $checkedStatus, $value) {
                        $randomInputId = mt_rand();

                        return "<a class='dropdown-item'>"
                            . "<input type='checkbox' name='{$name}'"
                            . " id='dropdown-item-{$randomInputId}'"
                            . " class='dropdown-radio add-child-questionnaire-item'"
                            . " value='{$value}' />"
                            . "<label for='dropdown-item-{$randomInputId}' class='text'>"
                            . "<span class='label-text'>{$value} &nbsp;&nbsp;&nbsp; {$label}</span>"
                            . "<span class='dropdown-checked fas fa-check' aria-hidden='true'>"
                            . "</span>"
                            . "</label>"
                            . "</a>";
                    }
                ]
            );
            ?>
        </div><!-- .dropdown -->
    </div><!-- .answer-field-questionnaire -->

    <div class="user-upload-select form-group">
        <?php $random = mt_rand(); ?>
        <label class="control-label"><?= Yii::t("answerfield", "Benutzerupload"); ?></label>

        <div class="dropdown">
            <button id="dropdown-button-<?= $random; ?>" class="dropdown-toggle form-control"
                    type="button" data-toggle="dropdown" role="button"
                    aria-haspopup="true" aria-expanded="false">
                <span class="dropdown-text"><?= Yii::t('answerfield', 'Bitte auswählen'); ?></span>
            </button>

            <?= Html::radioList(
                'userUploadEnabled[__new__]',
                null,
                AnswerField::getSelectableUserUpload(),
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
        <label class="control-label" for="<?= "userUploadInfo[__new__]"; ?>"><?= Yii::t("answerfield", "Benutzerupload Hilfe");
            ?></label>
        <?= Html::textInput(
            "userUploadInfo[__new__]",
            null,
            [
                'class' => 'form-control user-upload-help-text',
                'id' => "userUploadInfo[__new__]"
            ]
        ); ?>
    </div>

    <span class="answer-delete delete-icon fas fa-trash" aria-hidden="true"></span>
    <!-- create translation of answers -->
    <div class="form-group">
        <?= Html::label(
                Yii::t('app', 'Bedingung (wenn) EN'),
                [
                "class" => "control-label",
                ]
            ); ?>



            <?= Html::textInput(
                "Message[create][answerField][__new__]",
                null,
                [
                    "id" => "template-message-answer-field-$answerFieldRandom",
                    "class" => "form-control message-answer-field",
                    
                ]
            ); ?>


    </div>
    <div class="user-upload-help form-group">
            <?= Html::label(
                Yii::t('app', 'Benutzerupload Hilfe EN'),
                "field-group field-message--translation"
            ); ?>



            <?= Html::textInput(
                "Message[create][answerHelp][__new__]",
                null,
                [
                    "id" => "template-message-answer-help-$answerFieldRandom",
                    "class" => "form-control message-user-upload-help-text",
                ]
            ); ?>
    </div>
    <!-- .create translation of answers -->
    <div class="selected-child-questionnaires"></div>
</div><!-- .field-template -->

<div class="visibility-rule visibility-rule-template hidden" data-create="true">
    <div class="form-group visibility-question">
        <?php $templateRandom = mt_rand(); ?>
        <label><?= Yii::t("visibility", "Frage"); ?></label>
        <div class="dropdown">
            <?php
            $options = [];

            foreach ($questionsArray as $question)
            {
                if (empty($options[$question['category']['name']]))
                {
                    $options[$question['category']['name']] = [];
                }

                $options[$question['category']['name']][$question['id']] = '#' . $question['id'] . ' - ' . $question['title'];
            }
            ?>
            <?= Html::dropDownList(
                'questionVisibilityRules[create][__UID__][question_id]',
                null,
                $options,
                [
                    'class' => 'visibility-rule-question',
                    'prompt' => 'Frage wählen',
                ],
            ) ?>
        </div>
    </div><!-- .form-group -->

    <div class="form-group visibility-field">
        <label><?= Yii::t("visibility", "Feld"); ?></label>

        <div class="dropdown">
            <?php $templateRandom = mt_rand(); ?>
            <button id="dropdown-button-<?= $templateRandom; ?>"
                    class="dropdown-toggle form-control"
                    type="button" data-toggle="dropdown" role="button"
                    aria-haspopup="true" aria-expanded="false">
                <span class="dropdown-text"><?= Yii::t("visibility", "Feld"); ?></span>
            </button>
            
            <?php echo
            Html::radioList(
                "questionVisibilityRules[create][__UID__][answer_field_id]",
                null,
                [],
                [
                    "class" => "dropdown-menu options-dropdown",
                    "aria-labelledby" => "dropdown-button-$templateRandom",
                    "item" => function ($index, $label, $name, $checkedStatus, $value) {
                        $randomInputId = mt_rand();
                        
                        return "<a class='dropdown-item'>"
                            . "<input type='radio' name='{$name}'"
                            . " id='dropdown-item-{$randomInputId}' class='dropdown-radio'"
                            . " value='{$value}' />"
                            . "<label for='dropdown-item-{$randomInputId}' class='text'>"
                            . "<span class='label-text'>{$label}</span>"
                            . "<span class='dropdown-checked fas fa-check' aria-hidden='true'>"
                            . "</span>"
                            . "</label>"
                            . "</a>";
                    }
                ]
            );
            ?>
        </div><!-- .dropdown -->
    </div><!-- .form-group -->

    <div class="form-group visibility-status">
        <label><?= Yii::t("visibility", "Status"); ?></label>

        <div class="dropdown">
            <?php $templateRandom = mt_rand(); ?>
            <button id="dropdown-button-<?= $templateRandom; ?>"
                    class="dropdown-toggle form-control"
                    type="button" data-toggle="dropdown" role="button"
                    aria-haspopup="true" aria-expanded="false">
                <span class="dropdown-text"><?= Yii::t("visibility", "Status");?></span>
            </button>
        
            <?php echo
            Html::radioList(
                "questionVisibilityRules[create][__UID__][value]",
                null,
                QuestionVisibilityRule::getPossibleValues(),
                [
                    "class" => "dropdown-menu",
                    "aria-labelledby" => "dropdown-button-$templateRandom",
                    "item" => function ($index, $label, $name, $checkedStatus, $value) {
                        $randomInputId = mt_rand();
                    
                        return "<a class='dropdown-item'>"
                            . "<input type='radio' name='{$name}'"
                            . " id='dropdown-item-{$randomInputId}' class='dropdown-radio'"
                            . " value='{$value}' />"
                            . "<label for='dropdown-item-{$randomInputId}' class='text'>"
                            . "{$label}"
                            . "<span class='dropdown-checked fas fa-check' aria-hidden='true'>"
                            . "</span>"
                            . "</label>"
                            . "</a>";
                    }
                ]
            );
            ?>
        </div><!-- .dropdown -->
    </div><!-- .form-group -->

    <div class="form-group visibility-connect">
        <label><?= Yii::t("visibility", "Verknüpfung"); ?></label>

        <div class="dropdown">
            <?php $templateRandom = mt_rand(); ?>
            <button id="dropdown-button-<?= $templateRandom; ?>"
                    class="dropdown-toggle form-control"
                    type="button" data-toggle="dropdown" role="button"
                    aria-haspopup="true" aria-expanded="false">
                <span class="dropdown-text"><?=
                    Yii::t("visibility", "Verknüpfung")
                    ?></span>
            </button>
        
            <?php echo
            Html::radioList(
                "questionVisibilityRules[create][__UID__][connection_type]",
                null,
                QuestionVisibilityRule::getPossibleConnectionTypes(),
                [
                    "class" => "dropdown-menu",
                    "aria-labelledby" => "dropdown-button-$templateRandom",
                    "item" => function ($index, $label, $name, $checkedStatus, $value) {
                        $randomInputId = mt_rand();
                    
                        return "<a class='dropdown-item'>"
                            . "<input type='radio' name='{$name}'"
                            . " id='dropdown-item-{$randomInputId}' class='dropdown-radio'"
                            . " value='{$value}' />"
                            . "<label for='dropdown-item-{$randomInputId}' class='text'>"
                            . "{$label}"
                            . "<span class='dropdown-checked fas fa-check' aria-hidden='true'>"
                            . "</span>"
                            . "</label>"
                            . "</a>";
                    }
                ]
            );
            ?>
        </div><!-- .dropdown -->
    </div><!-- .form-group -->

    <div class="form-group visibility-group">
        <label><?= Yii::t("visibility", "Gruppe"); ?></label>

        <div class="dropdown">
            <?php $templateRandom = mt_rand(); ?>
            <button id="dropdown-button-<?= $templateRandom; ?>"
                    class="dropdown-toggle form-control"
                    type="button" data-toggle="dropdown" role="button"
                    aria-haspopup="true" aria-expanded="false">
                <span class="dropdown-text"><?= Yii::t("visibility", "Gruppe"); ?></span>
            </button>
        
            <?php echo
            Html::radioList(
                "questionVisibilityRules[create][__UID__][group]",
                null,
                QuestionVisibilityRule::getPossibleGroups(),
                [
                    "class" => "dropdown-menu",
                    "aria-labelledby" => "dropdown-button-$templateRandom",
                    "item" => function ($index, $label, $name, $checkedStatus, $value) {
                        $randomInputId = mt_rand();
                    
                        return "<a class='dropdown-item'>"
                            . "<input type='radio' name='{$name}'"
                            . " id='dropdown-item-{$randomInputId}' class='dropdown-radio'"
                            . " value='{$value}' />"
                            . "<label for='dropdown-item-{$randomInputId}' class='text'>"
                            . "{$label}"
                            . "<span class='dropdown-checked fas fa-check' aria-hidden='true'>"
                            . "</span>"
                            . "</label>"
                            . "</a>";
                    }
                ]
            );
            ?>
        </div><!-- .dropdown -->
    </div><!-- .form-group -->

    <span class="visibility-rule-delete delete-icon fas fa-trash" aria-hidden="true"></span>
</div><!-- .visibility-rule-template -->

<script type="text/javascript">
 
$(function() {
       $('#lang_box_de').click(function() {
   
        $('#question-title-de').show();
        $('#question-title-en').hide();
        $('#question-info_text-de').show();
        $('#question-info_text-en').hide();
        $('#question-vimeo_video_url-de').show();
        $('#question-vimeo_video_url-en').hide();
        $('#answer-field-title-de').show();
        $('#answer-field-title-en').hide();
           return false;
       });        
});  
 
$(function() {
       $('#lang_box_en').click(function() {
           
           $('#question-title-de').hide();
           $('#question-title-en').show();
           $('#question-info_text-de').hide();
           $('#question-info_text-en').show();
           $('#question-vimeo_video_url-de').hide();
           $('#question-vimeo_video_url-en').show();
           $('#answer-field-title-de').hide();
           $('#answer-field-title-en').show();
 
           return false;
       });        
});  
 
</script>


<?php
 
  

  if (isset($messageQuestionTitleModel)){
 
    echo "<div class='languages'>";
    echo    '<p>';
    echo    '<a href="#" id="lang_box_de">de</a> |';
    echo    '<a href="#" id="lang_box_en">en</a>';
    echo    '</p>';
    echo    '</div>';
    echo    '<div>';
    echo    'question id: '. $questionModel->id;
    echo    '</div>';
  } else {

    //check if it is pres 
    /*
    $messageQuestionTitleModel = new Message;
    $messageQuestionTitleModel->translation = "";
    echo "<div class='languages'>";
    echo    '<p>';
    echo    '<a href="#" id="lang_box_de">de</a> |';
    echo    '<a href="#" id="lang_box_en">en</a>';
    echo    '</p>';
    echo    '</div>';
    */

  }


  //here var_dumps
  if (!isset($messageQuestionVideoUrlModel))
  {
    $messageQuestionVideoUrlModel = new Message;
    $messageQuestionVideoUrlModel->translation = "";

  }
  

  
?>

<div class="question-form">
    <?php $form = ActiveForm::begin(['id' => 'questionForm']); ?>

    <div id="question-title-de" style="display:show">
        <?= $form->field($questionModel, 'title')
            ->textInput()
            ->label(false) ?>
    </div> <!-- .question-title-de-->
 
    <div id="question-title-en" style="display:none">
        <?php
          
            if (isset($messageQuestionTitleModel)){
                echo  $form->field($messageQuestionTitleModel, '[1]translation')
                ->textInput()
                ->label(false);
    
            }
            
            ?>
    </div>  <!-- .question-title-en-->

	<div class="dropdown required">
            <?= $this->render('/layouts/_dropdown', [
                "label" => Yii::t("questionnaires", "Kategorie"),
                "buttonText" => isset($questionsCategories[$questionModel->category_id])
                ? $questionsCategories[$questionModel->category_id]
                : $questionModel->getAttributeLabel('category_id'),
                "form" => $form,
                "attribute" => "category_id",
                "model" => $questionModel,
                "items" => $questionsCategories
            ]); ?>
    </div><!-- .category -->
         <br><br>
    <div id="question-info_text-de"  style="display:show">    
    <?= $form->field($questionModel, "info_text")
        ->textInput([
            "placeholder" => Yii::t('app', "Bitte geben Sie einen Informationstext für diese Frage ein")
        ])
        ->label(Yii::t('app', "Weitere Informationen")); ?>
    </div> <!-- .question-info_text-de -->
 
    <div id="question-info_text-en"  style="display:none">    
   
    <?php
       
        if (isset($messageQuestionInfoTextModel))
       
        {
           
            echo $form->field($messageQuestionInfoTextModel, "[2]translation")
            ->textInput([
                "placeholder" => Yii::t('app', "Bitte geben Sie einen Informationstext für diese Frage ein")
            ])
            ->label(Yii::t('app', "Weitere Informationen EN")) ;
         }  
        ?>
 
    </div> <!-- .question-info_text-en -->

    <div id="question-vimeo_video_url-de"  style="display:show">  
    <?= $form->field($questionModel, "vimeo_video_url")
        ->textInput([
            "placeholder" => Yii::t('app', "Bitte URL oder ID von dem Vimeo Video eintragen")
        ])
        ->label(Yii::t('app', "Erklärungsvideo")); ?>
    </div> <!-- .vimeo_video_url-de -->
    <div id="question-vimeo_video_url-en"  style="display:none">  
   
    <?php
       if (isset($messageQuestionVideoUrlModel)){
       
         echo   $form->field($messageQuestionVideoUrlModel, "[3]translation")
            ->textInput([
                "placeholder" => Yii::t('app', "Bitte URL oder ID von dem Vimeo Video eintragen")
            ])
            ->label(Yii::t('app', "Erklärungsvideo EN"));
        } else {
            
            echo   $form->field("hello","[3]translation")
            ->textInput([
                "placeholder" => Yii::t('app', "Bitte URL oder ID von dem Vimeo Video eintragen")
            ])
            ->label(Yii::t('app', "Erklärungsvideo EN"));


        }
        ?>
       
    </div>  <!-- .vimeo_video_url-en -->

    <div class="files">
        <?= $form->field($questionModel, Question::DOCUMENTS_RELATION_NAME)->label(Yii::t('app', 'Erklärungsdateien'))->widget(Select2::class, [
            'data' => $documents,
            'showToggleAll' => false,
            'options' => [
                'placeholder' => Yii::t('app', 'Erklärungsdateien'),
            ],
            'pluginOptions' => [
                'multiple' => true,
            ],
        ]) ?>
    </div><!-- .row -->

    <div>
        <?php $random = mt_rand(); ?>
        <label class="control-label"><?= Yii::t("answerfield", "Bedingungen, unter denen diese Frage angezeigt wird"); ?></label>

        <div class="dropdown">
            <button id="dropdown-button-<?= $random; ?>" class="dropdown-toggle form-control"
                    type="button" data-toggle="dropdown" role="button"
                    aria-haspopup="true" aria-expanded="false">
                <?php

                if (isset($answerTypes[$answerGroupModel->answer_type])) {
                    $label = $answerTypes[$answerGroupModel->answer_type];
                } else {
                    $label = Yii::t('answerfield', 'Bitte auswählen');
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

    <div class="<?= $textFieldOptionsClass; ?>">
        <?php $answerField = ArrayHelper::getValue($answerGroupModel->answerFields, 0); ?>
        <div class="user-upload-select form-group">
            <?php $random = mt_rand(); ?>
            <label class="control-label"><?= Yii::t("answerfield", "Benutzerupload"); ?></label>

            <div class="dropdown">
                <button id="dropdown-button-<?= $random; ?>" class="dropdown-toggle form-control"
                        type="button" data-toggle="dropdown" role="button"
                        aria-haspopup="true" aria-expanded="false">
                    <?php

                    if ($answerField && isset(AnswerField::getSelectableUserUpload()[$answerField->user_upload_enabled])) {
                        $label = AnswerField::getSelectableUserUpload()[$answerField->user_upload_enabled];
                    } else {
                        $label = Yii::t('answerfield', 'Bitte auswählen');
                    }

                    ?>
                    <span class="dropdown-text"><?= $label; ?></span>
                </button>

                <?= Html::radioList(
                    "userUploadEnabled[text]",
                    ($answerField) ? $answerField->user_upload_enabled : null,
                    AnswerField::getSelectableUserUpload(),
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
            <label class="control-label" for="<?= "userUploadInfo[text]"; ?>"><?= Yii::t("answerfield", "Benutzerupload Hilfe");
                ?></label>
            <?= Html::textInput(
                "userUploadInfo[text]",
                ($answerField) ? $answerField->user_upload_info : null,
                [
                    'class' => 'form-control user-upload-help-text',
                    'id' => "userUploadInfo[text]"
                ]
            ); ?>
        </div>
    </div>
    <!-- .text-field-options -->
    <!-- Field builder for answer types with multiple fields like radio, checkboxes and select field -->
    <div class="<?= $answerFieldsClasses; ?>"
         data-multiple-fields="<?= json_encode($multiFieldsAnswerTypes, true); ?>">

        <?php if ($canHaveMultiFields) : ?>
            <?php foreach ($answerGroupModel->answerFields as $answerField) : ?>
                <?php
                $selected = [];
                
                ?>
                <div class="field-option field-option-<?= $answerField->id; ?>">
                    <div class="form-group">
                        <?= Html::label(
                            Yii::t("questionnaires", "Bedingung (wenn)"),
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
                    
                    <div class="answer-field-questionnaire form-group">
                        <?= Html::label(Yii::t("questionnaires", "Regel (dann)")); ?>
                        <?php
                        foreach ($answerField->answerFieldQuestionnaires as $answerFieldQuestionnaire) :
                            $selected[] = $answerFieldQuestionnaire->questionnaire_id;
                        endforeach;

                        $answerFieldRandom = mt_rand();
                        ?>
                        <div class="dropdown">
                            <button id="dropdown-button-<?= $answerFieldRandom; ?>"
                                    class="dropdown-toggle form-control"
                                    type="button" data-toggle="dropdown" role="button"
                                    aria-haspopup="true" aria-expanded="false">
                                <span class="dropdown-text">
                                <?php echo Yii::t("questionnaires", "Weitere Fragenkatalog"); ?>
                                </span>
                            </button>
        
                            <?= Html::checkboxList(
                                "answerFieldQuestionnaires[$answerField->id]",
                                $selected,
                                $questionnairesArray,
                                [
                                    "class" => "dropdown-menu",
                                    "aria-labelledby" => "dropdown-button-$answerFieldRandom",
                                    "data" => [
                                        "multiple" => "true",
                                    ],
                                    "item" => function ($index, $label, $name, $checkedStatus, $value) {
                                        $randomInputId = mt_rand();
                    
                                        if ($checkedStatus) {
                                            $checked = "checked";
                                        } else {
                                            $checked = "";
                                        }
                    
                                        return "<a class='dropdown-item' >"
                                            . "<input type='checkbox' name='{$name}'"
                                            . " id='dropdown-item-{$randomInputId}'"
                                            . " class='dropdown-radio add-child-questionnaire-item'"
                                            . " value='{$value}' {$checked}/>"
                                            . "<label for='dropdown-item-{$randomInputId}' class='text'>"
                                            . "<span class='label-text'>{$value} &nbsp;&nbsp;&nbsp; {$label}</span>"
                                            . "<span class='dropdown-checked fas fa-check' aria-hidden='true'>"
                                            . "</span>"
                                            . "</label>"
                                            . "</a>";
                                    }
                                ]
                            );
                            ?>
                        </div><!-- .dropdown -->
                    </div><!-- .answer-field-questionnaire -->

                    <div class="user-upload-select form-group">
                        <?php $random = mt_rand(); ?>
                        <label class="control-label"><?= Yii::t("answerfield", "Benutzerupload"); ?></label>

                        <div class="dropdown">
                            <button id="dropdown-button-<?= $random; ?>" class="dropdown-toggle form-control"
                                    type="button" data-toggle="dropdown" role="button"
                                    aria-haspopup="true" aria-expanded="false">
                                <?php

                                if (isset(AnswerField::getSelectableUserUpload()[$answerField->user_upload_enabled])) {
                                    $label = AnswerField::getSelectableUserUpload()[$answerField->user_upload_enabled];
                                } else {
                                    $label = Yii::t('answerfield', 'Bitte auswählen');
                                }

                                ?>
                                <span class="dropdown-text"><?= $label; ?></span>
                            </button>

                            <?= Html::radioList(
                                "userUploadEnabled[{$answerField->id}]",
                                $answerField->user_upload_enabled,
                                AnswerField::getSelectableUserUpload(),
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
                        <label class="control-label" for="<?= "userUploadInfo[{$answerField->id}]"; ?>"><?= Yii::t("answerfield", "Benutzerupload Hilfe");
                        ?></label>
                        <?= Html::textInput(
                            "userUploadInfo[{$answerField->id}]",
                            $answerField->user_upload_info,
                            [
                                'class' => 'form-control user-upload-help-text',
                                'id' => "userUploadInfo[{$answerField->id}]"
                            ]
                        ); ?>
                    </div>

                    <span class="answer-delete delete-icon fas fa-trash" aria-hidden="true"></span>
                    
                    <div class="selected-child-questionnaires">
                        <?php
                        foreach ($answerField->answerFieldQuestionnaires as $answerFieldQuestionnaire) :
                            if (array_key_exists($answerFieldQuestionnaire->questionnaire_id, $questionnairesArray)) :
                                echo Html::tag(
                                    'span',
                                    $questionnairesArray[$answerFieldQuestionnaire->questionnaire_id],
                                    [
                                        'class' => 'child-questionnaire'
                                    ]
                                );
                            endif;
                        endforeach;
                        ?>
                    </div>
                </div><!-- .field-option -->
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="field-options flex-auto">
            <?= Html::button(
                "<span class='fas fa-plus' onclick='keyUp()' aria-hidden='true'></span>",
                ['class' => 'btn addField']
            ); ?>
        </div><!-- .field-options -->
    </div><!-- .answer-fields -->
    
    <?php if (!empty($questionsArray)) : ?>
        <label class="control-label"><?= Yii::t("app", "Bedingungen, unter denen diese Frage angezeigt wird"); ?></label>
        
        <div class="visibility-rules">
            <?php if (!empty($visibilityRules)) : ?>
                <?php $questionArrayQuestionId = ArrayHelper::index($questionsArray, "id"); ?>
                <?php foreach ($visibilityRules as $visibilityRule) : ?>
                    <?php
                    $selectedQuestionId = ArrayHelper::getValue(
                        $visibilityRule,
                        'answerField.answerGroup.question.id'
                    );
                    
                    $selectedQuestionData = ArrayHelper::getValue(
                        $questionArrayQuestionId,
                        $selectedQuestionId
                    );
                    
                    $selectedQuestionAnswers = ArrayHelper::getValue(
                        $selectedQuestionData,
                        "answerGroups.0.answerFields"
                    );

                    $selectedQuestionAnswersArray = ArrayHelper::map(
                        ArrayHelper::toArray($selectedQuestionAnswers),
                        "id",
                        "title"
                    ); ?>
                    <div class="visibility-rule" data-visibility-rule-id="<?= $visibilityRule['id']; ?>">
                        <div class="form-group visibility-question">
                            <label><?= Yii::t("visibility", "Frage"); ?></label>
                            <div class="dropdown">
                                <?php
                                    $options = [];

                                    foreach ($questionsArray as $question)
                                    {
                                        if (empty($options[$question['category']['name']]))
                                        {
                                            $options[$question['category']['name']] = [];
                                        }

                                        $options[$question['category']['name']][$question['id']] = '#' . $question['id'] . ' - ' . $question['title'];
                                    }
                                ?>
                                <?= Html::dropDownList(
                                    'questionVisibilityRules[update][' . $visibilityRule['id'] . '][question_id]',
                                    $selectedQuestionId,
                                    $options,
                                    [
                                        'class' => 'visibility-rule-question',
                                    ],
                                ) ?>
                            </div>
                        </div>
                        
                        <div class="form-group visibility-field">
                            <label><?= Yii::t("visibility", "Feld"); ?></label>
                            <div class="dropdown">
                                <?php $templateRandom = mt_rand(); ?>
                                <button id="dropdown-button-<?= $templateRandom; ?>"
                                        class="dropdown-toggle form-control"
                                        type="button" data-toggle="dropdown" role="button"
                                        aria-haspopup="true" aria-expanded="false">
                                    <span class="dropdown-text"><?php
                                        if (is_array($selectedQuestionAnswers)) {
                                            echo ArrayHelper::index(
                                                $selectedQuestionAnswers,
                                                "id"
                                            )[$visibilityRule['answer_field_id']]["title"];
                                        }
                                    ?></span>
                                </button>
        
                                <?php echo
                                Html::radioList(
                                    "questionVisibilityRules[update][".$visibilityRule['id']."][answer_field_id]",
                                    $visibilityRule['answer_field_id'],
                                    $selectedQuestionAnswersArray,
                                    [
                                        "class" => "dropdown-menu options-dropdown",
                                        "aria-labelledby" => "dropdown-button-$templateRandom",
                                        "item" => function ($index, $label, $name, $checkedStatus, $value) {
                                            $randomInputId = mt_rand();
                    
                                            if ($checkedStatus) {
                                                $checked = "checked";
                                            } else {
                                                $checked = "";
                                            }
                                            
                                            return "<a class='dropdown-item'>"
                                                . "<input type='radio' name='{$name}'"
                                                . " id='dropdown-item-{$randomInputId}' class='dropdown-radio'"
                                                . " value='{$value}' {$checked} />"
                                                . "<label for='dropdown-item-{$randomInputId}' class='text'>"
                                                . "<span class='label-text'>{$label}</span>"
                                                . "<span class='dropdown-checked fas fa-check' aria-hidden='true'>"
                                                . "</span>"
                                                . "</label>"
                                                . "</a>";
                                        }
                                    ]
                                );
                                ?>
                            </div><!-- .dropdown -->
                        </div>

                        <div class="form-group visibility-status">
                            <label><?= Yii::t("visibility", "Status"); ?></label>

                            <div class="dropdown">
                                <?php $templateRandom = mt_rand(); ?>
                                <button id="dropdown-button-<?= $templateRandom; ?>"
                                        class="dropdown-toggle form-control"
                                        type="button" data-toggle="dropdown" role="button"
                                        aria-haspopup="true" aria-expanded="false">
                                <span class="dropdown-text"><?=
                                    QuestionVisibilityRule::getPossibleValues()[$visibilityRule['value']];
                                    ?></span>
                                </button>
        
                                <?php echo
                                Html::radioList(
                                    "questionVisibilityRules[update][".$visibilityRule['id']."][value]",
                                    $visibilityRule['value'],
                                    QuestionVisibilityRule::getPossibleValues(),
                                    [
                                        "class" => "dropdown-menu",
                                        "aria-labelledby" => "dropdown-button-$templateRandom",
                                        "item" => function ($index, $label, $name, $checkedStatus, $value) {
                                            $randomInputId = mt_rand();
                    
                                            if ($checkedStatus) {
                                                $checked = "checked";
                                            } else {
                                                $checked = "";
                                            }
                    
                                            return "<a class='dropdown-item'>"
                                                . "<input type='radio' name='{$name}'"
                                                . " id='dropdown-item-{$randomInputId}' class='dropdown-radio'"
                                                . " value='{$value}' {$checked} />"
                                                . "<label for='dropdown-item-{$randomInputId}' class='text'>"
                                                . "{$label}"
                                                . "<span class='dropdown-checked fas fa-check' aria-hidden='true'>"
                                                . "</span>"
                                                . "</label>"
                                                . "</a>";
                                        }
                                    ]
                                );
                                ?>
                            </div><!-- .dropdown -->
                        </div>
                        
                        <div class="form-group visibility-connect">
                            <label><?= Yii::t("visibility", "Verknüpfung"); ?></label>

                            <div class="dropdown">
                                <?php $templateRandom = mt_rand(); ?>
                                <button id="dropdown-button-<?= $templateRandom; ?>"
                                        class="dropdown-toggle form-control"
                                        type="button" data-toggle="dropdown" role="button"
                                        aria-haspopup="true" aria-expanded="false">
                                <span class="dropdown-text"><?=
                                    QuestionVisibilityRule::getPossibleConnectionTypes()[$visibilityRule['connection_type']];
                                    ?></span>
                                </button>
        
                                <?php echo
                                Html::radioList(
                                    "questionVisibilityRules[update][".$visibilityRule['id']."][connection_type]",
                                    $visibilityRule['connection_type'],
                                    QuestionVisibilityRule::getPossibleConnectionTypes(),
                                    [
                                        "class" => "dropdown-menu",
                                        "aria-labelledby" => "dropdown-button-$templateRandom",
                                        "item" => function ($index, $label, $name, $checkedStatus, $value) {
                                            $randomInputId = mt_rand();
                    
                                            if ($checkedStatus) {
                                                $checked = "checked";
                                            } else {
                                                $checked = "";
                                            }
                    
                                            return "<a class='dropdown-item'>"
                                                . "<input type='radio' name='{$name}'"
                                                . " id='dropdown-item-{$randomInputId}' class='dropdown-radio'"
                                                . " value='{$value}' {$checked} />"
                                                . "<label for='dropdown-item-{$randomInputId}' class='text'>"
                                                . "{$label}"
                                                . "<span class='dropdown-checked fas fa-check' aria-hidden='true'>"
                                                . "</span>"
                                                . "</label>"
                                                . "</a>";
                                        }
                                    ]
                                );
                                ?>
                            </div><!-- .dropdown -->
                        </div>
                        
                        <div class="form-group visibility-group">
                            <label><?= Yii::t("visibility", "Gruppe"); ?></label>

                            <div class="dropdown">
                                <?php $templateRandom = mt_rand(); ?>
                                <button id="dropdown-button-<?= $templateRandom; ?>"
                                        class="dropdown-toggle form-control"
                                        type="button" data-toggle="dropdown" role="button"
                                        aria-haspopup="true" aria-expanded="false">
                                <span class="dropdown-text"><?=
                                    QuestionVisibilityRule::getPossibleGroups()[$visibilityRule['group']];
                                    ?></span>
                                </button>
        
                                <?php echo
                                Html::radioList(
                                    "questionVisibilityRules[update][".$visibilityRule['id']."][group]",
                                    $visibilityRule['group'],
                                    QuestionVisibilityRule::getPossibleGroups(),
                                    [
                                        "class" => "dropdown-menu",
                                        "aria-labelledby" => "dropdown-button-$templateRandom",
                                        "item" => function ($index, $label, $name, $checkedStatus, $value) {
                                            $randomInputId = mt_rand();
                    
                                            if ($checkedStatus) {
                                                $checked = "checked";
                                            } else {
                                                $checked = "";
                                            }
                    
                                            return "<a class='dropdown-item'>"
                                                . "<input type='radio' name='{$name}'"
                                                . " id='dropdown-item-{$randomInputId}' class='dropdown-radio'"
                                                . " value='{$value}' {$checked} />"
                                                . "<label for='dropdown-item-{$randomInputId}' class='text'>"
                                                . "{$label}"
                                                . "<span class='dropdown-checked fas fa-check' aria-hidden='true'>"
                                                . "</span>"
                                                . "</label>"
                                                . "</a>";
                                        }
                                    ]
                                );
                                ?>
                            </div><!-- .dropdown -->
                        </div>

                        <span class="visibility-rule-delete delete-icon fas fa-trash" aria-hidden="true"></span>
                    </div><!-- .visibility-rule -->
                <?php endforeach; ?>
            <?php endif; ?>
    
            <?= Html::button(
                "<span class='fas fa-plus'onclick='keyUp()'  aria-hidden='true'></span>",
                [
                    'class' => 'btn addVisibilityRule',
                    "data" => [
                        'disabled' => 'disabled'
                    ]
                ]
            ); ?>
        </div><!-- .visibility-rules -->
    <?php endif; ?>

    <div class="form-group text-right">
        <?= Html::submitButton(
            "<span class='fas fa-save' aria-hidden='true'></span> "
            . Yii::t('app', 'Frage speichern'),
            ['class' => 'btn btn-save']
        );
        ?>
    </div>

    <?php ActiveForm::end(); ?>
</div><!-- .question-form -->
