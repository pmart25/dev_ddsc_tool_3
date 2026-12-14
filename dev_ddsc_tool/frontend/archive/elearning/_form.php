<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\widgets\ActiveForm;
use common\models\Elearning;
use common\models\File;
use dosamigos\ckeditor\CKEditor;

/* @var $this yii\web\View */
/* @var $elearningModel common\models\Elearning */
/* @var $questions \common\models\Question[] */
/* @var $form yii\widgets\ActiveForm */
/* @var $files \common\models\gii\Files[] */
/* @var $elearningCategories array */

// First we need to tell CKEDITOR variable where is our external plugin
$this->registerJs("CKEDITOR.plugins.addExternal('pbckcode', '/pbckcode/plugin.js', '');");
?>

<div class="questionnaire-form" data-id="<?= $elearningModel->id; ?>">
    <?php $form = ActiveForm::begin([ 'id' => 'questionnaireForm', 'action' => Url::current() ]); ?>
    
    <?php if (Yii::$app->user->can("updateElearning") && !Yii::$app->session->get('companyId')) : ?>
        <div class="row">
            <div class="col-md-6 title">
                <!-- Edit title and introduction text of question -->
                <?= $form->field($elearningModel, 'title')
                    ->textInput(); ?>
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


            

		<?= $form->field($elearningModel, 'introduction')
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
		?>
    
      <?= $form->field($elearningModel, 'details')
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

?>

    <!-- List of existing questions -->
    <div id="questions-container">
        <?= $this->render('/elearningquestions/_questions', [
            'elearning' => $elearningModel,
            'questions' => $questions,
            'questionsSub' => $questionsSub
        ]); ?>
    </div><!-- #questions-container -->
    
    <?php ActiveForm::end(); ?>
    <?php else : ?>
    
    <?php $form = ActiveForm::begin([ 'id' => 'elearningAnswersForm', 'action' => 'answers']); ?>
    <?php
    $random = mt_rand();
    ?>
    <input type="hidden" name="random" class="modalTable-form--random" value="<?= $random ?>" />
    <input type="hidden" name="ElearningId" class="modalTable-form--random" value="<?= $elearningModel->id; ?>" />
    <input type="hidden" name="save" class="modalTable-form--random" value="1" />
    
    	
    	<p class="container question-introduction"><?= Html::decode($elearningModel->details); ?></p>
        
   <!-- List of existing questions -->
    <div id="questions-container">
        <?= $this->render('/elearningquestions/_questionsAnswers', [
            'elearning' => $elearningModel,
            'questions' => $questions,
            'questionsSub' => $questionsSub
        ]); ?>
    </div><!-- #questions-container -->
    <?php ActiveForm::end(); ?>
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