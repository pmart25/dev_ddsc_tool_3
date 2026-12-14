<?php

namespace frontend\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\web\Response;
use common\models\ElearningAnswer;
use common\models\ElearningAnswerGroup;
use common\models\Elearning;
use common\models\ElearningQuestion;
use frontend\models\AjaxCalls;

/**
 * ElearninganswersController implements the CRUD actions for ElearningAnswer model.
 */
class ElearninganswersController extends Controller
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
                        'roles' => ['updateAnswer'],
                    ],
                ],
            ],
        ];
    }

    public function beforeAction($action) {
        
        if (Yii::$app->user->id){
            Yii::$app->language =  User::getLanguage(Yii::$app->user->id);
        } else {
            //or you may want to set lang session, this is just a sample
            
            Yii::$app->language = 'de';
        }
        return parent::beforeAction($action);
    }


    /**
     * Handling the functionality for saving answers
     *
     * @return string|array
     * @throws \yii\db\Exception
     */
    public function actionUpdate()
    {
        // ElearningAnswers may not be changed in the customer view of questionnaires
        if (Yii::$app->user->can('changeIdentity') && Yii::$app->session->get('companyId')) {
            return AjaxCalls::returnError(
                Yii::t('app', 'Antworten können in der Kundenansicht nicht geändert werden.')
            );
        }

        // Get post data
        $post = Yii::$app->request->post();
        
        

        // Get data from post
        list($elearningId, $answerGroupId, $answers) = $this->parsePostData($post);

        // Get answer group
        if (!$answerGroup = ElearningAnswerGroup::findAnswerGroupById($answerGroupId)) {
            return AjaxCalls::returnError(Yii::t('app', 'Wir konnten die Frage zu Ihrer Antwort nicht finden.'));
        }

        // Get questionnaire
        if (!$questionnaire = Elearning::findById($elearningId)) {
            return AjaxCalls::returnError(Yii::t('app', 'Wir haben nicht alle benötigten Daten empfangen.'));
        }

        // We use this id to save files and load the answers
        $elearningId = $questionnaire->id;
        // We use this to load the questions
        $questionnaireQuestionsId = ($questionnaire->template_id) ? $questionnaire->template_id : $questionnaire->id;

        // Get question from answer group
        if (!$question = ElearningQuestion::findById($answerGroup->question_id)) {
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
            $errors = ElearningAnswer::validateData($answerGroup->answer_type, $answers);

            // Check if validation errors found
            if (!empty($errors)) {
                return AjaxCalls::returnError($errors);
            }
        }

        // Determine if this is the default answer or a user answer
        if (Yii::$app->user->can('createQuestion') || Yii::$app->user->can('updateQuestion')) {
            $isDefaultAnswer = true;
        } else {
            $isDefaultAnswer = false;
        }

        // Try to save the answer
        $savedAnswers = ElearningAnswer::saveAnswer($answerGroup->id, $questionnaire->id, $answers, $isDefaultAnswer);
        if (!is_array($savedAnswers)) {
            return AjaxCalls::returnError(Yii::t('app', 'Die Antwort konnte nicht gespeichert werden.'));
        }

        // Succeeded, we now return an array of to be hidden and shown questions and the information
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Prepare rule set
        $ruleSet = ['show' => [], 'hide' => [], 'answers' => $answers];

        // Rules only exist on select-able fields
        if (array_search($answerGroup->answer_type, ElearningAnswerGroup::ANSWER_TYPE_WITH_MULTIPLE_FIELDS) === false) {
            return $ruleSet;
        }

        // Get questions of current questionnaire
        $questions = ElearningQuestion::findQuestionsByQuestionnaireId($questionnaireQuestionsId, $elearningId);

        // Check per question
        foreach ($questions as $question) {
            if ($question->isVisibleByRule()) {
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
            // Elearning id
            intval(ArrayHelper::getValue($post, 'elearningId')),
            // ElearningAnswer group id
            intval(ArrayHelper::getValue($post, 'groupId')),
            // ElearningAnswer fields
            is_array(ArrayHelper::getValue($post, 'answers')) ? $post['answers'] : []
        ];
    }

    /**
     * Validate the users to answer on the given questionnaires question
     *
     * @param Elearning $elearning
     * @param ElearningQuestion $elearningquestion
     * @return bool
     */
    private function validateAnswerPermission(Elearning $elearning, ElearningQuestion $elearningquestion) : bool
    {
        // Check if questionnaire id from post is related with calculated questionnaire id from answers
        if ($elearningquestion->questionnaire_id !== $elearning->id &&
            $elearningquestion->questionnaire_id !== $elearning->template_id
        ) {
            return false;
        }

        // Check if is template and user is allowed to update the questionnaire
        if ($elearning->is_template && !Yii::$app->user->can('updateQuestionnaire')) {
            return false;
        }

        // Ensure users can only access this questionnaire when they are assigned
        if (Yii::$app->user->can('user') &&
            !Elearning::isUserAssigned($elearningquestion->questionnaire_id, Yii::$app->user->id)
        ) {
            return false;
        }

        // Check if answer/questionnaire rules are blocking this questionnaire
        if (Yii::$app->user->can('moderator') && !$elearning->isAvailableByAnswers()) {
            return false;
        }

        // Check if question is visible by rule
        if (!$elearningquestion->isVisibleByRule()) {
            return false;
        }

        // Passed all checks
        return true;
    }
}
