<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use common\models\Answer;
use common\models\Questionnaire;

/* @var $this yii\web\View */
/* @var $answerFields \common\models\AnswerField[] */
/* @var $showDefaults bool */

$random = mt_rand();

// Set default text for dropdown field
$dropDownText = Yii::t('app', 'Bitte auswählen');


    // Find pre-selected field
    foreach ($answerFields as $key => $answerField) {
        // Load users answer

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
            
            if ( !$answers )
            {
                $answers = Answer::find()
                ->orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' => $questionnaire_id , 'company_id' => Yii::$app->session->get('companyId')])
                ->orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' => $questionnaire_id , 'company_id' => NULL])
                ->all();
    
            }
        }    
        

        foreach ($answers as $answer) {
            if (($answer->is_answered && !$showDefaults) || ($answer->is_default && $showDefaults)) {
                $dropDownText = $answerField->title;
            }
        }
    }







?>

<div class="dropdown">
    <button id="dropdown-button-<?= $random; ?>" class="dropdown-toggle form-control"
            type="button" data-toggle="dropdown" role="button"
            aria-haspopup="true" aria-expanded="false">
        <span class="dropdown-text"><?= Html::encode($dropDownText); ?></span>
    </button>
    
    <div class="dropdown-menu" aria-labelledby="dropdown-button-<?= $random; ?>">
        <?php foreach ($answerFields as $key => $answerField) :
            $random_dropdown = mt_rand();
        
            // Load users answer
            $checked = false;

            if ( Yii::$app->session->get('companyId') ) {
                $answers = Answer::find()->where([ 'answer_field_id' => $answerField->id , 'questionnaire_id' => $questionnaire_id , 'company_id' => Yii::$app->session->get('companyId')])->all();
            } else {
                $answers = Answer::find()->where([ 'answer_field_id' => $answerField->id,  'company_id' => NULL ])->all();
            }
            foreach ($answers as $answer) {
                if (($answer->is_answered && !$showDefaults) || ($answer->is_default && $showDefaults)) {
                    $checked = true;
                }
            }
            ?>
        
            <a class="dropdown-item">
                <input type="radio" name="dropdown-value-<?= $random; ?>"
                       data-field-id="<?= $answerField->id; ?>"
                       data-upload-requirement="<?= $answerField->user_upload_enabled?>"
                       id="dropdown-item-<?= $random_dropdown; ?>" class="dropdown-radio"
                       value="<?= $answerField->id; ?>"
                    <?= ($checked) ? 'checked' :  ''; ?> />

                <label for="dropdown-item-<?= $random_dropdown; ?>" class="text"><?=
                    Html::encode($answerField->title); ?>

                    <span class="dropdown-checked fas fa-check" aria-hidden="true"></span>
                </label>
            </a>
        <?php endforeach; ?>
    </div>
</div>