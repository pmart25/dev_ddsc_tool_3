<?php


use frontend\assets\ElearningsBackendAsset;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use yii\widgets\Pjax;
use common\models\Elearning;
use common\models\Company;
use common\models\Questionnaire;
use frontend\assets\ElearningsUserAsset;
use frontend\models\SourceMessage;
use frontend\models\Message;
use common\components\MailHelper;
use common\models\File;
use frontend\controllers\UnitTestController;

//$this->registerJsFile("https://cdnjs.cloudflare.com/ajax/libs/vue/3.4.30/vue.cjs.js", ['position' => $this::POS_HEAD]);
$this->registerJsFile("https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js", ['position' => $this::POS_HEAD]);


echo "<h1> test VUE </h1>";

//https://www.youtube.com/watch?v=qcwsSIjelhk
//unit-test/test2
?>

<div id="main">
<p> itemPrice: {{ total }} </p> 
</div>




<!-- start scirpt -->

<div id="app" v-cloak>


<div id="questionnaire-view" class="questionnaire-container">
  <!-- Questionnaire container will be displayed here -->

  <div id="questions-container">
    <!-- Questions list will be displayed here -->
    <p> hello here is the question containter</p>
  </div>

  <div class="questionnaire-form" data-id="228">
    <!-- Questionnaire form will be displayed here -->




<section class="question-card" data-question-id="5560" style="">
                <header class="question-card-header">
                    <h3 class="question-card-title">
                    Wo kommen die personenbezogenen Daten her?                                        </h3>

                    					                        <input type="text" class="form-control question-card-sort" value="0" maxlength="7" placeholder="Position" data-question-id="5560" data-questionnaire-id="228">                                        
                                        
                                            <a class="question-card-video" title="" role="button" data-toggle="modal" data-target="#questions-info-modal" data-info="Hier müssen Sie angeben, woher Sie die Daten überhaupt haben, die Sie im Prozess verarbeiten. Oft werden Sie die personenbezogenen Daten direkt beim Betroffenen selbst erheben, aber manchmal bekommen Sie personenbezogene Daten auch von Dritten oder erzeugen diese sogar selbst. Sie können hier auch mehrere Quellen angeben. <br><br>" data-tooltip="tooltip" data-original-title="Weitere Informationen ansehen"><span class="fas fa-info-circle vertical-align" aria-hidden="true"></span></a><!-- .question-card-info -->
                                        
                    
                    <span class="question-card-counter"><span class="vertical-align">4.</span></span>

                    <span class="card-option question-answered vertical-align">
                        <span class="fas fa-check" aria-hidden="true"></span>
                    </span>
                </header><!-- .question-card-header -->

                <div class="question-card-field">
                    <div class="error-container"></div>
                            
        <div class="answer-group-container" data-field-type="5" data-group-id="5557">
            
    <div class="answer-row">
        <div class="wfl-checkbox">
            <input type="checkbox" id="field-26908" data-field-id="26908" name="field-group-26908" data-upload-requirement="0" value="26908">
            <div><span class="wfl-check"></span></div>
        </div>

        <label for="field-26908">Die Daten werden direkt beim Betroffenen selbst erhoben        </label>
    </div>

    <div class="answer-row">
        <div class="wfl-checkbox">
            <input type="checkbox" id="field-26909" data-field-id="26909" name="field-group-26909" data-upload-requirement="0" value="26909" checked="checked">
            <div><span class="wfl-check"></span></div>
        </div>

        <label for="field-26909">Die Daten werden aus den zur Verfügung stehenden Informationen durch uns neu erzeugt        </label>
    </div>

    <div class="answer-row">
        <div class="wfl-checkbox">
            <input type="checkbox" id="field-26910" data-field-id="26910" name="field-group-26910" data-upload-requirement="0" value="26910" checked="checked">
            <div><span class="wfl-check"></span></div>
        </div>

        <label for="field-26910">Die Daten werden von einem Dritten bezogen, der nicht der Betroffene ist        </label>
    </div>
        </div>
    
                                            <div class="file-upload-container" style="display: none;">
                                                        <div class="user-file-upload">
                                <div class="file-upload-info">
                                    <ul>
                                                                                    
                                                                                                                        </ul>
                                </div><!-- .file-upload-info -->

                            </div><!-- .user-file-upload -->
                            <div class="row file-template">
                                <div class="col col-file">
                                    <div class="custom-file">
                                        <input type="file" class="file-upload-select custom-file-input form-control" name="Question[saveFileTitle][]" accept="">                                        <label class="custom-file-label" data-default="Datei auswählen">
                                            Datei auswählen                                        </label>
                                        <input type="hidden" class="file-id-input" name="saveFile[]">                                    </div><!-- .custom-file -->
                                </div><!-- .col -->

                                <div class="col col-upload">
                                    <button type="button" class="btn btn-secondary btn-file-upload" data-target="/files/create?token=16685555c2721f" disabled="">
                                        <span class="fas fa-upload" aria-hidden="true"></span>
                                        Datei hochladen                                    </button>
                                </div><!-- .col -->

                                <div class="col col-progress">
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-striped" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div><!-- .progress -->

                                    <span class="file-success text-success invisible"><i class="material-icons">done</i></span>
                                </div><!-- .col -->
                            </div><!-- .row.file-template -->
                        </div><!-- .file-upload-container -->
                    
                    <div class="uploaded-user-files">
                                            </div>
                </div><!-- .question-card-field -->

                <div class="question-card-options">
				
                                            <!-- Edit button -->
                        <a class="question-card-edit card-option" title="" role="button" 
                         data-toggle="modal" data-target="#questionModal" data-question-id="5560" data-questionnaire-id="228" 
                         data-question-index="4" data-tooltip="tooltip" data-original-title="Frage bearbeiten">
                         <span class="fas fa-pencil-alt"></span></a><!-- .question-card-edit -->
                                    
                                            <!-- Save answer button -->
                        <a class="question-card-answer card-option answer-save" title="" role="button" 
                        data-question-id="5560" data-tooltip="tooltip" data-original-title="Frage speichern">
                        <span class="fas fa-save"></span></a><!-- .question-card-answer -->
                    
                                                            <!-- Edit button -->
                        <a class="question-card-delete card-option" title="" role="button" data-toggle="modal" 
                        data-target="#deleteModal" data-question-id="5560" data-questionnaire-id="228" 
                        data-label="Frage wirklich löschen?" data-content="Die Frage <b>Wo kommen die personenbezogenen Daten her?</b> wirklich löschen?"
                         data-delete-class="question-card-delete" data-tooltip="tooltip" data-original-title="Frage löschen">
                         <span class="fas fa-trash"></span></a><!-- .question-card-delete -->
                    				
                </div><!-- .question-card-options -->
            </section>
<button id="add-question-button" data-questionnaire-id="123" @click="showQuestionModal">Add Question</button>
</div>

<!-- end script -->

<?php
$js = <<<JS

 var app = new Vue({
      'el':'main',
      'data': {
         'total':30

      }


 });


 JS;
 
 $this->registerJS($js);

?>

