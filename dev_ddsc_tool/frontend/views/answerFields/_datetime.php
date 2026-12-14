<?php

use yii\helpers\ArrayHelper;
use kartik\datetime\DateTimePicker;
use common\models\Answer;
use common\models\AnswerGroup;
use common\models\AnswerField;
use common\models\Question;
use common\models\Questionnaire;

/* @var $this yii\web\View */
/* @var $answerFields \common\models\AnswerField[] */
/* @var $showDefaults bool */

//var_dump($answerFields);



foreach ($answerFields as $key => $answerField) :
    // Get default value for checkbox field
    $answerText = '';
    
    if ( Yii::$app->session->get('companyId') ) {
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
    
      
    
    foreach ($answers as $answer) {
        if (($answer->is_answered && !$showDefaults) || ($answer->is_default && $showDefaults)) {
                $answerText = $answer->value;
            }
    } 


 

    


    echo DateTimePicker::widget([
        'model' =>  $answerFields,
        'name' => 'answers-value',
        'value' => $answerText,
        'type' => DateTimePicker::TYPE_COMPONENT_APPEND,
        'pluginOptions' => [
            'format' => 'dd.mm.yyyy H:ii',
            'showMeridian' => true,
            'autoclose' => true,
            'todayBtn' => true
        ],
        'options' => [
            'class' => 'form-control',
            'data-field-id' =>  $answerField->id
            
        ]
    ]);

    ?>

   <!--
    <div class="text">
        <textarea rows="1"  style="resize: both;"
               class="form-control"
               data-field-id="<?= $answerField->id; ?>"
                ><?= $answerText ?></textarea>
    </div><!-- .col-md-12 -->
<?php endforeach; ?>
