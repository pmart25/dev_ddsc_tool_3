<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use common\models\Answer;
use common\models\AnswerGroup;
use common\models\AnswerField;
use common\models\Question;
use common\models\Questionnaire;

/* @var $this yii\web\View */
/* @var $answerFields \common\models\AnswerField[] */
/* @var $showDefaults bool */


/*
echo "<p> list of AnswerFields : ";

foreach ($answerFields as $key => $answerField) 
{

    echo "<p> key: ".$key." ".$answerField->id." : title: ".$answerField->title." , </p>"; 

}

echo "</p>";
*/

//echo "<p>inside checkboxes</p>";

foreach ($answerFields as $key => $answerField) :
    // Get default value for checkbox field
    $checked = false;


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
      } else {
        $answers = Answer::find()->where([ 'answer_field_id' => $answerField->id, 'questionnaire_id' => $questionnaire_id , 'company_id' => NULL ])->all();
     }
    

    //echo "<p>(</p>";
    foreach ($answers as $answer) {
        
        if (($answer->is_answered && !$showDefaults) ||    ($answer->is_default && $showDefaults)) {
            //echo "<p>id = ".$answer->id." ||</p>";
            $checked = true;
        }
        
    }
    //echo "<p>)</p>";
    /*
    if ( Yii::$app->session->get('companyId') && $checked==false )
    {
     
     $answers = Answer::find()->
                  orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' => $questionnaire_id , 'company_id' => Yii::$app->session->get('companyId')])->
                  orWhere([ 'answer_field_id' => $answerField->id , ])->all();  
     //$answers_default = Answer::find()->where([ 'answer_field_id' => $answerField->id , ])->all();  

     foreach ($answers as $answer) {
        if (($answer->is_answered && !$showDefaults) ||    ($answer->is_default && $showDefaults)) {
            $checked = true;
        }

        //echo "<p> answers id: ".$answer['id']." answers_field_id: ".$answer['answer_field_id']."  is_answered:".$answer['is_answered']." </p>"; 
    }

 
    } else {
        foreach ($answerField->answers as $answer) {

            //var_dump($answer);
            //echo "<p> answers id: ".$answer->id." answers_field_id: ".$answer->id."  is_answered:".$answer->is_answered." is_default: ".$answer->is_default." </p>"; 
            if (($answer->is_answered && !$showDefaults) || ($answer->is_default && $showDefaults)) {
                $checked = true;
            }
        }


    }

    */
    



    //var_dump ($answers);
    /*
    foreach ($answerField->answers as $answer) {
        if (($answer->is_answered && !$showDefaults) || ($answer->is_default && $showDefaults)) {
            $checked = true;
        }
    }
    */

    ?>

    <div class="answer-row">
        <div class="wfl-checkbox">
            <input type="checkbox"
                   id="field-<?= $answerField->id; ?>"
                   data-field-id="<?= $answerField->id; ?>"
                   name="field-group-<?= $answerField->id; ?>"
                   data-upload-requirement="<?= $answerField->user_upload_enabled?>"
                   value="<?= $answerField->id; ?>"
                <?= $checked ? 'checked="checked"' :  ''; ?> />
            <div><span class="wfl-check"></span></div>
        </div>

        <label for="field-<?= $answerField->id; ?>"><?=
            Html::encode($answerField->title); ?>
        </label>
    </div>
<?php endforeach; ?>
