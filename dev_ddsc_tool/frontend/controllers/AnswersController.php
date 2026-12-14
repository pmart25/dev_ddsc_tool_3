<?php

namespace frontend\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\web\Response;
use common\models\Answer;
use common\models\AnswerGroup;
use common\models\Questionnaire;
use common\models\Question;
use common\models\File;
use frontend\models\AjaxCalls;
use common\models\gii\QuestionnairesHasStatus;
use frontend\components\QuestionnairesStatus;
use common\models\gii\QuestionnairesHasQuestions;
use yii\helpers\VarDumper;



/**
 * AnswersController implements the CRUD actions for Answer model.
 */
class AnswersController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'update' => ['POST'],
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['update'],
                        'roles' => ['updateAnswer','changeEntity'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Handling the functionality for saving answers
     *
     * @return string|array
     * @throws \yii\db\Exception
     */
    public function actionUpdate()
    {
        // Answers may not be changed in the customer view of questionnaires

        //change 
        /*
        if (Yii::$app->user->can('changeIdentity') && Yii::$app->session->get('companyId')) {
            return AjaxCalls::returnError(
                Yii::t('app', 'Antworten können in der Kundenansicht nicht geändert werden.')
            );
        }
        */
        

        // Get post data
        $post = Yii::$app->request->post();

        //Yii::info($post);
        
  
        // Get data from post
        list($questionnaireId, $answerGroupId, $answers) = $this->parsePostData($post);

        // Get answer group
        if (!$answerGroup = AnswerGroup::findAnswerGroupById($answerGroupId)) {
            return AjaxCalls::returnError(Yii::t('app', 'Wir konnten die Frage zu Ihrer Antwort nicht finden.'));
        }

        // Get questionnaire
        if (!$questionnaire = Questionnaire::findById($questionnaireId)) {
            return AjaxCalls::returnError(Yii::t('app', 'Wir haben nicht alle benötigten Daten empfangen.'));
        }
		
        // We use this id to save files and load the answers
        $questionnaireId = $questionnaire->id;
        // We use this to load the questions
        $questionnaireQuestionsId = ($questionnaire->template_id) ? $questionnaire->template_id : $questionnaire->id;

        // Get question from answer group
        if (!$question = Question::findById($answerGroup->question_id)) {
            return AjaxCalls::returnError(Yii::t('app', 'Wir haben nicht alle benötigten Daten empfangen.'));
        }

        // Check users permission
        if (!$this->validateAnswerPermission($questionnaire, $question)) {
            return AjaxCalls::returnError(
                Yii::t('app', 'Sie besitzen nicht Berechtigung, auf diese Frage zu antworten.'),
                AjaxCalls::ERROR_FORBIDDEN
            );
        }

        // Prepare answers array
        if (count((array)$answers)) {
            // Validate answers
            $errors = Answer::validateData($answerGroup->answer_type, $answers);

            // Check if validation errors found
            if (!empty($errors)) {
                return AjaxCalls::returnError($errors);
            }
        }

        // Determine if this is the default answer or a user answer
        if ((Yii::$app->user->can('createQuestion') || Yii::$app->user->can('updateQuestion')) && !((Yii::$app->user->can('changeIdentity') && Yii::$app->session->get('companyId')))) {
            $isDefaultAnswer = true;
         
        } else {
            $isDefaultAnswer = false;
       
        }
        

        // Load files from post
        $uploadedFileContent = '';
        if (isset($post['fileId'])) {
            $errors = $question->handleFilesUpdate([ $post['fileId'] ], true, $questionnaireId);
            // Check if validation errors found
            if (!empty($errors)) {
                return AjaxCalls::returnError($errors);
            } else {
                // get view for uploaded file
                $uploadedFile = File::findOne([ 'id' => $post['fileId'] ]);
                if ($uploadedFile) {
                    $uploadedFileContent = $this->renderPartial('/file/_uploadedFile', ['file' => $uploadedFile]);
                }
            }
        }
        
        
        $savedAnswers = Answer::saveAnswer($answerGroup->id, $questionnaire->id, $answers, $isDefaultAnswer);

        if($companyId = Yii::$app->session->get('companyId'))
        {
            $questionId = intval($answerGroup->question_id);

            $this->changeCompanyQuestionnaireHasStatus($companyId, $questionId, $questionnaire->id);

            if (!is_array($savedAnswers)) {
                return AjaxCalls::returnError(Yii::t('app', 'Die Antwort konnte nicht gespeichert werden.'));
            }
            
            $savedStatus = QuestionnairesHasStatus::saveStatus( $questionnaire->id, $questionnaire->getAnsweredStatus());
            if (!$savedStatus) {
                return AjaxCalls::returnError(Yii::t('app', 'Die Fragebogenstatus konnte nicht gespeichert werden.'));
            }
        }




  		
		// check if Finished Email set for this questionnnaire
        if ($questionnaire->complete_email == 1 && $questionnaire->getStatus() == Questionnaire::STATUS_FINISHED) {

            // send email when all questions are answered
            Questionnaire::sendCompleteMail($questionnaire);
        }
		
        // Succeeded, we now return an array of to be hidden and shown questions and the information
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Prepare rule set
        $ruleSet = ['show' => [], 'hide' => [], 'answers' => $answers, 'uploadedFile' => $uploadedFileContent];

        // Rules only exist on select-able fields
        if (array_search($answerGroup->answer_type, AnswerGroup::ANSWER_TYPE_WITH_MULTIPLE_FIELDS) === false) {
            return $ruleSet;
        }

        // Get questions of current questionnaire
        $questions = Question::findQuestionsByQuestionnaireId2($questionnaireQuestionsId, $questionnaireId);
        
        // Check per question
        foreach ($questions as $question) {
            if ($question->isVisibleByRule($questionnaire)) {
                $ruleSet['show'][] = $question->id;
            } else {
                $ruleSet['hide'][] = $question->id;
            }
        }

        return $ruleSet;
    }

    /**
     * Get array with mandatory post data
     *
     * @param array $post
     * @return array [questionnaire id, answer group id int, answers]
     */
    private function parsePostData(array $post) : array
    {
        return [
            // Questionnaire id
            intval(ArrayHelper::getValue($post, 'questionnaireId')),
            // Answer group id
            intval(ArrayHelper::getValue($post, 'groupId')),
            // Answer fields
            is_array(ArrayHelper::getValue($post, 'answers')) ? $post['answers'] : []
        ];
    }

    /**
     * Validate the users to answer on the given questionnaires question
     *
     * @param Questionnaire $questionnaire
     * @param Question $question
     * @return bool
     */
    private function validateAnswerPermission(Questionnaire $questionnaire, Question $question) : bool
    {
        // Check if questionnaire id from post is related with calculated questionnaire id from answers
        /*if ($question->questionnaire_id !== $questionnaire->id &&
            $question->questionnaire_id !== $questionnaire->template_id
        ) { 
            
            return false;
        }*/
		
		// Check if questionnaire id from post is related with calculated questionnaire id from answers
        if (isset($questionnaire->template_id))
        {
            if (!Question::checkQuestionnairesHasQuestionsExistence($question->id, $questionnaire->id) &&
                !Question::checkQuestionnairesHasQuestionsExistence($question->id, $questionnaire->template_id)
            ) {
                    
                    return false;
            }
        }else{
            
            if (!Question::checkQuestionnairesHasQuestionsExistence($question->id, $questionnaire->id))
            {
                    
                    return false;
            }
        }

        // Check if is template and user is allowed to update the questionnaire
        if ($questionnaire->is_template && !Yii::$app->user->can('updateQuestionnaire')) {
            
            return false;
        }
		
        // Ensure users can only access this questionnaire when they are assigned
        if (Yii::$app->user->can('user') &&
            !Questionnaire::isUserAssigned($questionnaire->id, Yii::$app->user->id)
        ) {
            return false;
        }

		
        // Check if answer/questionnaire rules are blocking this questionnaire
        if (Yii::$app->user->can('moderator') && !$questionnaire->isAvailableByAnswers2()) {
            return false;
        }

        // Check if question is visible by rule
        if (!$question->isVisibleByRule($questionnaire)) {
            return false;
        }

        // Passed all checks
        return true;
    }

         /**
     * @function: change the questionnaire status for one company when a questionnaire is completted in one company
     * @param $questionnaireId
     *
     * @return bool
     */
    private function changeCompanyQuestionnaireHasStatus( int $companyId,  $questionId, int $questionnaireId) : bool
    {
        try {
            //change status of QuestionsHasStatus when one question is answered.

            //get all questionnaires containing this question
            

            $QHQ = QuestionnairesHasQuestions::find()->andWhere([ 'question_id' => strval($questionId) ])->all();
            

            foreach ($QHQ as $questionnaire)
            {
                //compare is status in db is same as calculated status, if is different it will be changed in db
                $QHS = QuestionnairesHasStatus::find()->andWhere([ 'company_id' =>  $companyId , 'questionnaire_id' =>  $questionnaire->questionnaire_id])->one();
                $status = QuestionnairesStatus::calculateQuestionnaireStatusTable($companyId,   $questionnaire->questionnaire_id);
       

   
                if ( $QHS->status  != $status ) // is not null and not status
                    {
                        $QHS->status = $status;
                        $QHS->save();
                    }
                   
                    

            }

           
                
            return true;
        } 
        catch (\Exception $e) 
        {
            Yii::error($e->getMessage());
            return false;
        }
    }
}
