<?php
/**
 * HandlePostRequest.php
 * 
 * info: in this file will be define the handling of the post requests and different Db with the model and controller of questions
 *       the handle functions in ControllerQuestion.php shall be defined here.
 * @author      pablo.martinez
 *
 */
namespace common\components;


use Yii;
use yii\helpers\ArrayHelper;
use common\models\Company;
use common\models\gii\CompaniesHasUsers;

use common\models\MindmapQuestionShorttext;
use common\models\MindmapAnswerShorttext;
use common\models\QuestionHasMindmapShorttext;


use common\models\Questionnaire;
use common\models\gii\QuestionnairesHasIndustries;
use common\models\gii\QuestionnairesHasQuestions;
use common\models\QuestionnaireCategory;
use common\models\Question;
use common\models\gii\QuestionsHasUserFiles;
use common\models\QuestionVisibilityRule;

use frontend\controllers\QuestionnairesController;


use common\models\AnswerFieldHasQuestionnaire;
use common\models\AnswerGroup;
use common\models\AnswerField;
use common\models\Answer;

use yii\base\Model;
use yii\db\Query;
use yii\db\Expression;

class HandlePostRequest
{

	
	/**
     * generate a MindMap file, with the answers given by moderator
     *
     * @param integer 
     *
     * @return string
     */

    public static function handleQuestionPost( )
    {




    }


    
    /**
     * @param $questionModel Question
     * @param $answerGroupModel AnswerGroup
     * @param $questionnaire_id
     *
     * @return string
     * @throws \yii\db\Exception
     */
    private function handleMessagePost(  &$stringToSearch ,  &$messageModel)
    {
        // Get post data
        $post = Yii::$app->request->post();
 
        // Begin process as transaction
        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
 
        // Prepare error array
        $errors = [];
       
        // Lets try to save the question
        // Get file
        if (empty($stringToSearch)) {
            //throw new NotFoundHttpException(Yii::t('app', 'Die stringToSearch is leer.'));
            //return '';
            throw new BadRequestHttpException(Yii::t('app', 'Die stringToSearch is leer.'));
        }
       
 
        try {
           
     
 
            //load model from post    
            //$questionModel->load($post);
   
            //check if $message is in $sourceMessageModel->message
           
 
            //check for questionTitle
           
           
           
            $sourceMessageModel = SourceMessage::find()->where(['message'=> $stringToSearch])->one();
            if (empty($sourceMessageModel))
            {
                //if is not a message in source Message model -> then -> create a New entry in sourceMessages and Messages
                $sourceMessageModel = new SourceMessage;
                $sourceMessageModel->category = "app_db";
                $sourceMessageModel->message = $stringToSearch;
                $sourceMessageModel->save();
                $sourceMessageModel2 = SourceMessage::find()->where(['message'=> $stringToSearch])->one();
                //$messageModel = new Message;
                $sourceMessageModel2 = SourceMessage::find()->where(['message'=> $stringToSearch])->one();
                $messageModel->id = $sourceMessageModel2->id;
                $messageModel->language = "en";
                $messageModel->save(false);
 
            } else {
 
                 //if is a message in sourceMessage model -> then -> create a edit the entry in messages
               
                 $sourceMessageModel2 = SourceMessage::find()->where(['message'=> $stringToSearch])->one();
                 $messageModel->id = $sourceMessageModel2->id;
                 $messageModel->language = "en";
                 $messageModel->save(false);
 
            }
           
   
 
        } catch (\Throwable $t) {
            // Log this failure
            Yii::error("Received error in questions controller: {$t->getMessage()}");
 
            // Add message to errors
            $errors[] = Yii::t(
                'app',
                'Es ist ein Systemfehler bei der Speicherung aufgetreten. Der Administrator wurde informiert.'
            );
        }
 
        // Show errors if there were errors
        if (count((array)$errors)) {
            // Rollback changes
            $transaction->rollBack();
 
            // Return error widget for display
            return AjaxCalls::returnError($errors);
        } else {
            // No errors occured
            $transaction->commit();
 
            //Add question id into the questionnaires has question table if not exist
            if (isset($questionnaire_id) && $questionnaire_id > 0) {
 
                // check if this if already exist
                if (!Question::checkQuestionnairesHasQuestionsExistence($questionModel->id, $questionnaire_id))
                {
                    $this->addQuestionnairesHasQuestions($questionModel->id, $questionnaire_id);
                }
            }
 
            // Return nothing; we want to close the modal
            return '';
        }


        
     /**
     * 
     *
     * function: handle MindMap Shorttext
     * 
     * 
     * @param $questionModel Question
     * @param $answerGroupModel AnswerGroup
     * @param $questionnaire_id
     *
     * @return string
     * @throws \yii\db\Exception
     */

    private function handleMindMapPost(&$mindMapQuestionModel, &$mindMapAnswerModel, &$questionModel, &$answerGroupModel, $questionnaire_id = NULL)
    {
        // Get post data
        $post = Yii::$app->request->post();
 
        // Begin process as transaction
        $connection = \Yii::$app->db;
        $transaction = $connection->beginTransaction();
 
        // Prepare error array
        $errors = [];
       
        // Lets try to save the question
        // Get file
   


        /*
        if (($answerGroupModel->answer_type >= 3) && ($answerGroupModel->answer_type <= 5)   ) //only for non-text
         return "error: anwers type is not correct";
         */ 

        try {

           // $questionModel->load($post);
       
           // mindMapQuestionModel 
           
          
            $mindMapQuestionRules = $post['MindmapQuestionShorttext']['short_text']; //check if mind map rule is defined in question 
           

            //if $mindMapQuestionsRules is not empty
            if (!empty($mindMapQuestionRules))
            {
                //-->check is present in db --> if yes -> save
                if ($thisQuestionRule = MindmapQuestionShorttext::find()->where(['question_id'=> $questionModel->id ])->one()) //if check is isset mindMapQuestionModel
                {
                    $thisQuestionRule->question_id = $questionModel->id;
                    $thisQuestionRule->short_text = $mindMapQuestionRules;
                    $thisQuestionRule->save(false);
                }
                else
                {
                //  --> if not -> create new  
                    $mindMapQuestionModel->question_id = $questionModel->id;
                    $mindMapQuestionModel->short_text = $mindMapQuestionRules;
                    $mindMapQuestionModel->save(false);

                }
      
            }


            //get all interations of mindMapAnswers


            foreach ( $mindMapAnswerModel as $key => $single )
            {
                $index = $key+1;
                $mindMapAnswerRules = $post['MindmapAnswerShorttext'][$index]['short_text'];
 
                $answer_field_id = AnswerField::find()->where([ "answer_group_id" => $answerGroupModel->id ])->all();

                //if $mindMapAnswerRules is not empty

                if (!empty($mindMapAnswerRules))  //condition for update
                {
                    //-->check is present in db --> if yes -> save
                    if ($thisAnswerRule = MindmapAnswerShorttext::find()->where(['answer_field_id'=> $answer_field_id[$key]->id ])->one()) //if check is isset mindMapAnswerModel
                    {

                        $thisAnswerRule->short_text =   $mindMapAnswerRules;
                        $thisAnswerRule->save(false);
                    }
                    else
                    {
                        
                    //  --> if not -> create new
                        
                        $single->question_id = $questionModel->id;
                        $single->answer_field_id =  $answer_field_id[$key]->id;
                        $single->short_text = $mindMapAnswerRules;
                        $single->save(false);

                    }    


                } //.if !empty    
            }

           


        } catch (\Throwable $t) {
            // Log this failure
            Yii::error("Received error in questions controller: {$t->getMessage()}");
 
            // Add message to errors
            $errors[] = Yii::t(
                'app',
                'Es ist ein Systemfehler bei der Speicherung aufgetreten. Der Administrator wurde informiert.'
            );
        }
 
        // Show errors if there were errors
        if (count((array)$errors)) {
            // Rollback changes
            $transaction->rollBack();
 
            // Return error widget for display
            return AjaxCalls::returnError($errors);
        } else {
            // No errors occured
            $transaction->commit();
 
            //Add question id into the questionnaires has question table if not exist
            if (isset($questionnaire_id) && $questionnaire_id > 0) {
 
                // check if this if already exist
                if (!Question::checkQuestionnairesHasQuestionsExistence($questionModel->id, $questionnaire_id))
                {
                    $this->addQuestionnairesHasQuestions($questionModel->id, $questionnaire_id);
                }
            }
 
            // Return nothing; we want to close the modal
            return '';
        }
    }


    }



   
}