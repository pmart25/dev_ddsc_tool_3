<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\widgets\ActiveForm;
use common\models\Questionnaire;

use common\models\File;

use frontend\models\SourceMessage;
use frontend\models\Message;

/* @var $this yii\web\View */
/* @var $questionnaireModel common\models\Questionnaire */
/* @var $questions \common\models\Question[] */
/* @var $form yii\widgets\ActiveForm */
/* @var $videos \common\models\gii\QuestionnaireVideos[] */
/* @var $files \common\models\gii\Files[] */
/* @var $questionnaireCategories array */


$translationCategoryTitle = SourceMessage::getTranslationCategory( $questionnaireModel->id, "questionnaire", "title" );
$translationCategoryInfoText = SourceMessage::getTranslationCategory( $questionnaireModel->id, "questionnaire", "info_text" );



if (Yii::$app->user->can('superadmin') || Yii::$app->user->can('admin')) {
    echo "<p>Fragen, von denen die Sichtbarkeit dieses Fragebogens abhängt:</p>";
    if ($questionnaireModel->answersVisibilityRules());
}


?>

<div class="row align-items-center video-template hidden">
    <?= Html::textInput(
        $questionnaireModel->formName().'[saveVideos][]',
        null,
        [
            "placeholder" => Yii::t('app', "Bitte URL oder ID von dem Vimeo Video eintragen"),
            "class" => "form-control video-input"
        ]
    ); ?>

    <a class="btn-file-delete video-delete delete-icon" role="button">
        <span class="fas fa-trash" aria-hidden="true"></span>
    </a>
</div>

<div class="questionnaire-form" data-id="<?= $questionnaireModel->id; ?>">
    <?php $form = ActiveForm::begin([ 'id' => 'questionnaireForm', 'action' => Url::current() ]); ?>
    
    <?php if (Yii::$app->user->can("updateQuestionnaire") && !Yii::$app->session->get('companyId')) : ?>
        <div class="row">
            <div class="col-md-6 title">
                <!-- Edit title and introduction text of question -->
                <?= $form->field($questionnaireModel, 'title')
                    ->textInput(); ?>
            </div><!-- .title -->
            <div class="col-md-6 title">
            <?php
            if (!empty($messageTitleModel)) {
           echo $form->field($messageTitleModel, '[1]translation')
            ->textInput()
            ->label(Yii::t('app', 'Titel auf Englisch')); 
           }?>
           </div><!-- .title english -->
			
			<?php
			if ($questionnaireModel->template_id != '' && $questionnaireModel->questionnaire_category_id == '' 
            && $questionnaireModel->company_id == '' && Yii::$app->user->can("createQuestion")) { }else{
			?>

            <div class="col-md-1 status">
                <?= Html::hiddenInput(
                    Html::getInputName($questionnaireModel, 'is_template'),
                    0
                ); ?>
                <label for="<?= Html::getInputId($questionnaireModel, 'is_template'); ?>" class="control-label">
                    <?= $questionnaireModel->getAttributeLabel('is_template'); ?>
                </label>
                <div class="wfl-checkbox">
                    <?= Html::checkbox(
                        Html::getInputName($questionnaireModel, 'is_template'),
                        $questionnaireModel->is_template,
                        [
                            'id' => Html::getInputId($questionnaireModel, 'is_template')
                        ]
                    ); ?>
                    <div><span class="wfl-check"></span></div>
                </div>
            </div><!-- .status -->
			
			<?php } ?>

            <div class="col-md-2 status">
                <?= $this->render('/layouts/_dropdown', [
                    "label" => Yii::t('app', "Status"),
                    "buttonText" => \yii\helpers\ArrayHelper::getValue(
                        Questionnaire::getAvailablePublishedStatuses(),
                        (int)$questionnaireModel->status
                    ),
                    "form" => $form,
                    "attribute" => "status",
                    "model" => $questionnaireModel,
                    "items" => Questionnaire::getAvailablePublishedStatuses()
                ]); ?>
            </div><!-- .status -->
            
            <!-- category -->
			<?php
			if ($questionnaireModel->template_id != '' && $questionnaireModel->questionnaire_category_id == '' 
            && $questionnaireModel->company_id == '' && Yii::$app->user->can("createQuestion")) { }else{
			?>
			
            <div class="col-md-3 category">
                <?= $this->render('/layouts/_dropdown', [
                    "label" => Yii::t('app', "Kategorie"),
                    "buttonText" => isset($questionnaireCategories[$questionnaireModel->questionnaire_category_id])
                        ? $questionnaireCategories[$questionnaireModel->questionnaire_category_id]
                        : $questionnaireModel->getAttributeLabel('questionnaire_category_id'),
                    "form" => $form,
                    "attribute" => "questionnaire_category_id",
                    "model" => $questionnaireModel,
                    "items" => $questionnaireCategories
                ]); ?>
            </div><!-- .category -->
			<?php } ?>


            <!-- sort -->
            <div class="col-md-3 sort">
                <!-- Edit title and introduction text of question -->
                <?= $form->field($questionnaireModel, 'sort')
                    ->textInput(); ?>
            </div><!-- .sort -->
			

        </div><!-- .row -->
        
        <div class="row">
            <div class="col-md-6 category">
            <label class="control-label"><?= Yii::t('app', 'Industries') ?></label>
            	<?= Html::checkboxList(
                    $questionnaireModel->formName().'[saveIndustries][]',
            	    $industries,
                    $questionnaireIndustries,
            	    ['multiple'=>'multiple', 'text' => 'Please select',  'class' => 'prompt dropdown-toggle form-control', 'size' => '10']
                ); ?>

            </div><!-- .industries -->
        </div><!-- .row -->

        <div class="row upload-row">
            <div class="videos col-md-5 col-xs-12">
                <label class="control-label"><?= Yii::t('app', 'Erklärungsvideos') ?></label>
                
                <?php foreach ($videos as $video) : ?>
                <div class="row align-items-center">
                    <?= Html::textInput(
                        $questionnaireModel->formName().'[saveVideos][]',
                        $video->video_url,
                        [
                            "placeholder" => Yii::t('app', "Bitte URL oder ID von dem Vimeo Video eintragen"),
                            "class" => "form-control video-input"
                        ]
                    ); ?>
                
                    <a class="btn-file-delete video-delete delete-icon" role="button">
                        <span class="fas fa-trash" aria-hidden="true"></span>
                    </a>
                </div>
                <?php endforeach; ?>
    
                <?= Html::button(
                    "<span class='fas fa-plus' aria-hidden='true'></span>",
                    [
                        'class' => 'btn addVideo',
                        'data' => [
                            'view' => 'questionnaires'
                        ]
                    ]
                ); ?>
            </div><!-- .videos -->

            <div class="files files-introduction col-md-5 col-xs-12">
                <label class="control-label"><?= Yii::t('app', 'Erklärungsdateien') ?></label>
            
                <?php foreach ($files as $file) : ?>
                    <div class="row align-items-center" data-file="<?= $file->id ?>">
                        <a href="<?= Url::to(['files/view', 'token' => File::getTokenForId($file->id)]); ?>"
                           class="form-control viewFile">
                            <?= Html::encode($file->file_alias); ?>.<?= Html::encode($file->file_extension); ?>
                        </a>

                        <span class="deleteFile delete-icon fas fa-trash"
                              role="button"
                              aria-hidden="true"
                              data-target="<?= Url::to([
                                  'files/delete',
                                  'token' => File::getTokenForId($file->id)
                              ]); ?>"></span>
                    </div><!-- .row -->
                <?php endforeach; ?>
            
                <?= Html::button(
                    '<span class="fas fa-plus" aria-hidden="true"></span>',
                    [
                        'class' => 'btn addFile',
                        'data' => [
                            'view' => 'questionnaires'
                        ]
                    ]
                ); ?>
            </div><!-- .videos -->
            <div class="col-md-2  col-xs-12 status">
            	<?= Html::hiddenInput(
                    Html::getInputName($questionnaireModel, 'complete_email'),
                    0
                ); ?>
                <label for="<?= Html::getInputId($questionnaireModel, 'complete_email'); ?>" class="control-label">
                    <?= $questionnaireModel->getAttributeLabel('complete_email'); ?>
                </label>
                <div class="wfl-checkbox">
                    <?= Html::checkbox(
                        Html::getInputName($questionnaireModel, 'complete_email'),
                        $questionnaireModel->complete_email,
                        [
                            'id' => Html::getInputId($questionnaireModel, 'complete_email')
                        ]
                    ); ?>
                    <div><span class="wfl-check"></span></div>
                </div>
            </div><!-- .completeEmail -->
        </div><!-- .row -->
      
        <?= $form->field($questionnaireModel, 'introduction')
            ->textarea()
            ->label(Yii::t('app', 'Einleitungstext')); ?>

         <?php
         
      
         if (!empty($messageIntroductionModel)) {
           echo $form->field($messageIntroductionModel, '[2]translation')
            ->textarea()
            ->label(Yii::t('app', 'Einleitungstext auf Englisch')); 
         }?>
    <?php else : ?>
        <p class="question-introduction"><?= nl2br(Html::decode($questionnaireModel->introduction)); ?></p>
    <?php endif; ?>
    
    <?php
    try {
        Pjax::begin(["id" => "questionnaires-files-pjax-container", "timeout" => false]);
    
        if (count((array)$videos) > 0 || count((array)$files) > 0) : ?>
            <div id="questionnaire-files" class="questions">
                <div class="question-card-header">
                    <?php foreach ($videos as $video) : ?>
                        <?= Html::a(
                            "<span class='fas fa-video vertical-align' aria-hidden='true'></span>",
                            null,
                            [
                                "class" => "question-card-video",
                                "role"  => "button",
                                "data"  => [
                                    "toggle" => "modal",
                                    "target" => "#questions-video-modal",
                                    "video"  => $video->video_url,
                                    "tooltip" => "tooltip"
                                ],
                                "title" => Yii::t('app', "Erklärungsvideo ansehen")
                            ]
                        );
                        ?><!-- .question-card-video -->
                    <?php endforeach; ?>
                
                    <?php if (count((array)$files) > 0) : ?>
                        <?php
                        $filesReady = [];
                        foreach ($files as $file) {
                            $filesReady[] = [
                                'target' => Url::to(['files/view', 'token' => File::getTokenForId($file->id)]),
                                'name' => $file->file_alias.'.'.$file->file_extension
                            ];
                        }
                        ?>

                        <?= Html::a(
                            "<span class='fas fa-file-alt' aria-hidden='true'></span>",
                            null,
                            [
                                "class" => "question-card-files",
                                "role"  => "button",
                                "data"  => [
                                    "toggle" => "modal",
                                    "target" => "#questions-files-modal",
                                    "files"  => json_encode($filesReady),
                                    "tooltip" => "tooltip"
                                ],
                                "title" => Yii::t('app', "Erklärungsdateien ansehen")
                            ]
                        );
                        ?>
                    <?php endif; ?>
                </div><!-- .question-card-header -->
            </div><!-- #questionnaire-files -->
        <?php
        endif;
        
        Pjax::end();
    } catch (Exception $exception) {
        Yii::error($exception->getMessage());
    }
    ?>

    <!-- List of existing questions -->
    <div id="questions-container">
        <?= $this->render('/questions/_questions', [
            'questionnaire' => $questionnaireModel,
            'questions' => $questions
        ]); ?>
    </div><!-- #questions-container -->
    
    <?php ActiveForm::end(); ?>
    
	<?php if (Yii::$app->user->can("createQuestion") && $questionnaireModel->questionnaire_category_id == '' && $questionnaireModel->company_id == '' && $questionnaireModel->template_id != '') {}else{ ?>
	
    <?php if (Yii::$app->user->can("createQuestion") && $questionnaireModel->id) : ?>
        <!-- New question button -->
        <div class="question-add-row">
            <!-- New question button -->
            <?= Html::button(Yii::t('app', 'Frage hinzufügen'), [
                'id' => 'add-question-button',
                'class' => 'btn',
                'data-toggle' => 'modal',
                'data-target' => '#questionModal',
                'data-questionnaire-id' => ($questionnaireModel->template_id) ?
                    $questionnaireModel->template_id :
                    $questionnaireModel->id
            ]); ?>
        </div><!-- .question-add-row -->
    <?php endif; ?>
    
	<?php } ?>
	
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

    <?= Html::a( Yii::t('questionnaire', "Zurück zur Übersicht"), Url::to(['questionnaires/index']), [
        'id' => 'back-to-overview-link',
        'class' => 'btn',
    ]) ?>
</div><!-- .questionnaire-form -->
