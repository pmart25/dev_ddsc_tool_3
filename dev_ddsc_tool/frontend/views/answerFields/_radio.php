<?php

use yii\helpers\Html;
use common\models\Answer;
use common\models\Questionnaire;
/* @var $this yii\web\View */
/* @var $answerFields \common\models\AnswerField[] */
/* @var $showDefaults bool */

foreach ($answerFields as $key => $answerField) :
    // Get default value for checkbox field
    $checked = false;
    $isDefault = false;

    if ( Yii::$app->session->get('companyId') ) {
        /*
        $answers = Answer::find()
        ->orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' => $questionnaire_id , 'company_id' => Yii::$app->session->get('companyId')])
        ->orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' => $questionnaire_id , 'company_id' => NULL])
        ->all();
        */

        $questionnaireModel = Questionnaire::find()->where([ 'id' => $questionnaire_id])->one();

        if ( is_null($questionnaireModel->template_id)) {

                $answers = Answer::find()
                ->orWhere([ 'answer_field_id' => $answerField->id , 'company_id' => Yii::$app->session->get('companyId')])
                ->all(); 
               
           } else {

                $answers = Answer::find()
                ->orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' => $questionnaire_id ,'company_id' => Yii::$app->session->get('companyId')])
                ->all();
              
        }
        
        if ( !$answers && $showDefaults)
        {
            $answers = Answer::find()
            ->orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' => $questionnaire_id , 'company_id' => Yii::$app->session->get('companyId')])
            ->orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' => $questionnaire_id , 'company_id' => NULL])
            ->all();

        }
      } else {
        $answers = Answer::find()->where([ 'answer_field_id' => $answerField->id, 'questionnaire_id' => $questionnaire_id , 'company_id' => NULL ])->all();
     }
    
       
        foreach ($answers as $answer) {
            if ($answer->is_answered && !$showDefaults) {
                $checked = true;
            }
            elseif ($answer->is_default && $showDefaults) {
                $checked = true;
                $isDefault = true;
            }
        }

    ?>

    <div class="answer-row">
        <div class="wfl-radio">
            <input type="radio"
                   id="field-<?= $answerField->id; ?>"
                   data-field-id="<?= $answerField->id; ?>"
                   name="field-group-<?= $answerField->answer_group_id; ?>"
                   data-upload-requirement="<?= $answerField->user_upload_enabled?>"
                   value="<?= $answerField->id; ?>"
                <?= $checked ? 'checked="checked"' :  ''; ?>
                <?= $isDefault ? 'data-default="true"' :  ''; ?> />
            <div><span class="wfl-check"></span></div>
        </div>

        <label for="field-<?= $answerField->id; ?>"><?=
            Html::encode($answerField->title); ?></label>
    </div>
<?php endforeach; ?>


<button type="button" class="btn btn-link reset-button hidden" style="float: right;"><?php echo Yii::t("app", "Zurücksetzen"); ?></button>
