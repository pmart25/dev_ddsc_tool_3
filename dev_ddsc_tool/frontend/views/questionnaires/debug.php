<?php

use frontend\assets\QuestionnairesBackendAsset;
use frontend\assets\QuestionnairesUserAsset;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\HtmlPurifier;
use frontend\models\SourceMessage;
/* @var $this yii\web\View */
/* @var $questionnaireModel common\models\Questionnaire */
/* @var $questions \common\models\Question[] */
/* @var $videos \common\models\gii\QuestionnaireVideos[] */
/* @var $files \common\models\File[] */

QuestionnairesUserAsset::register($this);

// Add backend assets for admins
if (Yii::$app->user->can('updateQuestionnaire')) {
    QuestionnairesBackendAsset::register($this);
}

$this->title = $questionnaireModel->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Questionnaires'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$translationCategoryTitle = SourceMessage::getTranslationCategory( $questionnaireModel->id, "questionnaire", "title" );
$translationCategoryIntroduction = SourceMessage::getTranslationCategory( $questionnaireModel->id, "questionnaire", "introduction" );


?>

<?= $this->render('_categoryNav'); ?>

<?= $this->render('_customerView'); ?>

<section id="questionnaire-view" class="questionnaire-container">

    <?php
    echo $this->render("_contentHeader", [
        "title" => Yii::t($translationCategoryTitle, $this->title)." - DEBUG",
        "buttonLabel" => "",
        "buttonClass" => "",
        "linkLabel" => "",
        "linkUrl" => ""
    ]);
    ?>
    <?php if (Yii::$app->user->can("helpQuestionnaire")) : ?>
    <div class="container"><!-- .container -->
    	<div class="row">
    	<div class="col-auto mr-auto"></div>
    		<div class="col-auto">
    			<div class="form-group">
                <?= Html::button(Yii::t('app', 'Sie haben Fragen?'), [
                            'id' => 'add-question-button',
                            'class' => 'btn',
                            'data-toggle' => 'modal',
                            'data-target' => '#helpModal',
                            'data-questionnaire-id' => ($questionnaireModel->template_id) ?
                                $questionnaireModel->template_id :
                                $questionnaireModel->id
                        ]); ?>
                </div>
            </div>
        </div>
	</div><!-- .help container -->
	<?php endif; ?>
	<div class="container"><!-- .container -->
    	<div class="row">
    	<div class="col-auto mr-auto"></div>
    		<div class="col-auto">
    			<a id="ausklappen" onclick="jsausklappen()" href="javascript:void(0);" style="display: none;"><?= Yii::t("app", "alle ausklappen") ?></a>
            </div>
        </div>
	</div><!-- .alle ausklappen container -->
    <div class="content-form">
        <div class="container">
            <?php

      
          if (strcmp(Yii::$app->language, "de") != 0) {   //deactivated with 0, activated with 1.

     

             foreach ($questions as $key => $question) {

               $id = $question->id;

               $translationCategoryTitle = SourceMessage::getTranslationCategory( $id, "question", "title" );
               $translationCategoryInfoText = SourceMessage::getTranslationCategory( $id, "question", "info_text" );
               $translationCategoryVideoUrl = SourceMessage::getTranslationCategory( $id, "question", "vimeo_video_url" );
               
             
               $question->title = Yii::t($translationCategoryTitle, $question->title );
               $question->info_text = Yii::t($translationCategoryInfoText, $question->info_text );
               $question->vimeo_video_url = Yii::t($translationCategoryVideoUrl, $question->vimeo_video_url );
             
             
                  foreach ($question->answerGroups as $answerGroup) {
                  
                    foreach ($answerGroup->answerFields as $key => $answerField){
                        
                        $translationCategoryAnswerField = SourceMessage::getTranslationCategory( $id, "question", "answer_field_".$key );
                        $answerField->title = Yii::t($translationCategoryAnswerField,  $answerField->title );

                        if(!empty($answerField->user_upload_info )) {
                            $translationCategoryAnswerFieldUserUploadInfo = SourceMessage::getTranslationCategory( $id, "question", "user_upload_info_".$key );
                            $answerField->user_upload_info = Yii::t($translationCategoryAnswerFieldUserUploadInfo,  $answerField->user_upload_info );
                        }
                    }
                  
                  }
               ;
             
             }
             $questionnaireModel->title = Yii::t($translationCategoryTitle, $questionnaireModel->title)."-DEBUG";
             $questionnaireModel->introduction = Yii::t($translationCategoryIntroduction, $questionnaireModel->introduction);
       
            }  //.if

            try {
                echo $this->render('_form_debug', [
                    'questionnaireModel' => $questionnaireModel,
                    'questions' => $questions,
                    'videos' => $videos,
                    'files' => $files,
                    'questionnaireCategories' => []
                ]);
            } catch (Exception $exception) {
                Yii::error($exception->getMessage());
            }
            ?>
        </div><!-- .container -->
    </div><!-- .content-body -->
</section><!-- .questionnaire-create -->

<?php if (Yii::$app->user->can("helpQuestionnaire")) : ?>
    <?php
    $formVariables = [
        'action' => '/questionnaires/help',
        'helpFormtext' => Yii::t('questionnaire', "Wenn Sie Hilfe beim Ausfüllen benötigen oder Rückfragen zu unserem Fragebogen haben, schreiben Sie uns einfach Ihr Anliegen und wir melden uns bei Ihnen!"),
        'helpFormSave' => Yii::t('app', "senden"),
        'questionnaireModel' => $questionnaireModel,
    ];
    
    $helpUser =  $this->render('/questionnaires/_helpForm', $formVariables);
    
    /******************/
    /* questionModal */
    /*****************/
    echo $this->render('/layouts/_modal', [
        "modalId"    => "helpModal",
        "modalLabel" => Yii::t("app", "Sie haben Fragen?"),
        "showLogo" => true,
        "modalContent" => $helpUser,
        "modalClass" => "modal-questionnaires",
        "modalSize" => ""
    ]); ?>
 <?php endif; ?>
