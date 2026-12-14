<?php

use common\models\AnswerGroup;
use common\models\AnswerField;
use common\models\Answer;
use common\models\ViewAnswerByCompany;
use common\models\Questionnaire;
use frontend\models\SourceMessage;

/* @var $this yii\web\View */
/* @var $answerGroups AnswerGroup[] */

if (is_array($answerGroups) && count((array)$answerGroups)) :

  
    foreach ($answerGroups as $answerGroup) :
        // Extract fields
        
        $answerFields = AnswerField::find()->where([ "answer_group_id" => $answerGroup->id, "archived" => "0"])->all();
        $hasAnswers = false;

      
   

        foreach ($answerFields as $key => $answerField) {

            //check if it has a company -> then load answers, by company Id
            //$answers = \yii\helpers\ArrayHelper::toArray($answerField->answers);
            $translationCategoryAnswerField = SourceMessage::getTranslationCategory( $question->id, "question", "answer_field_".$key );
            $answerField->title = Yii::t($translationCategoryAnswerField,  $answerField->title );

            if(!empty($answerField->user_upload_info )) {
                $translationCategoryAnswerFieldUserUploadInfo = SourceMessage::getTranslationCategory( $question->id, "question", "user_upload_info_".$key );
                $answerField->user_upload_info = Yii::t($translationCategoryAnswerFieldUserUploadInfo,  $answerField->user_upload_info );
            }
          
            if( $answerField->archived == 0 )
            {
                $answerField = $answerField;
            }

           

           if ( (int)Yii::$app->session->get('companyId') )
           {
             
            //echo "<p> company ID is present </p>";
                
                //check if answer has a answer from  this questionnaire and this company
            
                /*  old approach
                 $answers = Answer::find()
                ->orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' => $questionnaire_id , 'company_id' => Yii::$app->session->get('companyId')])
                //->orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' =>  $questionnaire_id , 'company_id' => NULL ])
                ->asArray()->all();
                */
                

                //check questionnaire 
                //   if template_id not null

                $questionnaireModel = Questionnaire::find()->where([ 'id' => $questionnaire_id])->one();
                
                //echo "<p> answer field id: ".$answerField->id."</p>";

               if ( is_null($questionnaireModel->template_id)) {  //stand alone questionnaires
               
                    $answers = Answer::find()
                    ->orWhere([ 'answer_field_id' => $answerField->id , 'company_id' => Yii::$app->session->get('companyId')])
                    ->asArray()->all();

                    
               } else {                                          //derived questionnaires
                  


                    $answers = Answer::find()
                    ->orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' => $questionnaire_id ,'company_id' => Yii::$app->session->get('companyId')])
                    ->asArray()->all();

                   
                   
               }

               
                
                
                if ( !$answers && !$hasAnswers )   //answers from default answers
                {
                   
                    $answers = Answer::find()
                    ->orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' => $questionnaire_id , 'company_id' => Yii::$app->session->get('companyId')])
                    ->orWhere([ 'answer_field_id' => $answerField->id , 'questionnaire_id' => $questionnaire_id , 'company_id' => NULL])
                    ->all();

                }
                 

                //Yii::info(Answer::find()->where([ 'answer_field_id' => $answerField->id , 'company_id' => Yii::$app->session->get('companyId')])->createCommand()->getRawSql());
                array_walk_recursive($answers, function ($item, $key) use (&$hasAnswers) {
                    if ($key === 'is_answered' && (int)$item === 1) {
                        $hasAnswers = true;
                    }
                });   
               /*
               foreach ($answers as $answer)
               {
                //echo "<p> answers id: ".$answer['id']." answers_field_id: ".$answer['answer_field_id']."  is_answered:".$answer['is_answered']." </p>"; 
               }
               */
               
          } else {

            
            $answers = [];
           }
            

          
           


            




        }



        $options = [ 'answerFields' => $answerFields, 'showDefaults' => !$hasAnswers, 'answers' => $answers, 'questionnaire_id' => $questionnaire_id ];

     
        ?>
        
        <div class="answer-group-container"
             data-field-type="<?= $answerGroup->answer_type; ?>"
             data-group-id="<?= $answerGroup->id; ?>">
            <?php
            // Render field view
            switch ($answerGroup->answer_type) {
                case AnswerGroup::ANSWER_TYPE_TEXT:
                    echo $this->render('_text', $options);
                    break;
                
                case AnswerGroup::ANSWER_TYPE_DROPDOWN:
                    echo $this->render('_dropdown', $options);
                    break;
                
                case AnswerGroup::ANSWER_TYPE_RADIO:
                    echo $this->render('_radio', $options);
                    break;
                
                case AnswerGroup::ANSWER_TYPE_CHECKBOX:
                    echo $this->render('_checkboxes', $options);
                    break;

                case AnswerGroup::ANSWER_TYPE_DATE:
                    echo $this->render('_date', $options);
                    break;
            
                case AnswerGroup::ANSWER_TYPE_DATETIME:
                    echo $this->render('_datetime', $options);
                    break;    
                
            };
            ?>
        </div>
    <?php
    endforeach;
endif;
?>
