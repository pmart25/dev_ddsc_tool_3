<?php

use common\models\File;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use common\models\gii\QuestionsHasUserFiles;
use frontend\models\SourceMessage;
use common\models\AnswerField;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $questionnaire \common\models\Questionnaire */
/* @var $questions \common\models\Question[] */

// Prepare counter
$i = 1;
$qAnswered = 0;
?>

<div class="questions">
    <?php if (isset($questions) && count((array)$questions)) : ?>
        <?php foreach ($questions as $question) :
            // Build question card classes
            $questionCardClasses = ['question-card'];
           
           
            if (Yii::$app->user->can('updateAnswer') && $question->isAnswered($questionnaire->id)) {
                $questionCardClasses[] = 'question-finished';
				$qAnswered++;
            }

            // Build question card properties
            $questionCardStyle = '';
            if (!$question->isVisibleByRule($questionnaire)) {
                $questionCardStyle .= ' display: none;';
                //echo "</br><p> for question id: ".$question->id."  - question - isAnswered: ".$question->isAnswered($questionnaire->id)."  isVisibleByRule return: false </p>";
                
            } else {
                //echo "</br><p> for question id: ".$question->id."  - question - isAnswered: ".$question->isAnswered($questionnaire->id)."  isVisibleByRule return: true </p>";

            }

            $fileUploadContentStyle = 'display: none;';
            // show user file upload content only if its necessary and no uploaded files exist
            if ((int)$question->user_upload_enabled !== 0 && count((array)$question->userFiles) === 0) {
                $fileUploadContentStyle = '';
            }

            //get translation category for user_upload_info
            $translationCategoryAnswerFieldUserUploadInfo = SourceMessage::getTranslationCategory( $question->id, "question", "user_upload_info" );
            ?>

            <section class="<?= implode(' ', $questionCardClasses) ?>"
                     data-question-id="<?= $question->id; ?>"
                     style="<?= $questionCardStyle; ?>">
                <header class="question-card-header">
                    <h3 class="question-card-title">
                    <?=Html::encode(ArrayHelper::getValue($question, 'title'));?>
                    <?php if (Yii::$app->user->can('superadmin')): ?>
                    (
                    <?=Html::encode(ArrayHelper::getValue($question, 'id'));?>.
                    <?=Html::encode(ArrayHelper::getValue($question, 'category.name'));?>
                    )
                    <?php endif; ?>
                    </h3>

                    <?php if (Yii::$app->user->can('updateQuestion')) : ?>
					<?php
                    $sorting  = $question->questionSortingNo($question->id, $questionnaire->id);
                    ?>
                        <?= Html::input(
                            'text',
                            null,
                            $sorting > 0 ? $sorting : 0,
                            [
                                'class' => 'form-control question-card-sort',
                                'placeholder' => Yii::t('app', "Position"),
                                'maxlength' => 7,
                                'data' => [
                                    'question-id'    => ArrayHelper::getValue($question, 'id'),
									'questionnaire-id'    => $questionnaire->id,
                                ]
                            ]
                        );
                        ?>
                    <?php endif; ?>
                    
                    <?php if (count((array)$question->documents)) : ?>
                        <?php
                        $documents = [];
                        foreach ($question->documents as $document) {
                            $documents[] = [
                                'target' => Url::to(['documents/view', 'id' => $document->id]),
                                'name' => $document->name
                            ];
                        }
                        ?>

                        <?= Html::a(
                            '<span class="fas fa-file-alt" aria-hidden="true"></span>',
                            null,
                            [
                                'class' => 'question-card-files',
                                'role'  => 'button',
                                'data'  => [
                                    'toggle' => 'modal',
                                    'target' => '#questions-files-modal',
                                    'files'  => json_encode($documents),
                                    'tooltip' => 'tooltip'
                                ],
                                'title' => Yii::t('app', 'Erklärungsdateien ansehen')
                            ]
                        );
                        ?>
                    <?php endif; ?>
                    
                    <?php if (ArrayHelper::getValue($question, "info_text")) : 
							$text = ArrayHelper::getValue($question, 'info_text');
							$text = $text.' <br><br>';
					?>
                        <?= Html::a(
                            '<span class="fas fa-info-circle vertical-align" aria-hidden="true"></span>',
                            null,
                            [
                                'class' => 'question-card-video',
                                'role'  => 'button',
                                'data'  => [
                                    'toggle' => 'modal',
                                    'target' => '#questions-info-modal',
                                    'info'  => $text,
                                    'tooltip' => 'tooltip'
                                ],
                                'title' => Yii::t('app', 'Weitere Informationen ansehen')
                            ]
                        );
                        ?><!-- .question-card-info -->
                    <?php endif; ?>
                    
                    <?php if (ArrayHelper::getValue($question, "vimeo_video_url")) : ?>
                        <?= Html::a(
                            '<span class="fas fa-video vertical-align" aria-hidden="true"></span>',
                            null,
                            [
                                'class' => 'question-card-video',
                                'role'  => 'button',
                                'data'  => [
                                    'toggle' => 'modal',
                                    'target' => '#questions-video-modal',
                                    'video'  => ArrayHelper::getValue($question, 'vimeo_video_url'),
                                    'tooltip' => 'tooltip'
                                ],
                                'title' => Yii::t('app', 'Erklärungsvideo ansehen')
                            ]
                        );
                        ?><!-- .question-card-video -->
                    <?php endif; ?>

                    <span class="question-card-counter"><span class="vertical-align"><?= $i; ?>.</span></span>

                    <span class="card-option question-answered vertical-align">
                        <span class="fas fa-check" aria-hidden="true"></span>
                    </span>
                </header><!-- .question-card-header -->

                <div class="question-card-field">
                    <div class="error-container"></div>
                    <?= $this->render('/answerFields/_answerField', [
                        'answerGroups' => $question->answerGroups,
                        'question' => $question,
                        'questionnaire_id' => $questionnaire->id
                    ]); ?>

                    <?php if (Yii::$app->session->get('companyId')) : ?>
                        <div class="file-upload-container">
                            <?php $infoId = 0; ?>
                            <div class="user-file-upload">
                                <div class="file-upload-info">
                                    <ul>
                                        
                                        <?php 
                                        
                                        $answerFiledsByQuestion = AnswerField::getAnswerFieldsByQuestionId($question->id);

                                        foreach (explode('|', $answerFiledsByQuestion["user_upload_info"] ?? '') as $key => $info) : ?>
                                            <?php
                                            //get translation category for user_upload_info
                                            $translationCategoryAnswerFieldUserUploadInfo = SourceMessage::getTranslationCategory( $question->id, "question", "user_upload_info_".$key );
                                            $infoParts = explode(';', $info ?? '');
                                            if (count((array)$infoParts) === 2) {
                                                $infoId = $infoParts[0];
                                                $infoText = $infoParts[1];
                                               
                                            } else {
                                                $infoText = $infoParts[0];
                                            }
                                            ?>

                                            <?php if (!empty($infoText)) : ?>
                                                <li data-field-id="<?= $infoId; ?>"><?= Html::encode(Yii::t($translationCategoryAnswerFieldUserUploadInfo,$infoText)); ?></li>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </ul>
                                </div><!-- .file-upload-info -->

                            </div><!-- .user-file-upload -->
                            <div class="row file-template">
                                <div class="col col-file">
                                    <div class="custom-file">
                                        <?= Html::fileInput(
                                            'Question[saveFileTitle][]',
                                            null,
                                            [
                                                'class' => 'file-upload-select custom-file-input form-control',
                                                'accept' => implode(', ', File::getAcceptedMimeTypes(File::USER_ANSWER_FILES)),
                                            ]
                                        ); ?>
                                        <label class="custom-file-label" data-default="<?= Yii::t('app', 'Datei auswählen') ?>">
                                            <?= Yii::t('app', 'Datei auswählen') ?>
                                        </label>
                                        <?= Html::hiddenInput('saveFile[]', null, [ 'class' => 'file-id-input' ]); ?>
                                    </div><!-- .custom-file -->
                                </div><!-- .col -->

                                <div class="col col-upload">
                                    <button type="button" class="btn btn-secondary btn-file-upload" data-target="<?= Url::to([
                                        'files/create',
                                        'token' => File::getTokenForScenario(File::USER_ANSWER_FILES)
                                    ]); ?>" disabled>
                                        <span class="fas fa-upload" aria-hidden="true"></span>
                                        <?= Yii::t('app', 'Datei hochladen') ?>
                                    </button>
                                </div><!-- .col -->

                                <div class="col col-progress">
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-striped"
                                             role="progressbar"
                                             style="width: 0%"
                                             aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div><!-- .progress -->

                                    <span class="file-success text-success invisible"><i class="material-icons">done</i></span>
                                </div><!-- .col -->
                            </div><!-- .row.file-template -->
                        </div><!-- .file-upload-container -->
                    <?php endif; ?>

                    <div class="uploaded-user-files">
                        <?php if ($files = $question->userFiles) :                       
                                
                                

                                 //echo "<p>question id: ".$question->id." is answered: ".$question->isAnsweredDebug($questionnaire->id)." - template id :".$questionnaire->template_id."  - is_null(template_id): ".is_null($questionnaire->template_id)."</p>";

                                foreach ( $files as $key => $file): 
                        
                                    $questionnaireIdOfFile = QuestionsHasUserFiles::getEntryByUserFileId($question->userFiles[$key]->id)->questionnaire_id;
                                    $questionIdOfFile = QuestionsHasUserFiles::getEntryByUserFileId($question->userFiles[$key]->id)->question_id;
                                    
                                    


                                    //case template
                                    if ($questionnaireIdOfFile === $questionnaire->id && 
                                        $questionIdOfFile === $question->id &&
                                        $question->isAnswered($questionnaire->id) )
                                        
                                        //if question is Answered get UserFiles
                                        //$question->isAnsweredDebug($questionnaire->id);
                                        
                                        if ($answer = $question->getUserFilesIfAnswered($questionnaire->id))
                                        {

                                            if (!is_null($answer['file_id']))
                                            {
                                             
                                                echo $this->render('/file/_uploadedFile', [ 'file' => $files[$key] ]);
                                            }
                                        } 
                                       
                                    //case standalone variante  - not template

                                    if (is_null($questionnaire->template_id) && 
                                        $questionnaireIdOfFile !== $questionnaire->id && 
                                        $questionIdOfFile === $question->id &&
                                        $question->isAnswered($questionnaire->id) )
                                    {
                                    //if question is Answered get UserFiles
                                    //$question->isAnsweredDebug($questionnaire->id);
                                    
                                    
                                         
                                            echo $this->render('/file/_uploadedFile', [ 'file' => $files[$key] ]);
                                        
                                    } 
                             
                                endforeach;
                            ?>
                           
                        <?php 
                              
                            endif;    ?>
                    </div>
                </div><!-- .question-card-field -->

                <div class="question-card-options">
				<?php
        			if ($questionnaire->template_id != '' && $questionnaire->questionnaire_category_id == ''
                    && $questionnaire->company_id == '' && Yii::$app->user->can("updateQuestion")) { }else{
    			?>

                    <?php if (Yii::$app->user->can('updateQuestion') ) : 
                        //if can updateQuestion and NOT in changeIdentity
                        ?>
                        <!-- Edit button -->
                        <?= Html::a(
                            "<span class='fas fa-pencil-alt'></span>",
                            null,
                            [
                                'class' => 'question-card-edit card-option',
                                'role'  => 'button',
                                'data'  => [
                                    'toggle'         => 'modal',
                                    'target'         => '#questionModal',
                                    'question-id'    => ArrayHelper::getValue($question, 'id'),
									'questionnaire-id'    => ArrayHelper::getValue($questionnaire, 'id'),
                                    'question-index' => $i,
                                    'tooltip'        => 'tooltip'
                                ],
                                'title' => Yii::t('app', 'Frage bearbeiten')
                            ]
                        ); ?><!-- .question-card-edit -->
                    <?php endif; ?>
                <?php } ?>

                    <?php if (Yii::$app->user->can('updateAnswer') ||
                        (Yii::$app->user->can('changeIdentity') && Yii::$app->session->get('companyId'))) : ?>
                        <!-- Save answer button -->
                        <?= Html::a(
                            '<span class="fas fa-save"></span>',
                            null,
                            [
                                'class'            => 'question-card-answer card-option answer-save',
                                'role'             => 'button',
                                'data' => [
                                    'question-id' => ArrayHelper::getValue($question, 'id'),
                                    'tooltip'      => 'tooltip'
                                ],
                                'title' => Yii::t('app', 'Frage speichern')
                            ]
                        ); ?><!-- .question-card-answer -->
                    <?php endif; ?>

                <?php
        			if ($questionnaire->template_id != '' && $questionnaire->questionnaire_category_id == ''
                    && $questionnaire->company_id == '' && Yii::$app->user->can("deleteQuestion")) { }else{
			     ?>
                    <?php if (Yii::$app->user->can('deleteQuestion')) : ?>
                        <!-- Edit button -->
                        <?= Html::a(
                            "<span class='fas fa-trash'></span>",
                            null,
                            [
                                'class' => 'question-card-delete card-option',
                                'role'  => 'button',
                                'data'  => [
                                    'toggle' => 'modal',
                                    'target' => '#deleteModal',
                                    'question-id' => ArrayHelper::getValue($question, 'id'),
									'questionnaire-id' => ArrayHelper::getValue($questionnaire, 'id'),
                                    'label' => Yii::t('app', 'Frage wirklich löschen?'),
                                    'content' => Yii::t('app', 'Die Frage <b>'
                                        . Html::encode(ArrayHelper::getValue($question, 'title'))
                                        . '</b> wirklich löschen?'),
                                    'delete-class' => 'question-card-delete',
                                    'tooltip' => 'tooltip'
                                ],
                                'title' => Yii::t('app', 'Frage löschen')
                            ]
                        ); ?><!-- .question-card-delete -->
                    <?php endif; ?>
				<?php } ?>

                </div><!-- .question-card-options -->
            </section><!-- .question-card -->
            <?php $i++; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?= $this->render('/layouts/_modal', [
    'modalId'    => 'questions-video-modal',
    'modalLabel' => Yii::t('app', 'Video'),
    'modalSize' => 'video'
]); ?>

<?= $this->render('/layouts/_modal', [
    'modalId'    => 'questions-info-modal',
    'modalLabel' => Yii::t('app', 'Weitere Informationen')
]); ?>

<?= $this->render('/layouts/_modal', [
    'modalId'    => 'questions-files-modal',
    'modalLabel' => Yii::t('app', 'Dateien')
]); ?>

<script type="text/javascript">
    function jsausklappen(){
    	$('.question-card').removeClass('question-finished');
		document.getElementById("ausklappen").style.display="none";
    }
    
<?php if ($qAnswered > 0):?>
	document.getElementById("ausklappen").style.display="block";
<?php endif;?>
</script>
