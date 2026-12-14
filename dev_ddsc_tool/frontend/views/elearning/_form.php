<?php

use kartik\select2\Select2;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\widgets\ActiveForm;
use common\models\Elearning;
use common\models\File;
use dosamigos\ckeditor\CKEditor;
use frontend\models\SourceMessage;

/* @var $this yii\web\View */
/* @var $elearningModel common\models\Elearning */
/* @var $questions \common\models\Question[] */
/* @var $form yii\widgets\ActiveForm */
/* @var $files \common\models\gii\Files[] */
/* @var $elearningCategories array */
/* @var $availableCompanies array */

// First we need to tell CKEDITOR variable where is our external plugin
$this->registerJs("CKEDITOR.plugins.addExternal('pbckcode', '/pbckcode/plugin.js', '');");

$translationCategoryTitle = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "title" );
$translationCategoryIntroduction = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "introduction" );
$translationCategoryDetails = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "details" );
$translationCategoryFinished = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "finished" );
$translationCategoryEmail_Text = SourceMessage::getTranslationCategory( $elearningModel->id, "elearning", "email_text" );

?>


<script type="text/javascript">
 
$(function() {
       $('#lang_box_de').click(function() {
   
        $('#elearning-title-de').show();
        $('#elearning-title-en').hide();
        $('#elearning-introduction-de').show();
        $('#elearning-introduction-en').hide();
        $('#elearning-details-de').show();
        $('#elearning-details-en').hide();
        $('#elearning-finished-de').show();
        $('#elearning-finished-en').hide();        
        $('#elearning-email-text-de').show();
        $('#elearning-email-text-en').hide();         


           return false;
       });        
});  
 
$(function() {
       $('#lang_box_en').click(function() {
           
           $('#elearning-title-de').hide();
           $('#elearning-title-en').show();
           $('#elearning-introduction-de').hide();
           $('#elearning-introduction-en').show();    
           $('#elearning-details-de').hide();
           $('#elearning-details-en').show();      
           $('#elearning-finished-de').hide();
           $('#elearning-finished-en').show(); 
           $('#elearning-email-text-de').hide();
           $('#elearning-email-text-en').show(); 
           return false;
       });        
});  
 
</script>

<div class="questionnaire-form" data-id="<?= $elearningModel->id; ?>">
    <?php $form = ActiveForm::begin([ 'id' => 'questionnaireForm', 'action' => Url::current() ]); ?>
    
    <?php if (Yii::$app->user->can("createElearning")) : ?>
       
             
        <?php

            if(!is_null($elearningModel->id)) {
            echo "<div class='languages'>";
            echo    '<p>';
            echo    '<a href="#" id="lang_box_de">de</a> |';
            echo    '<a href="#" id="lang_box_en">en</a>';
            echo    '</p>';
            echo    '</div>';
           }
           //place for var_dump
         
            ?>

        <div class="row">
            <div class="col-md-6 title">
                <!-- Edit title of elearning -->
            <div id="elearning-title-de" style="display:show">
                <?= $form->field($elearningModel, 'title')
                ->textInput()
                ->label('Titel') ?>
            </div>
        
            <div id="elearning-title-en" style="display:none">
            <?php
            
                if (isset($messageElearningTitleModel)){
                    echo $form->field($messageElearningTitleModel, '[1]translation')
                    ->textInput()
                    ->label('Titel');
        
                }
                
                ?>
            </div> 
            </div><!-- .title -->
           

          
           
      

            <div class="col-md-2 status">
                <?= $this->render('/layouts/_dropdown', [
                    "label" => Yii::t('app', "Status"),
                    "buttonText" => \yii\helpers\ArrayHelper::getValue(
                        Elearning::getAvailablePublishedStatuses(),
                        (int)$elearningModel->status
                    ),
                    "form" => $form,
                    "attribute" => "status",
                    "model" => $elearningModel,
                    "items" => Elearning::getAvailablePublishedStatuses()
                ]); ?>
            </div><!-- .status -->
            
            <div class="col-md-3 category">
                <?= $this->render('/layouts/_dropdown', [
                    "label" => Yii::t('app', "Kategorie"),
                    "buttonText" => isset($elearningCategories[$elearningModel->elearning_category_id])
                        ? $elearningCategories[$elearningModel->elearning_category_id]
                        : $elearningModel->getAttributeLabel('elearning_category_id'),
                    "form" => $form,
                    "attribute" => "elearning_category_id",
                    "model" => $elearningModel,
                    "items" => $elearningCategories
                ]); ?>
            </div><!-- .category -->
        </div><!-- .row -->
        <div class="row">
            <div class="col-md-12">
                <?= $form->field($elearningModel, 'companies')->widget(Select2::class, [
                    'data' => $availableCompanies,
                    'options' => [
                        'multiple' => true,
                        'placeholder' => 'Nur bestimmten Unternehmen anzeigen',
                    ],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>
            </div>
        </div>




    <!-- Edit introduction of elearning -->
    <div id="elearning-introduction-de" style="display:show">
       
		<?php 
          
          /*
          $form->field($elearningModel, 'introduction')
         ->widget(CKEditor::className(), 
            [
              'options' => ['rows' => 6],
              'preset' => 'basic',
              'clientOptions' => [
                  'extraPlugins' => 'uploadimage,image2,preview',
                  'height' => 300,
                  //'image2_alignClasses' => [ 'image-align-left', 'image-align-center', 'image-align-right' ],

                  //Here you give the action who will handle the image upload 
                  //'uploadUrl' => '/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files&responseType=json',
                  
                  'filebrowserImageBrowseUrl' => '/ddsc/frontend/web/ckeditor/create/?type=Images',
                  //'filebrowserImageBrowseUrl' => 'https://dev.tool.ddsc.de/ddsctool/uploads/elearnings/?type=Images',
                  'filebrowserImageUploadUrl' => '/ddsc/frontend/web/ckeditor/create/?command=QuickUpload&type=Images',
              ]

            ])
            ->label(Yii::t('app', 'Einleitungstext'));
           */

            
          echo $form->field($elearningModel, 'introduction')->widget(\yii2jodit\JoditWidget::className(), [
            'settings' => [
                'height'=>'200px',
                'rows' => '6',
                'enableDragAndDropFileToEditor'=>new \yii\web\JsExpression("true"),
                'hidePoweredByJodit' => 'false'
            ],
           ])->label(Yii::t('app', 'Einleitungstext'));
		?>

    </div>

    <div id="elearning-introduction-en" style="display:none">

    <?php
    
     /*
      $form->field($messageElearningIntroductionModel, '[2]translation')
    ->widget(CKEditor::className(), 
        [
        'options' => ['rows' => 6],
        'preset' => 'basic',
        'clientOptions' => [
            'extraPlugins' => 'uploadimage,image2,preview',
            'height' => 300,
            
            'filebrowserImageBrowseUrl' => '/ddsc/frontend/web/ckeditor/create/?type=Images',
           
            'filebrowserImageUploadUrl' => '/ddsc/frontend/web/ckeditor/create/?command=QuickUpload&type=Images',
        ]

        ])
        ->label(Yii::t('app', 'Introduction'));  
        */
        echo $form->field($messageElearningIntroductionModel, '[2]translation')->widget(\yii2jodit\JoditWidget::className(), [
            'settings' => [
                'height'=>'200px',
                'rows' => '6',
                'enableDragAndDropFileToEditor'=>new \yii\web\JsExpression("true"),
                'hidePoweredByJodit' => 'false'
            ],
           ])->label(Yii::t('app', 'Introduction'));

    ?>

    </div>


     <!-- Edit detail of elearning -->
     <div id="elearning-details-de" style="display:show">
      <?php
      
        /*
         $form->field($elearningModel, 'details')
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
            ->label(Yii::t('app', 'Detailtext')); 
         */


         echo $form->field($elearningModel, 'details')->widget(\yii2jodit\JoditWidget::className(), [
            'settings' => [
                'height'=>'200px',
                'rows' => '6',
                'enableDragAndDropFileToEditor'=>new \yii\web\JsExpression("true"),
                'hidePoweredByJodit' => 'false'
            ],
           ])->label(Yii::t('app', 'Detailtext'));
       ?>
     </div>

     <div id="elearning-details-en" style="display:none">
      <?php
         
         /*
          $form->field($messageElearningDetailsModel, '[3]translation')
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
            ->label(Yii::t('app', 'Detailed text')); 
            */
            
            
            echo $form->field($messageElearningDetailsModel, '[3]translation')->widget(\yii2jodit\JoditWidget::className(), [
                'settings' => [
                    'height'=>'200px',
                    'rows' => '6',
                    'enableDragAndDropFileToEditor'=>new \yii\web\JsExpression("true"),
                    'hidePoweredByJodit' => 'false'
                ],
               ])->label(Yii::t('app', 'Detailed text')); 

       ?>
     </div>




    <div id="elearning-finished-de" style="display:show">
        <?php
        
         /*  
          $form->field($elearningModel, 'finished')
         ->widget(CKEditor::className(), 
            [
              'options' => ['rows' => 6],
              'preset' => 'basic',
              'clientOptions' => [
                  'extraPlugins' => 'preview',
                  'height' => 200,
              ]

            ])
            ->label(Yii::t('app', 'Gl&uuml;ckwunschtext'));
        */

         echo $form->field($elearningModel, 'finished')->widget(\yii2jodit\JoditWidget::className(), [
                'settings' => [
                    'height'=>'200px',
                    'rows' => '6',
                    'enableDragAndDropFileToEditor'=>new \yii\web\JsExpression("true"),
                    'hidePoweredByJodit' => 'false'
                ],
                ])->label(Yii::t('app', 'Gl&uuml;ckwunschtext'));
		?>

    </div>
    <div id="elearning-finished-en" style="display:none">

        <?php
        
         /*
         $form->field($messageElearningFinishedModel, '[4]translation')
         ->widget(CKEditor::className(), 
            [
              'options' => ['rows' => 6],
              'preset' => 'basic',
              'clientOptions' => [
                  'extraPlugins' => 'preview',
                  'height' => 200,
              ]

            ])
            ->label(Yii::t('app', 'Congratulations'));
            */
   
            echo $form->field($messageElearningFinishedModel, '[4]translation')->widget(\yii2jodit\JoditWidget::className(), [
                'settings' => [
                    'height'=>'200px',
                    'rows' => '6',
                    'enableDragAndDropFileToEditor'=>new \yii\web\JsExpression("true"),
                    'hidePoweredByJodit' => 'false'
                ],
                ])->label(Yii::t('app', 'Congratulations'));



		?>
	</div>	

    <div id="elearning-email-text-de" style="display:show">
        <?php
        
         
          echo  $form->field($elearningModel, 'email_text')
         ->widget(CKEditor::className(), 
            [
              'options' => ['rows' => 6],
              'preset' => 'basic',
              'clientOptions' => [
                  'extraPlugins' => 'preview',
                  'height' => 200,
              ]

            ])
            ->label(Yii::t('app', 'Gl&uuml;ckwunscht E-Mail text')); 
            

           /*
            echo $form->field($elearningModel, 'email_text')->widget(\yii2jodit\JoditWidget::className(), [
                'settings' => [
                    'height'=>'200px',
                    'rows' => '6',
                    'hidePoweredByJodit' => 'false'
                ],
                ])->label(Yii::t('app', 'E-Mail text'));
             */   

               

		?>

    </div>
    <div id="elearning-email-text-en" style="display:none">

        <?php
        
        /*
         echo 
         $form->field($messageElearningEmailTextModel, '[5]translation')
         ->widget(CKEditor::className(), 
            [
              'options' => ['rows' => 6],
              'preset' => 'basic',
              'clientOptions' => [
                  'extraPlugins' => 'preview',
                  'height' => 200,
              ]

            ])->label(Yii::t('app', 'Congratulations E-Mail text'));
          */         

                 
                echo $form->field($messageElearningEmailTextModel, '[5]translation')->widget(\yii2jodit\JoditWidget::className(), [
                    'settings' => [
                        'height'=>'200px',
                        'rows' => '6',
                        'enableDragAndDropFileToEditor'=>new \yii\web\JsExpression("true"),
                        'hidePoweredByJodit' => 'false'
                    ],
                    ])->label(Yii::t('app', 'Congratulations E-Mail text'));
                  

            ?>
           
	</div>


    <!-- List of existing questions -->
    <div id="questions-container">
        <?= $this->render('/elearningquestions/_questions', [
            'elearning' => $elearningModel,
            'questions' => $questions,
            'questionsSub' => $questionsSub
        ]); ?>
    </div><!-- #questions-container -->
    
    <?php ActiveForm::end(); ?>
    <?php else :
    
    // and moderator user view
    
    
    
    ?>
    
	<!-- display schulung details text -->
    <div id="schulung-intro" class="container"><?= Html::decode($elearningModel->details); ?></div>
    
    <?php 
    $today = time();
    if(isset($nextTeilnehmenDate) && $nextTeilnehmenDate != '')
        $dueDate =  date('Y-m-d', strtotime('-1 month', strtotime($nextTeilnehmenDate)));
    
        if(isset($nextTeilnehmenDate) && $nextTeilnehmenDate != '' && $today > strtotime($dueDate)):
    ?>
    <div class="form-group save-answer-div">
        <?= Html::a(Yii::t("elearning_index","Fragen beginnen"), ['elearning/start', 'id' => $elearningModel->id], 
            ['class' => 'btn btn-success save-answer-button']) ?>
     </div><!-- .question-card-answer -->
    <?php endif; ?>

    <?php endif; ?>


    
    
    
    <?php if (Yii::$app->user->can("createQuestion") && $elearningModel->id) : ?>
        <!-- New question button -->
        <div class="question-add-row">
            <!-- New question button -->
            <?= Html::a(Yii::t('app', 'Frage hinzufügen'), [
                '/elearningquestions/create/'.$elearningModel->id], [
                'id' => 'add-question-button',
                 'class'=>'btn']);?>
                 
        </div><!-- .question-add-row -->
    <?php endif; ?>
    
    <?php if (Yii::$app->user->can("createQuestion")) : ?>
        <?php
        /******************/
        /* questionModal */
        /*****************/
        echo $this->render('/layouts/_modal', [
            "modalId"    => "questionModal",
            "modalLabel" => Yii::t("app", "Frage"),
            "modalClass" => "modal-questionnaires",
            "modalSize" => "modal-lg"
        ]); ?>
    <?php endif; ?>
</div><!-- .elearning-form -->
