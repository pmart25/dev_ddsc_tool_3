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
/* @var $elearningQuestionModel common\models\Question */
/* @var $answerGroupModel common\models\ElearningAnswerGroup */
/* @var $answerTypes array */
/* @var $form yii\widgets\ActiveForm */
/* @var $questionnairesArray array */
/* @var $questionsArray array|\common\models\Question[] */
/* @var $visibilityRules array|\common\models\QuestionVisibilityRule[] */

$currentAnswerType = $answerGroupModel->answer_type;
$multiFieldsAnswerTypes = ElearningAnswerGroup::ANSWER_TYPE_WITH_MULTIPLE_FIELDS;
$canHaveMultiFields = in_array($currentAnswerType, $multiFieldsAnswerTypes);

$global_key = count($answerGroupModel->elearningAnswerFields);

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



<script type="text/javascript">
 
$(function() {
       $('#lang_box_de').click(function() {
   
        $('#elearning-question-title-de').show();
        $('#elearning-question-title-en').hide();
        $('#elearning-question-wissen-frage-de').show();
        $('#elearning-question-wissen-frage-en').hide();  
        $('#elearning-question-answer-field-de-".$key."').show();
        $('#elearning-question-answer-field-en-".$key."').hide();
        $('#elearning-question-answer-help-de-".$key."').show();
        $('#elearning-question-answer-help-en-".$key."').hide();
        
        
           return false;
       });        
});  
 
$(function() {
       $('#lang_box_en').click(function() {
           
       $('#elearning-question-title-de').hide();
       $('#elearning-question-title-en').show();
       $('#elearning-question-wissen-frage-de').hide();
       $('#elearning-question-wissen-frage-en').show();
       $('#elearning-question-answer-field-de').hide();
       $('#elearning-question-answer-field-en').show();
       $('#elearning-question-answer-help-de').hide();
       $('#elearning-question-answer-help-en').show();
        
       
          return false;
          
       });     
       
      
});  
 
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

        
 <!-- start new option EN -->

 <?= Html::label(
            Yii::t('app', "Option EN"),
            "template-translate-field-$answerFieldRandom"
        ); ?>
        <?= Html::textInput(
            "Message[".($global_key*2+3)."][translation]",
            null,
            [
                "id" => "template-translate-field-$answerFieldRandom",
                "class" => "form-control translate-field",
                //"disabled" => true
            ]
        ); ?>



 <!-- end new option EN -->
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
                ElearningAnswerField::getSelectableAnswerValues(),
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

 <!-- start new answer_help EN -->

        <label class="control-label" for="<?= "answerHelp[__new__]"; ?>"><?= Yii::t('app', "Antworten Hilfe EN");
            ?></label>
        <?= Html::textInput(
            "Message[".($global_key*2+4)."][translation]",
            null,
            [
                'class' => 'form-control user-upload-help-text',
                'id' => "translateAnswerHelp[__new__]"
            ]
        ); ?>


 <!-- end create answer_help EN -->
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


    <?php
            echo "<div class='languages'>";
            echo    '<p>';
            echo    '<a href="#" id="lang_box_de">de</a> |';
            echo    '<a href="#" id="lang_box_en">en</a>';
            echo    '</p>';
            echo    '</div>';
          
          
            ?>
    
        <?= $this->render('/layouts/_dropdown', [
            "label" => Yii::t("elearningsQuestion", "Hauptfrage"),
            "buttonText" => isset($mainQuestionsArray[$elearningQuestionModel->main_question])
                ? $mainQuestionsArray[$elearningQuestionModel->main_question]
                : $elearningQuestionModel->getAttributeLabel('main_question'),
            "form" => $form,
            "attribute" => "main_question",
            "model" => $elearningQuestionModel,
            "items" => $mainQuestionsArray
        ]); ?>


    <div id="elearning-question-title-de" style="display:show">           
     <?= $form->field($elearningQuestionModel, 'title')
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
   </div>
   <div id="elearning-question-title-en" style="display:none">
   <?php
   
        if(isset($messageElearningQuestionTitleModel)){
   
         echo $form->field($messageElearningQuestionTitleModel, '[1]translation')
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
            ->label(Yii::t('app', 'Training Question Text'));
        }
            ?> 
   </div> 


   <div id="elearning-question-wissen-frage-de" style="display:show"> 
	<?= $form->field($elearningQuestionModel, 'wissen_frage')
        ->textInput()
        ->label(Yii::t('app', 'Wissen Frage Text'));  ?>
    </div>
    <div id="elearning-question-wissen-frage-en" style="display:none">     
    <?php 
    
      if (isset($messageElearningQuestionWissenFrageModel)){
        echo $form->field($messageElearningQuestionWissenFrageModel, '[2]translation')
        ->textInput()
        ->label(Yii::t('app', 'Knowledge Question Text'));  
    }
        ?>
    </div>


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
   
            <?php foreach ($answerGroupModel->elearningAnswerFields as $key => $answerField) : ?>
                <?php
                $selected = [];
                $global_key = $key;
                if (is_null($messageElearningQuestionAnswerFieldModel[$key]))
                {
                    $translationMessageElearningQuestionAnswerFieldModel = "not avialiable";
                } else {
                    $translationMessageElearningQuestionAnswerFieldModel = $messageElearningQuestionAnswerFieldModel[$key]->translation;
                }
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
                    
                     <!-- start update option EN -->
                    
                        <?= Html::label(
                            Yii::t('app', "Option EN"),
                            "field-option-condition-$answerField->id"
                        ); ?>
                        <?= Html::textInput(
                            "Message[".($key*2+3)."][translation]",
                             //"not available",
                             //$messageElearningQuestionAnswerFieldModel[$key]->translation,
                             $translationMessageElearningQuestionAnswerFieldModel,

                            [
                                "id" => "field-option-condition-$answerField->id",
                                "class" => "form-control message-".($key*2+3)."-translation",
                                'data-field-id' => $answerField->id,
                                
                            ]
                        ); ?>
                        
                        <?php

                         //echo "<p>value of key*2+3 :".($key*2+3)." </p>";
                         //var_dump($messageElearningQuestionAnswerFieldModel);
                        ?>
                     <!-- end update option EN -->
                    </div>
        
                  <div class="user-upload-select form-group">
                        <?php $random = mt_rand(); ?>
                        <label class="control-label"><?= Yii::t('app', "Wert beantworten"); ?></label>

                        <div class="dropdown">
                            <button id="dropdown-button-<?= $random; ?>" class="dropdown-toggle form-control"
                                    type="button" data-toggle="dropdown" role="button"
                                    aria-haspopup="true" aria-expanded="false">
                                <?php
                                if (isset(ElearningAnswerField::getSelectableAnswerValues()[$answerField->answer_status])) {
                                    $label = ElearningAnswerField::getSelectableAnswerValues()[$answerField->answer_status];
                                } else {
                                    $label = Yii::t('app', 'Bitte auswählen');
                                }
                                ?>
                                <span class="dropdown-text"><?= $label; ?></span>
                            </button>

                            <?= Html::radioList(
                                "answerStatus[{$answerField->id}]",
                                $answerField->answer_status,
                                ElearningAnswerField::getSelectableAnswerValues(),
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

                    <!-- start update answer_info EN -->
                    <label class="control-label" for="<?= "answerHelp[{$answerField->id}]"; ?>"><?= Yii::t('app', "Antworten Hilfe EN");
                        ?></label>
                        <?= Html::textInput(
                            "Message[".($key*2+4)."][translation]",
                            $messageElearningQuestionAnswerHelpModel[$key]->translation,
                            //$answerField->answer_info
                            [
                                'class' => 'form-control user-upload-help-text',
                                'id' => "message-".($key*2+4)."-translation"
                            ]
                        ); ?>
                        
                    <!-- end  update answer_info EN -->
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