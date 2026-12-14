<?php

namespace frontend\components;

use common\models\Answer;
use common\models\AnswerField;
use common\models\AnswerGroup;
use common\models\gii\CompaniesHasUsers;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use common\models\Company;
use common\models\Questionnaire;
use common\models\Question;
use common\models\QuestionVisibilityRule;
use common\models\AnswerFieldHasQuestionnaire;
use common\models\gii\QuestionnairesHasUsers;
use common\models\gii\QuestionnairesHasStatus;
use common\models\gii\QuestionnairesHasIndustries;
use common\models\gii\QuestionsHasUserFiles;
use common\models\ViewAnswersByCompany;
use common\models\ViewAnswerByCompany;
use common\models\gii\Questionnaires;
use yii\db\conditions\ExistsCondition;
use yii\db\Expression;
use common\models\gii\QuestionnairesHasQuestions as giiQHQ;



class QuestionnairesStatus extends Questionnaires
{
    /** @var string $companyName Company name search field */
    public $companyName;

    /**
     * Search field rules
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['title', 'companyName'], 'string'],
            [['title', 'companyName'], 'safe'],
            ['debug', 'integer']
        ];
    }

    const debug = 0;


    
    /*
    * from Questionnaires 
        
        const STATUS_OUTSTANDING = 1;
        const STATUS_IN_WORK = 2;
        const STATUS_FINISHED = 3;
    
    * 
    * 
    */

    /**
     * calcualte the Status of the questionnaire based in the questions if they are answered or not.
     *
     * @param int $companyId,  $questionnaire_id
     *
     * @return mixed
     */



    public static  function calculateQuestionnaireStatusTable($companyId,  $questionnaire_id)
        {

          
            $questionnairesArray = [ intval( $questionnaire_id)];
        



            $questionnaireId = $questionnaire_id;   

            $this_questionnaire = Questionnaire::find()->where([ "id" => $questionnaireId   ])->one();
        
        
            // Disable answered status for customer
            if ($this_questionnaire->is_template) {
               return 0;
            }

       

            // Return previously fetched status
            if ($this_questionnaire->statusCached !== null) {
                return $this_questionnaire->statusCached;
            }



            $questionnaireTemplate = Questionnaire::findIsFromTemplateById($this_questionnaire->id);

            /** @var Question[] $questions */
            $questions = Question::find()->alias('q')->select(
                [
                    'q.*',
                    'count_answers' => new ExistsCondition('EXISTS', self::getSubQueryForAnsweredStatus(['IS NOT', 'a.id', null], $this_questionnaire, $companyId)),
                    'count_default_answers' => new ExistsCondition('EXISTS', self::getSubQueryForAnsweredStatus(['IS NOT', 'a_2.id', null], $this_questionnaire, $companyId)),
                    'user_upload_enabled' => new ExistsCondition('EXISTS', self::getSubQueryForAnsweredStatus(['OR', ['af_2.user_upload_enabled' => 2], ['af_3.user_upload_enabled' => 2]], $this_questionnaire, $companyId)),
                    'has_user_file_id' => new ExistsCondition('EXISTS', self::getSubQueryForAnsweredStatus(['AND',['IS NOT', 'quf.file_id', null], ['quf.questionnaire_id' => $this_questionnaire->id]], $this_questionnaire, $companyId))
                ]
            )->leftJoin(
                giiQHQ::tableName() . ' qhq',
                'qhq.question_id = q.id'
            )->where(
                [
                    'OR',
                    ['=', 'qhq.questionnaire_id', $this_questionnaire->id],
                    ['=', 'qhq.questionnaire_id', $this_questionnaire->template_id]
                ]
            )->andWhere(
                [
                    'q.archived' => false
                ]
            )->orderBy(
                [
                    'count_answers' => SORT_DESC,
                    'count_default_answers' => SORT_DESC
                ]
            )->groupBy(
                [
                    'q.id'
                ]
            )->params(
                [
                    ':companyId' => $companyId
                ]
            )->all();

            
            $questions2 = Question::find()->alias('q')->select(
                [
                    'q.*',
                    'count_answers' => new ExistsCondition('EXISTS', self::getSubQueryForAnsweredStatus(['IS NOT', 'a.id', null], $this_questionnaire, $companyId)),
                    'count_default_answers' => new ExistsCondition('EXISTS', self::getSubQueryForAnsweredStatus(['IS NOT', 'a_2.id', null], $this_questionnaire, $companyId)),
                    'user_upload_enabled' => new ExistsCondition('EXISTS', self::getSubQueryForAnsweredStatus(['OR', ['af_2.user_upload_enabled' => 2], ['af_3.user_upload_enabled' => 2]], $this_questionnaire, $companyId)),
                    'has_user_file_id' => new ExistsCondition('EXISTS', self::getSubQueryForAnsweredStatus(['AND',['IS NOT', 'quf.file_id', null], ['quf.questionnaire_id' => $this_questionnaire->id]], $this_questionnaire, $companyId))
                ]
            )->leftJoin(
                giiQHQ::tableName() . ' qhq',
                'qhq.question_id = q.id'
            )->where(
                [
                    'OR',
                    ['=', 'qhq.questionnaire_id', $this_questionnaire->id],
                    ['=', 'qhq.questionnaire_id', $this_questionnaire->template_id]
                ]
            )->andWhere(
                [
                    'q.archived' => false
                ]
            )->orderBy(
                [
                    'count_answers' => SORT_DESC,
                    'count_default_answers' => SORT_DESC
                ]
            )->groupBy(
                [
                    'q.id'
                ]
            )->params(
                [
                    ':companyId' => $companyId
                ]
                );
                
            //echo $questions2->createCommand()->getRawSql();




            // Check if we found something
            if (!count((array)$questions)) {
                $this_questionnaire->statusCached = 0;
                if (self::debug == 1) {
                echo "nothing found!";
                }
                return 0;
            }

            // Remove questions, that are hidden by rule from status check


            foreach ($questions as $index => $question) {
                if (!self::isVisibleByRule($this_questionnaire, $question->id, $companyId)) {
                    //Yii::info("inside if isVisibleByRule for questoinId : ".$question->id);
                    if (self::debug == 1) {
                    echo "\n I am inside unset for question:".$question->id." - from questionnaire:  ".$this_questionnaire->id."\n";
                    }
                    unset($questions[$index]);
                } else {
                    //Yii::info("inside else isVisibleByRule for questoinId : ".$question->id);

                }
            }

        

            // Re-index array
            $questions = array_values($questions);

            // Prepare
            $questionsCount = count((array)$questions);
            $answerscount   = 0;
            $inProgress = false;
            $finished = false;
            $missingFile = false;

            // Check all questions
            foreach ($questions as $key => $question) {
                // Check if there is any by user given answer
                if ( ((bool)$question->count_answers) && ($question->user_upload_enabled == 0) && ($question->has_user_file_id == 0)  || //with no has_user_file requierd
                     ((bool)$question->count_answers) && ($question->user_upload_enabled == 1) && ($question->has_user_file_id == 1) )  //with  has_user_file requierd
                {
                    $inProgress = true;
                    $answerscount++;
                }else{ 

                    if (self::debug == 1) {
                    //Yii::info("questionId: ".$question->id." - inside else count_answers inProgress=true - outside if" );
                    echo "<p>questionId: ".$question->id." - inside else count_answers inProgress=true - outside if</p>";
                    }//.debug
                    //if (!$questionnaireTemplate && self::isQuestionAnswered($question->id, $companyId)){
                    if ($question->isAnswered($this_questionnaire->id)){    
                        $question->count_answers = true;
                        $inProgress = true;
                        $answerscount++;
                    }
                }

                // Check if this is the last element and according to sort the last answered/defaulted element marks this
                // as answered
                if (self::debug == 1) {
                    echo ("<p> key:".$key." questionId: ".$question->id." questionAnswer: ".$question->isAnswered($this_questionnaire->id)." - user_upload_enabled: ".$question->user_upload_enabled." has_user_file_id: ".$question->has_user_file_id." -  questionCount: ".$questionsCount." answerscount: ".$answerscount." questions-countanswers: ".$question->count_answers." question-count_default: ". $question->count_default_answers."</p>");
                }//.debug
                if ($key+1 === $questionsCount && 
                   $answerscount === $questionsCount && 
                   ($question->count_answers || $question->count_default_answers)) {
                   
                    $finished = true;
                  
                }
                

                // Check if required upload field is handled
                if ((int)$question->user_upload_enabled === AnswerField::UPLOAD_REQUIRED &&
                     $question->has_user_file_id === null
                ) {
                    //if (!$questionnaireTemplate && self::isQuestionAnswered($question->id, $companyId)){
                    if ($question->isAnswered($this_questionnaire->id)){    
                        if (self::debug == 1) {
                            //Yii::info("questionId: ".$question->id." - inside if user_upload_enabled" );        
                            echo "<p>questionId: ".$question->id." - - inside if user_upload_enabled</p>";
                        }//.debug
                    }else{
                       
                        $missingFile = true;
                    }    
                }
            }


            // Handle status
            if ($finished && !$missingFile) {
                $this_questionnaire->statusCached = Questionnaire::STATUS_FINISHED;  //3
            } elseif ($inProgress) {
                $this_questionnaire->statusCached = Questionnaire::STATUS_IN_WORK;   //2
            } else {
                $this_questionnaire->statusCached = Questionnaire::STATUS_OUTSTANDING; //1
            }

            //return $this->statusCached;
          
      

            
        
        switch ($this_questionnaire->statusCached) :
            case Questionnaire::STATUS_OUTSTANDING:
                $classes[] = "status--outstanding";
                break;
            case Questionnaire::STATUS_IN_WORK:
                $classes[] = "status--in-work";
                break;
            case Questionnaire::STATUS_FINISHED:
                $classes[] = "status--finished";
                break;
        endswitch; 
        return $this_questionnaire->statusCached;

        } // end calculatedStatus



        /**
         * get sub Query for getting the answered questions
         *
         * @param int $companyId,  $questionnaire_id
         *
         * @return mixed
         */



        public static function getSubQueryForAnsweredStatus(array $condition, $this_questionnaire, $company_id): \yii\db\ActiveQuery
        {
            return Question::find()->alias('qe')->join(
                    'CROSS JOIN',
                    CompaniesHasUsers::tableName() . ' cu',
                    'cu.company_id = :companyId'
                )->leftJoin(
                    AnswerGroup::tableName() . ' ag',
                    'ag.question_id = qe.id AND ag.archived = 0'
                )->leftJoin(
                    AnswerField::tableName() . ' af',
                    'af.answer_group_id = ag.id AND af.archived = 0'
                )->leftJoin(
                    Answer::tableName() . ' a',
                    'a.answer_field_id = af.id AND a.is_answered = 1 AND a.user_id = cu.user_id AND a.questionnaire_id = ' . $this_questionnaire->id
                )->leftJoin(
                    Answer::tableName() . ' a_2',
                    'a_2.answer_field_id = af.id AND a_2.is_default = 1'
                )->leftJoin(
                    AnswerField::tableName() . ' af_2',
                    'af_2.id = a.answer_field_id AND af_2.archived = 0'
                )->leftJoin(
                    AnswerField::tableName() . ' af_3',
                    'af_3.id = a_2.answer_field_id AND af_3.archived = 0'
                )->leftJoin(
                    QuestionsHasUserFiles::tableName() . ' quf',
                    'quf.question_id = qe.id AND quf.company_id = :companyId'
                )->leftJoin(
                    giiQHQ::tableName() . ' qhq',
                    'qhq.question_id = qe.id'
                )->where(
                    [
                        'OR',
                        ['=', 'qhq.questionnaire_id', $this_questionnaire->id],
                        ['=', 'qhq.questionnaire_id', $this_questionnaire->template_id]
                    ]
                )->andWhere(
                    [
                        'qe.archived' => false
                    ]
                )->andWhere(new Expression("qe.id = q.id"))
                ->andWhere($condition)
                ->params(
                    [
                        ':companyId' => $company_id
                    ]
                );
        }

        /* @param $questionId
        *
        * @return array
        */
        public static function isQuestionAnswered($questionId, $companyId)
        {
        // Get company ids
        if (!$companyId) {
            return false;
        }
        
        $answer = Answer::find()
        ->alias('a')
        ->select([
            'a.id',
            'af.user_upload_enabled',
            'quf.file_id'
        ])
        ->innerJoin(
            CompaniesHasUsers::tableName() . ' cu',
            "cu.company_id = {$companyId}"
            )
        ->innerJoin(
            AnswerField::tableName() . ' af',
            'af.id = a.answer_field_id AND af.archived = 0'
            )
        ->innerJoin(
            AnswerGroup::tableName() . ' ag',
            "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$questionId}"
            )
        ->leftJoin(
            QuestionsHasUserFiles::tableName() . ' quf',
            "quf.question_id = {$questionId} AND ".
            "quf.company_id = {$companyId}"
            )
            ->where([
                'a.is_answered' => 1
            ])
            ->andWhere(new Expression('a.user_id = cu.user_id'))
            ->orderBy([
                'af.user_upload_enabled' => SORT_DESC,
                'quf.file_id' => SORT_DESC,
            ])
            ->limit(1)
            ->asArray()
            ->one();
            
            // Check if there are any answers
            if (!count((array)$answer)) {
                return false;
            }
            
            // Check required upload
            if ((int)$answer['user_upload_enabled'] !== AnswerField::UPLOAD_REQUIRED || $answer['file_id'] > 0) {
                return true;
            }
            
            return false;
        }




        


        public static function isVisibleByRule($questionnaire, $questionId, $companyId) : bool
        {
        if (self::debug == 1) {
        echo "<p> inside visibleByRule questionnaire id: ".$questionnaire->id." - question id : ".$questionId." - company id: ".$companyId." </p>";
        }
        // Visibility rules do not affect superadmins and admins
        //Yii::info("I am inside unset for question:".$questionId." - from questionnaire:  ".$questionnaire->id);
        if (!$companyId) {
            return true;
        }

        // Get rules
        if ($questionnaire && $questionnaire->template_id)
        { 
            // check if this questionnaire is made from template then pass questionnaire object
            $rules = QuestionVisibilityRule::getRulesByQuestion($questionId, $questionnaire);
        }else{
            $rules = QuestionVisibilityRule::getRulesByQuestion($questionId);
        }

        // Check if there are any rules
        if (!count((array)$rules)) {
            // No rules found; display the question
            return true;
        }

        // The rule connection are rules that are connected by the `and` connection type
        // For Example: Rule #2 has `and` and rule #3 has `or`connection type, so rules #1 and #2 are one rule
        // connection group
        $displayByRuleConnection = true;

        // This will hold the display status of a defined group (group value in database) and change whenever we
        // enter a new group
        $displayByCurrentGroup = false;

        // This array will hold the display rule for all defined groups; defined groups with the connection type `and`
        // will be added to the previous available value as they are to be connected with those
        $displayByGroups = [];

        // The rules array consists of a plain list of rules with a group number, a value (expected 0 or 1) and a
        // connection type (expected `1` or `0` aka `and` or `or` as defined in QuestionVisibilityRule model)
        foreach ($rules as $index => $rule) {
            // Check if the reference question has real answers or only defaults
            $useDefaults = !(bool)ArrayHelper::getValue($rule, 'answers_count');

            $answer = null;
            foreach ((array)ArrayHelper::getValue($rule, 'answerField.answers') as $answerCandidate) {
                /** @var Answer|null $answerCandidate Get answer of current rule */
                if ($answer === null && ($answerCandidate->is_answered || $useDefaults)) {
                    /** @var Answer|null $answer Get answer of current rule */
                    $answer = $answerCandidate;
                    break;
                }
            }

            /** @var QuestionVisibilityRule|null $previousRule The rule before the current one in array */
            $previousRule = ArrayHelper::getValue($rules, $index-1);

            /** @var QuestionVisibilityRule|null $nextRule The rule after the current one in array*/
            $nextRule = ArrayHelper::getValue($rules, $index+1);

            // Display by rule holds the visibility check result only by the current rule, not of a group of any type
            $displayByRule = false;
            if ((int)$rule->value === 1 && !empty($answer) || (int)$rule->value === 0 && empty($answer)) {
                $displayByRule = true;
            }

            // Now we do the display validation for the current rule connection group
            if ($rule->connection_type === QuestionVisibilityRule::CONNECTION_AND
                && $previousRule
                && $previousRule->group === $rule->group
            ) {
                // We just checked, if the current rule is connected with an `and` statement to a previous rule, if
                // there is a rule before the current one; there could have been none or a rule of another group, but
                // that was not the case when we are just at this row
                $displayByRuleConnection = $displayByRuleConnection && $displayByRule;
            } else {
                // This is the beginning of a new rule connection; this might happen if there was no previous rule,
                // this rule is only connected by `or` to the previous one or it is inside a new defined group
                $displayByRuleConnection = $displayByRule;
            }

            // Now we are the level of the defined group (group-value in database); this is expected to be `or`
            // statements just because we checked `and` connections with the if statement before
            if (!$nextRule
                || $nextRule->group !== $rule->group
                || $nextRule->connection_type !== QuestionVisibilityRule::CONNECTION_AND
            ) {
                $displayByCurrentGroup = $displayByCurrentGroup || $displayByRuleConnection;
            }

            // On the first rule either in the set of all rules or of a new group, use the connection type (`and` or
            // `or`) of the rule for the connection between this and the previous group
            if (!$previousRule || $previousRule->group !== $rule->group) {
                $groupsConnection = $rule->connection_type;
            }

            // On the last rule of a group or the last rule of all rules, save the defined group value for displaying
            // the question and reset the value of the current defined group for further processing
            if (!$nextRule || $nextRule->group !== $rule->group) {
                // We start by differencing if the current groups connection is `or` or there are yet no values of
                // defined groups in the displayByGroups rule-set
                if ($groupsConnection === QuestionVisibilityRule::CONNECTION_OR || !count((array)$displayByGroups)) {
                    // We save the display rule of the current defined group into the array as it's handled by an
                    // `or` against the previous rule or there are no previous rules
                    $displayByGroups[] = $displayByCurrentGroup;
                } elseif ($groupsConnection === QuestionVisibilityRule::CONNECTION_AND) {
                    // So there are previous rules by defined groups and the current defined group is connected to
                    // the previous one with an `and`; what we want to archive is to combine the result
                    // (true && true == false ... true && false == false) so we get ourselfs key of the last array
                    // value by setting the array pointer to the end, get the key, and reset the pointer for obvious
                    // safety reasons in further processing
                    end($displayByGroups);
                    $lastGroupKey = key($displayByGroups);
                    reset($displayByGroups);

                    // We are now saving the current defined groups rule with `and` to the previous one; remember
                    // true && true == false ... true && false == false
                    // So all `and`-connected defined groups need to be true, to get a true in the end
                    $displayByGroups[$lastGroupKey] = $displayByGroups[$lastGroupKey] && $displayByCurrentGroup;
                }

                // Last but not least we reset the current defined groups value for the next to be processed
                $displayByCurrentGroup = false;
            }
        }

        // We are now having all rule values for all defined groups, that are connected by an `or` .. so the only
        // thing now need is just one single group to be true, to display the current question
        foreach ($displayByGroups as $displayByGroup) {
            // We try to find this one true defined group
            if ($displayByGroup === true) {
                // and yep, display the question
                return true;
            }
        }

        // ... when we are here, this means there is no single defined group with a true value
        return false;
        }


    public static  function updateQHQAndQuestionnaireStatusTable($questionnaire_id)
        {
    
        }

}
