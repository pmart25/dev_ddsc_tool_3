<?php

namespace frontend\controllers;


use Yii;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\web\Response;
use frontend\models\Message;
use frontend\models\SourceMessage;

use frontend\models\Message;
use frontend\models\SourceMessage;
use common\models\Question;
use common\models\Elearning;

class MessageController extends \yii\web\Controller
{
    public function actionCreate()
    {
        return $this->render('create');
    }

    public function actionUpdate()
    {
        return $this->render('update');
    }

    public function actionView()
    {
        return $this->render('view');
    }

}



    /**
     * @param $questionModel Question
     * @param $answerGroupModel AnswerGroup
     * @param $questionnaire_id
     *
     * @return string
     * @throws \yii\db\Exception
     */


 /*    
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
    }

  */
  
  

    /**
     * @param $questionId
     * @param $questionnaireId
     *
     * @return bool
     */

 

    private function addQuestionnairesHasQuestions(int $questionId, int $questionnaireId) : bool
    {
        try {
            //add questions into the QuestionnairesHasQuestions table
            $QHQ = new QuestionnairesHasQuestions();
            $QHQ->questionnaire_id = $questionnaireId;
            $QHQ->question_id = $questionId;
 
            if($QHQ->save())
            {
                return true;
            }
            return false;
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }
 
    /**
     * @param $questionId
     * @param $questionnaireId
     *
     * @return bool
     */

   /*  
    private function addQuestionsCategory($category) : bool
    {
        try {
            //add Question Category
            $QC = new QuestionsCategories();
            $QC->name = $category;
 
            if($QC->save())
            {
                return true;
            }
            return false;
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }

  /**
     * @param $questionId
     *
     *
     * @return bool
     */
 /*
    public static function getQuestionTranslationSourceMessageId ($questionId)
    {
      $questionTitle = Question::find()->where(['id' => $questionId])->select(['title']);
      return SourceMessage::find()->where(['message' , $questionTitle]);
 
    }        
 
 
    public static function deleteMessageQuestion ($questionId) {
         $questionModelToDelete = Question::find()->where(['id' => $questionId])->one();
         
         //delete Questions attributes from SourceMessage
         
         $sourceMessageQuestionTitle = SourceMessage::find()->where(['message' => $questionModelToDelete->title ])->one();
         if (!empty($sourceMessageQuestionTitle)) {
            $sourceMessageQuestionTitle->delete();
         }
         $sourceMessageQuestionInfoText = SourceMessage::find()->where(['message' => $questionModelToDelete->info_text ])->one();
         if (!empty( $sourceMessageQuestionInfoText)) {
            $sourceMessageQuestionInfoText->delete();
         }
         $sourceMessageQuestionVimeoVideoUrl = SourceMessage::find()->where(['message' => $questionModelToDelete->info_text ])->one();
         if (!empty( $sourceMessageQuestionVimeoVideoUrl)) {
            $sourceMessageQuestionVimeoVideoUrl->delete();
         }
       
       
         $sourceMessageToDeleteVideoUrl = SourceMessage::find()->where(['message' => $questionModelToDelete->vimeo_video_url ])->one();
         if (!empty( $sourceMessageToDeleteVideoUrl)) {
             $sourceMessageToDeleteVideoUrl->delete();
         }


         return 1;


    }


*/


}