<?php

namespace common\models;

use common\models\gii\CompaniesHasUsers;
use common\models\gii\QuestionnairesHasQuestions as giiQHQ;
use common\models\gii\Questions as giiQuestions;
use common\models\gii\QuestionsHasFiles;
use common\models\gii\QuestionsHasUserFiles;
use common\models\Questionnaire;
use Yii;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii\helpers\VarDumper;


/**
 * Question model
 *
 * @property-read Document[] $documents
 */
class Question extends giiQuestions
{
    public const RELATION_NAME = 'questions';
    public const DOCUMENTS_RELATION_NAME = 'documents';

    /** @var string SCENARIO_FORM_CREATE */
    const SCENARIO_FORM_CREATE = 'scenarioFormCreate';

    /** @var string SCENARIO_FORM_UPDATE */
    const SCENARIO_FORM_UPDATE = 'scenarioFormUpdate';

    /** @var int $count_answers */
    public $count_answers;

    /** @var int $count_default_answers */
    public $count_default_answers;

    /** @var int $user_upload_enabled */
    public $user_upload_enabled;

    /** @var string $user_upload_info */
    public $user_upload_info;

    /** @var int|null $has_user_file_id Used in questionnaire status query */
    public $has_user_file_id;

    /** @var null|bool $isAnswered Cache response of isAnswered method */
    private $isAnswered = null;


    /** @var null|string $isAnswered Cache response of isAnswered method */
    private $isAnsweredDebug = null;

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        $scenarios = parent::scenarios();

        $scenarios[self::SCENARIO_FORM_CREATE] = ['title', 'info_text', 'vimeo_video_url', 'category_id'];
        $scenarios[self::SCENARIO_FORM_UPDATE] = ['title', 'info_text', 'vimeo_video_url', 'category_id'];

        return $scenarios;
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
            [['title', 'vimeo_video_url'], 'string', 'max' => 400],
            [['info_text'], 'string', 'max' => 1000],
        ]);
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return array_merge(parent::attributeLabels(), [
            'title' => Yii::t('app', 'Frage'),
            'info_text' => Yii::t('app', 'Informationstext'),
            'vimeo_video_url' => Yii::t('app', 'Erklärungsvideo'),
            'created_at' => Yii::t('app', 'Erstellt am'),
            'updated_at' => Yii::t('app', 'Aktualisiert am'),
            'archived' => Yii::t('app', 'Archiviert'),
			'category_id' => Yii::t('app', 'Kategorie'),
        ]);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAnswerGroups()
    {
        return $this->hasMany(AnswerGroup::class, ['question_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFiles()
    {
        return $this->hasMany(File::className(), [ 'id' => 'file_id' ])
            ->viaTable('questions_has_files', [ 'question_id' => 'id' ]);
    }
	
	/**
     * @return \yii\db\ActiveQuery
     */
    public function getGiiQhq()
    {
        return $this->hasMany(giiQHQ::className(), [ 'question_id' => 'id' ]);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserFiles()
    {
        return $this->hasMany(
            File::className(),
            [ 'id' => 'file_id' ]
        )->viaTable(
            'questions_has_user_files',
            [ 'question_id' => 'id' ],
            function (\yii\db\ActiveQuery $query) {
                $query->onCondition([ 'company_id' => Yii::$app->session->get('companyId') ]);
            }
        );
    }

    /**
     * Get question by id
     *
     * @param int $questionId
     *
     * @return array|\yii\db\ActiveRecord[]|self
     */
    public static function findById(int $questionId)
    {
        return self::find()->where(['id' => $questionId])->limit(1)->one();
    }
	
	/**
     * fine question and questionnnaire if exist
     *
     * @param int $questionnaireID
     * @param int $questionID
     * @return array|\yii\db\ActiveRecord[]|self
     */
    public static function findByQuestionnaireAndQuestionOne(int $questionnaireID, int $questionID)
    {
        return giiQHQ::find()
        ->where(['question_id' => $questionID, 'questionnaire_id' => $questionnaireID])
        ->limit(1)
        ->one();
    }
	
	/**
     * fine question and questionnnaire if exist
     *
     * @param int $questionnaireID
     * @param int $questionID
     * @return bool
     */
    public static function findByQuestionnaireAndQuestion(int $questionnaireID, int $questionID) : bool
    {
        return giiQHQ::find()
        ->where([
            'AND',
            [ '=', 'questionnaire_id', $questionnaireID ],
            [ '=', 'question_id', $questionID ]
        ])
        ->asArray()
        ->one();
    }
	
	    /**
     * Get question by Category id
     *
     * @param int $categoryId
     *
     * @return array|\yii\db\ActiveRecord[]|self
     */
    public static function findByCategoryId(int $categoryId)
    {
        return self::find()
        ->where([
            'AND',
            [ '=', 'category_id', $categoryId ]
        ])
        ->asArray()
        ->all();
    }
	
	/**
     * Get question list by id
     *
     * @return array|\yii\db\ActiveRecord[]|self
     */
    public static function findAllQuestions()
    {
        return self::find()->asArray()->all();
    }

    /**
     * Get all questions by their questionnaire id
     *
     * @param int $questionnaireId The questionnaire id, questions are linked with (eg. templates)
     * @param int $answersQuestionnaireId The questionnaire id answers have been made for (eg. questionnaires from
     * template)
     *
     * @return array|\yii\db\ActiveRecord[]|Question[]
     */
    public static function findQuestionsByQuestionnaireId(int $questionnaireId, int $answersQuestionnaireId)
    {        
        // Get one single answer with needed properties
       

      
        return self::find()
            ->alias('qe')
            ->select([
                'qe.*',
                new Expression('IFNULL(MAX(af_upload.user_upload_enabled), 0) AS user_upload_enabled'),
                new Expression(
                    'GROUP_CONCAT(DISTINCT `af_upload`.`id`, \';\', `af_upload`.`user_upload_info` '
                    .'ORDER BY af_upload.user_upload_enabled DESC SEPARATOR \'|\') AS user_upload_info'
                )
            ])
            ->joinWith(
                [
                    // Files
                    'files f',

                    // User uploaded files
                    'userFiles uf',
					
					// Questionnaires has Questions table
					'giiQhq qhq',

                    // Answer Groups
                    'answerGroups ag' => function (\yii\db\ActiveQuery $query) {
                        $query->onCondition([ 'ag.archived' => false ]);
                    },

                    // Answer Fields
                    'answerGroups.answerFields af' => function (\yii\db\ActiveQuery $query) {
                        $query->onCondition([ 'af.archived' => false ]);
                    } ,
                    //start comments here
                 
                    'answerGroups.answerFields.answers a' =>
                        function (\yii\db\ActiveQuery $query) use ($questionnaireId, $answersQuestionnaireId) {
                            // Answers only for specific questionnaire
                            $questionnaireTemplate1 = Questionnaire::findIsFromTemplateById($questionnaireId);
                            $questionnaireTemplate2 = Questionnaire::findIsFromTemplateById($answersQuestionnaireId);
                            
                            if ($questionnaireTemplate1 && $questionnaireTemplate2) {
                                
                                $query->onCondition([
                                    'OR',
                                    [ '=', 'a.questionnaire_id', $questionnaireId],
                                    [ '=', 'a.questionnaire_id', $answersQuestionnaireId ]
                                ]);
                            }
                            
 
                            if ($companyId = (int)Yii::$app->session->get('companyId')) {
                                $query->andOnCondition([
                                    'OR',
                                    [
                                        'AND',
                                        [ '=', 'a.is_default', true ]
                                    ],
                                    [
                                        'AND',
                                        [ '=', 'a.company_id', $companyId ],
                                        [ '=', 'a.is_answered', true ]
                                    ]
                                ]);
                            } else {
                                $query->andOnCondition([ 'a.is_default' => true ]);
                            }
                        }  //end comment here
                ],
                true,
                'LEFT JOIN'
               
            )
            ->leftJoin(
                AnswerField::tableName() . ' af_upload',
                'af_upload.id = af.id AND af_upload.user_upload_enabled <> 0'
            )
            ->where([
                //'qe.questionnaire_id' => $questionnaireId,
				'qhq.questionnaire_id' => $questionnaireId,
                'qe.archived' => false
            ])
            ->orderBy(new Expression('IF(qhq.sort > 0, qhq.sort, 999999998) ASC, id ASC'))
            ->groupBy([
                'qe.id',
				'qhq.sort'
            ])
            ->cache(3600)
            ->all();

           

            /*

            return self::find()
            ->alias('qe')
            ->select([
                'qe.id',
                'qe.title',
                // Select only the necessary columns from 'qe' table
            ])
            ->with([
                'files',
                'userFiles',
                'giiQhq' => function (\yii\db\ActiveQuery $query) use ($questionnaireId) {
                    $query->andOnCondition(['questionnaire_id' => $questionnaireId]);
                },
                'answerGroups' => function (\yii\db\ActiveQuery $query) {
                    $query->andOnCondition(['archived' => false]);
                },
                'answerGroups.answerFields' => function (\yii\db\ActiveQuery $query) {
                    $query->andOnCondition(['archived' => false]);
                },
                'answerGroups.answerFields.answers' => function (\yii\db\ActiveQuery $query) use ($questionnaireId, $answersQuestionnaireId) {
                    // Answers only for specific questionnaire
                    $questionnaireTemplate1 = Questionnaire::findIsFromTemplateById($questionnaireId);
                    $questionnaireTemplate2 = Questionnaire::findIsFromTemplateById($answersQuestionnaireId);
                    
                    if ($questionnaireTemplate1 && $questionnaireTemplate2) {
                        $query->andOnCondition([
                            'OR',
                            ['=', 'questionnaire_id', $questionnaireId],
                            ['=', 'questionnaire_id', $answersQuestionnaireId]
                        ]);
                    }
                    
                    if ($companyId = (int)Yii::$app->session->get('companyId')) {
                        $query->andOnCondition([
                            'OR',
                            ['=', 'is_default', true],
                            [
                                'AND',
                                ['=', 'company_id', $companyId],
                                ['=', 'is_answered', true]
                            ]
                        ]);
                    } else {
                        $query->andOnCondition(['is_default' => true]);
                    }
                },
            ])
            ->andWhere(['qe.archived' => false])
            ->cache(3600) // Cache the result for 1 hour (adjust as needed)
            ->all();

            */
            


    }


    /**
     * Get all questions by their questionnaire id
     *
     * @param int $questionnaireId The questionnaire id, questions are linked with (eg. templates)
     * @param int $answersQuestionnaireId The questionnaire id answers have been made for (eg. questionnaires from
     * template)
     *
     * @return array|\yii\db\ActiveRecord[]|Question[]
     */
    public static function findQuestionsByQuestionnaireId2(int $questionnaireId, int $answersQuestionnaireId)
    {        
        // Get one single answer with needed properties

        //check if the questionnaire is a template or not

            return self::find()
            ->leftJoin(
                giiQHQ::tableName() . ' qhq',
                'questions.id = qhq.question_id'
            )
            ->where([
                //'qe.questionnaire_id' => $questionnaireId,
                'qhq.questionnaire_id' => $questionnaireId,
                'questions.archived' => false
            ])
            ->orderBy(new Expression('IF(qhq.sort > 0, qhq.sort, 999999998) ASC, id ASC'))
            ->groupBy([
                'questions.id',
                'qhq.sort'
            ])
            ->all();
        
           

           

  


    }


    
    /**
     * Get all questions by their questionnaire id
     *
     * @param int $questionnaireId The questionnaire id, questions are linked with (eg. templates)
     * @param int $answersQuestionnaireId The questionnaire id answers have been made for (eg. questionnaires from
     * template)
     *
     * @return array|\yii\db\ActiveRecord[]|Question[]
     */
    public static function findQuestionsByQuestionnaireIdWithLimit(int $questionnaireId, int $answersQuestionnaireId, int $limitBegin, int $limitEnd)
    {        
        // Get one single answer with needed properties
        
        return self::find()
            ->alias('qe')
            ->select([
                'qe.*',
                new Expression('IFNULL(MAX(af_upload.user_upload_enabled), 0) AS user_upload_enabled'),
                new Expression(
                    'GROUP_CONCAT(DISTINCT `af_upload`.`id`, \';\', `af_upload`.`user_upload_info` '
                    .'ORDER BY af_upload.user_upload_enabled DESC SEPARATOR \'|\') AS user_upload_info'
                )
            ])
            ->joinWith(
                [
                    // Files
                    'files f',

                    // User uploaded files
                    'userFiles uf',
					
					// Questionnaires has Questions table
					'giiQhq qhq',

                    // Answer Groups
                    'answerGroups ag' => function (\yii\db\ActiveQuery $query) {
                        $query->onCondition([ 'ag.archived' => false ]);
                    },

                    // Answer Fields
                    'answerGroups.answerFields af' => function (\yii\db\ActiveQuery $query) {
                        $query->onCondition([ 'af.archived' => false ]);
                    } ,
                    //start comment here
                    'answerGroups.answerFields.answers a' =>
                        function (\yii\db\ActiveQuery $query) use ($questionnaireId, $answersQuestionnaireId) {
                            // Answers only for specific questionnaire
                            $questionnaireTemplate1 = Questionnaire::findIsFromTemplateById($questionnaireId);
                            $questionnaireTemplate2 = Questionnaire::findIsFromTemplateById($answersQuestionnaireId);
                            
                            if ($questionnaireTemplate1 && $questionnaireTemplate2) {
                                
                                $query->onCondition([
                                    'OR',
                                    [ '=', 'a.questionnaire_id', $questionnaireId],
                                    [ '=', 'a.questionnaire_id', $answersQuestionnaireId ]
                                ]);
                            }
                            

                            if ($companyId = (int)Yii::$app->session->get('companyId')) {
                                $query->andOnCondition([
                                    'OR',
                                    [
                                        'AND',
                                        [ '=', 'a.is_default', true ]
                                    ],
                                    [
                                        'AND',
                                        [ '=', 'a.company_id', $companyId ],
                                        [ '=', 'a.is_answered', true ]
                                    ]
                                ]);
                            } else {
                                $query->andOnCondition([ 'a.is_default' => true ]);
                            }
                        } //end comment here
                ],
                true,
                'LEFT JOIN'
            )
            ->leftJoin(
                AnswerField::tableName() . ' af_upload',
                'af_upload.id = af.id AND af_upload.user_upload_enabled <> 0'
            )
            ->where([
                //'qe.questionnaire_id' => $questionnaireId,
				'qhq.questionnaire_id' => $questionnaireId,
                'qe.archived' => false
            ])
            ->orderBy(new Expression('IF(qhq.sort > 0, qhq.sort, 999999999) ASC, id ASC'))
            ->groupBy([
                'qe.id',
				'qhq.sort'
            ])
            ->limit($limitEnd)
            ->offset($limitBegin)
            ->all();
    }


    /**
     * Get questions with answer groups and answer fields by questionnaire
     *
     * @param int $questionnaireId
     * @return array|Question[]
     */
    public static function findQuestionsWithAnswerFields() : array
    {
        return self::find()
            ->alias('q')
            ->joinWith([
                'answerGroups ag' => function (\yii\db\ActiveQuery $query) {
                    $query->onCondition([
                            'AND',
                            [ '=', 'ag.archived', false ],
                            [ 'IN', 'ag.answer_type', AnswerGroup::ANSWER_TYPE_WITH_MULTIPLE_FIELDS ]
                        ]);
                },
                'answerGroups.answerFields af' => function (\yii\db\ActiveQuery $query) {
                    $query->select([
                            'af.id',
                            'af.answer_group_id',
                            'af.title'
                        ])
                        ->onCondition(['af.archived' => false]);
                },
                'category',
            ], true, 'INNER JOIN')
            ->where([ '=', 'q.archived', false ])
            ->asArray()
            ->all();
    }
	
	/**
     * Get the sorting no for the question
     *
     * @param int $questionnaireId
     * @param int $questionId
     * @return int
     */
    public function questionSortingNo(int $questionId, int $questionnaireId) : int
    {
        $row =  giiQHQ::find()
        ->where([
            'questionnaire_id' => $questionnaireId,
            'question_id' => $questionId
        ])
        ->asArray()->one();
        
        if ($row){
            return $row['sort'];
        }
        
        return 0;
    }

    /**
     * Check question visibility rules, if current question should be displayed according to relevant related answers
     * IMPORTANT! When changing this code, please read comments carefully and update them according to your changes
     *
	 * @param $questionnaire
     * @return bool
     */
    public function isVisibleByRule($questionnaire = NULL) : bool
    {
        // Visibility rules do not affect superadmins and admins
        if (!Yii::$app->session->get('companyId')) {
            return true;
        }

        // Get rules
        if ($questionnaire && $questionnaire->template_id)
        { 
			// check if this questionnaire is made from template then pass questionnaire object
            $rules = QuestionVisibilityRule::getRulesByQuestion($this->id, $questionnaire);
            //echo "<p> inside isVisibleByRule question id: ".$this->id." questionnaire_id: ".$questionnaire->id." </p>";
        }else{
            $rules = QuestionVisibilityRule::getRulesByQuestion($this->id);
            //echo "<p> inside isVisibleByRule question id: ".$this->id." </p>";
            //$rulesArray = \yii\helpers\ArrayHelper::toArray($rules);
            //var_dump($rulesArray);

           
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
                
                
               // var_dump($answerCandidate); 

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
                //echo "<p> giving true here! </p>";
                return true;

            }
        }

        // ... when we are here, this means there is no single defined group with a true value
        return false;
    }


    /**
     * Check if the current question has been answered by a user of the company of supplied or currently logged in user
     *
     * @param int $questionnaireId
     * @return bool
     */
    public function isAnsweredDebug(int $questionnaireId) : string
    {

     

        // Check if this question has an id (is not the case if new object)
        if (!$this->id) {
            //return "false - Check if this question has an id (is not the case if new object)";
            return 0;
        }

        // Check if we already answered this
        if ($this->isAnsweredDebug !== null) {
             //return " false -  Check if we already answered this";
             return $this->isAnsweredDebug;
        }

        // Get company ids
        if (!$companyId = Yii::$app->session->get('companyId')) {
            //return " false -  get company id";
            return false;
        }
        
        $questionnaireTemplate = Questionnaire::findIsFromTemplateById($questionnaireId);
        
        // Get one single answer with needed properties
        
        if ($questionnaireTemplate) {
            
          
            
            
            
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
                        "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$this->id}"
                        )
                        ->leftJoin(
                            QuestionsHasUserFiles::tableName() . ' quf',
                            "quf.question_id = {$this->id} AND ".
                            "quf.company_id = {$companyId} AND ".
                            "quf.questionnaire_id = {$questionnaireId}"
                            )
                            ->where([
                                'a.is_answered' => 1,
                                'a.questionnaire_id' => $questionnaireId
                            ])
                            ->andWhere(new Expression('a.user_id = cu.user_id'))
                            ->orderBy([
                                'af.user_upload_enabled' => SORT_DESC,
                                'quf.file_id' => SORT_DESC,
                            ])
                            ->limit(1)
                            ->asArray()
                            ->one();
                            
                           
                            
        }else{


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
                        "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$this->id}"
                        )
                        ->leftJoin(
                            QuestionsHasUserFiles::tableName() . ' quf',
                            "quf.question_id = {$this->id} AND ".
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
                            ->limit(1);
                        
                        Yii::info("get raw sql in case No Template");
                        Yii::info(VarDumper::export($answer->createCommand()->getRawSql()));
                            
                        //echo "<p> sql query in No Templates: ".$answer->createCommand()->getRawSql()."</p>";        
                            
            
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
                        "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$this->id}"
                        )
                        ->leftJoin(
                            QuestionsHasUserFiles::tableName() . ' quf',
                            "quf.question_id = {$this->id} AND ".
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
            
            Yii::info("case no Template");

                            
        }
        // Check if there are any answers
        if (!count((array)$answer)) {
            $this->isAnsweredDebug = false;
         
            //if ($this->id == 364){

            //    var_dump($answer);
            //}
            //return "false - Check if there are any answers";
            return false;
        }

        // Check required upload
        if ((int)$answer['user_upload_enabled'] !== AnswerField::UPLOAD_REQUIRED || $answer['file_id'] > 0) {
            $this->isAnsweredDebug = true;
            //return "true - check required updload";
            return true;
        }

        $this->isAnsweredDebug = false;
        //return "false - end of the function";
        return false;
    }



     /**
     * Check if the current question has been answered by a user of the company of supplied or currently logged in user
     *
     * @param int $questionnaireId
     * @return bool
     */
    public function isAnsweredLegacyDebug(int $questionnaireId) : string
    {

        Yii::info("inside isAnsweredLeagacyDebug");

        // Check if this question has an id (is not the case if new object)
        if (!$this->id) {
            //return "false - Check if this question has an id (is not the case if new object)";
            return 0;
        }

        // Check if we already answered this
        if ($this->isAnsweredLegacyDebug !== null) {
             //return " false -  Check if we already answered this";
             return $this->isAnsweredLegacyDebug;
        }

        // Get company ids
        if (!$companyId = Yii::$app->session->get('companyId')) {
            //return " false -  get company id";
            return false;
        }
        
        $questionnaireTemplate = Questionnaire::findIsFromTemplateById($questionnaireId);
        
        // Get one single answer with needed properties
        
        if ($questionnaireTemplate) {
            
            
            $answerDebug = Answer::find()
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
                        "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$this->id}"
                        )
                        ->leftJoin(
                            QuestionsHasUserFiles::tableName() . ' quf',
                            "quf.questionnaire_id = {$questionnaireId} AND quf.question_id = {$this->id} AND ".
                            "quf.company_id = {$companyId}"
                            )
                            ->where([
                                'a.is_answered' => 1,
                                'a.questionnaire_id' => $questionnaireId
                            ])
                            ->andWhere(new Expression('a.user_id = cu.user_id'))
                            ->orderBy([
                                'af.user_upload_enabled' => SORT_DESC,
                                'quf.file_id' => SORT_DESC,
                            ])
                            ->limit(1);
            

                                
            
            
            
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
                        "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$this->id}"
                        )
                        ->leftJoin(
                            QuestionsHasUserFiles::tableName() . ' quf',
                            "quf.questionnaire_id = {$questionnaireId} AND quf.question_id = {$this->id} AND ".
                            "quf.company_id = {$companyId}"
                            )
                            ->where([
                                'a.is_answered' => 1,
                                'a.questionnaire_id' => $questionnaireId
                            ])
                            ->andWhere(new Expression('a.user_id = cu.user_id'))
                            ->orderBy([
                                'af.user_upload_enabled' => SORT_DESC,
                                'quf.file_id' => SORT_DESC,
                            ])
                            ->limit(1)
                            ->asArray()
                            ->one();
                            
                            
                            Yii::info("case Template");
                            VarDumper::dump($answer);
                            Yii::info(VarDumper::export($answer));
                            
                            
        }else{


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
                        "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$this->id}"
                        )
                        ->leftJoin(
                            QuestionsHasUserFiles::tableName() . ' quf',
                            "quf.questionnaire_id = {$questionnaireId} AND quf.question_id = {$this->id} AND ".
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
                            ->limit(1);
                        
   
                            
            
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
                        "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$this->id}"
                        )
                        ->leftJoin(
                            QuestionsHasUserFiles::tableName() . ' quf',
                            "quf.questionnaire_id = {$questionnaireId} AND quf.question_id = {$this->id} AND ".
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
            

                            
        }
        // Check if there are any answers
        if (!count((array)$answer)) {
            $this->isAnsweredDebug = false;
         
            //if ($this->id == 364){

            //    var_dump($answer);
            //}
            //return "false - Check if there are any answers";
            return false;
        }

        // Check required upload
        if ((int)$answer['user_upload_enabled'] !== AnswerField::UPLOAD_REQUIRED || $answer['file_id'] > 0) {
            $this->isAnsweredDebug = true;
            //return "true - check required updload";
            return true;
        }

        $this->isAnsweredDebug = false;
        //return "false - end of the function";
        return false;
    }




     /**
     * Check if the current question has been answered by a user of the company of supplied or currently logged in user
     *
     * @param int $questionnaireId
     * @return bool
     */
    public function getUserFilesIfAnswered(int $questionnaireId) 
    {

       

        // Check if this question has an id (is not the case if new object)
        if (!$this->id) {
            //return "false - Check if this question has an id (is not the case if new object)";
            return false;
        }

     

        // Get company ids
        if (!$companyId = Yii::$app->session->get('companyId')) {
            //return " false -  get company id";
            return false;
        }
        
        $questionnaireTemplate = Questionnaire::findIsFromTemplateById($questionnaireId);
        
        // Get one single answer with needed properties
        
        if ($questionnaireTemplate) {
            
                                     
            
            
            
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
                        "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$this->id}"
                        )
                        ->leftJoin(
                            QuestionsHasUserFiles::tableName() . ' quf',
                            "quf.questionnaire_id = {$questionnaireId} AND quf.question_id = {$this->id} AND ".
                            "quf.company_id = {$companyId}"
                            )
                            ->where([
                                'a.is_answered' => 1,
                                'a.questionnaire_id' => $questionnaireId
                            ])
                            ->andWhere(new Expression('a.company_id = cu.company_id'))
                            ->orderBy([
                                'af.user_upload_enabled' => SORT_DESC,
                                'quf.file_id' => SORT_DESC,
                            ])
                            ->limit(1)
                            ->asArray()
                            ->one();
                            
                         
                            
                            
                            return $answer;


                            
                            
        }else{


     
                            
            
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
                        "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$this->id}"
                        )
                        ->leftJoin(
                            QuestionsHasUserFiles::tableName() . ' quf',
                            "quf.questionnaire_id = {$questionnaireId} AND quf.question_id = {$this->id} AND ".
                            "quf.company_id = {$companyId}"
                            )
                            ->where([
                                'a.is_answered' => 1
                            ])
                            ->andWhere(new Expression('a.company_id = cu.company_id'))
                            ->orderBy([
                                'af.user_upload_enabled' => SORT_DESC,
                                'quf.file_id' => SORT_DESC,
                            ])
                            ->limit(1)
                            ->asArray()
                            ->one();
            
           //case no template
         
            return $answer;
                            
        }
    
    }





    /**
     * Check if the current question has been answered by a user of the company of supplied or currently logged in user
     *
     * @param int $questionnaireId
     * @return bool
     */
    public function isAnswered(int $questionnaireId) : bool
    {
        // Check if this question has an id (is not the case if new object)
        if (!$this->id) {
            return false;
        }

        // Check if we already answered this
        if ($this->isAnswered !== null) {
            return $this->isAnswered;
        }

        // Get company ids
        if (!$companyId = Yii::$app->session->get('companyId')) {
            return false;
        }
        
        $questionnaireTemplate = Questionnaire::findIsFromTemplateById($questionnaireId);
        
        // Get one single answer with needed properties
        
        if ($questionnaireTemplate) {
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
                        "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$this->id}"
                        )
                        ->leftJoin(
                            QuestionsHasUserFiles::tableName() . ' quf',
                            "quf.question_id = {$this->id} AND ".
                            "quf.company_id = {$companyId} AND ".
                            "quf.questionnaire_id = {$questionnaireId}"
                            )
                            ->where([
                                'a.is_answered' => 1,
                                'a.questionnaire_id' => $questionnaireId
                            ])
                            ->andWhere(new Expression('a.company_id = '.$companyId))
                            ->orderBy([
                                'af.user_upload_enabled' => SORT_DESC,
                                'quf.file_id' => SORT_DESC,
                            ])
                            ->limit(1)
                            ->asArray()
                            ->one();
                            
        }else{
            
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
                        "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$this->id}"
                        )
                        ->leftJoin(
                            QuestionsHasUserFiles::tableName() . ' quf',
                            "quf.question_id = {$this->id} AND ".
                            "quf.company_id = {$companyId}"
                            )
                            ->where([
                                'a.is_answered' => 1
                            ])
                            ->andWhere(new Expression('a.company_id = '.$companyId))
                            ->orderBy([
                                'af.user_upload_enabled' => SORT_DESC,
                                'quf.file_id' => SORT_DESC,
                            ])
                            ->limit(1)
                            ->asArray()
                            ->one();
                      
        }
        // Check if there are any answers
        if (!count((array)$answer)) {
            $this->isAnswered = false;
            return false;
        }

        // Check required upload
        if ((int)$answer['user_upload_enabled'] !== AnswerField::UPLOAD_REQUIRED || $answer['file_id'] > 0) {
            $this->isAnswered = true;
            return true;
        }

        $this->isAnswered = false;
        return false;
    }

    /**
     * Check if the current question has been answered by a user of the company of supplied or currently logged in user - Old implementation
     *
     * @param int $questionnaireId
     * @return bool
     */
    public function isAnsweredLegacy(int $questionnaireId) : bool
    {
        // Check if this question has an id (is not the case if new object)
        if (!$this->id) {
            return false;
        }

        // Check if we already answered this
        if ($this->isAnswered !== null) {
            return $this->isAnswered;
        }

        // Get company ids
        if (!$companyId = Yii::$app->session->get('companyId')) {
            return false;
        }
        
        $questionnaireTemplate = Questionnaire::findIsFromTemplateById($questionnaireId);
        
        // Get one single answer with needed properties
        
        if ($questionnaireTemplate) {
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
                        "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$this->id}"
                        )
                        ->leftJoin(
                            QuestionsHasUserFiles::tableName() . ' quf',
                            "quf.questionnaire_id = {$questionnaireId} AND quf.question_id = {$this->id} AND ".
                            "quf.company_id = {$companyId}"
                            )
                            ->where([
                                'a.is_answered' => 1,
                                'a.questionnaire_id' => $questionnaireId
                            ])
                            ->andWhere(new Expression('a.user_id = cu.user_id'))
                            ->orderBy([
                                'af.user_upload_enabled' => SORT_DESC,
                                'quf.file_id' => SORT_DESC,
                            ])
                            ->limit(1)
                            ->asArray()
                            ->one();
                            
        }else{
            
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
                        "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$this->id}"
                        )
                        ->leftJoin(
                            QuestionsHasUserFiles::tableName() . ' quf',
                            "quf.questionnaire_id = {$questionnaireId} AND quf.question_id = {$this->id} AND ".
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
                      
        }
        // Check if there are any answers
        if (!count((array)$answer)) {
            $this->isAnswered = false;
            return false;
        }

        // Check required upload
        if ((int)$answer['user_upload_enabled'] !== AnswerField::UPLOAD_REQUIRED || $answer['file_id'] > 0) {
            $this->isAnswered = true;
            return true;
        }

        $this->isAnswered = false;
        return false;
    }

    /**
     * Archive questions with their answer groups and answer fields matching the condition
     *
     * @param $condition
     * @param bool $startTransaction
     *
     * @return mixed
     * @throws \yii\db\Exception
     */
    public static function archiveAll($condition, bool $startTransaction = true)
    {
        // Handle updates inside a transaction if case something failes
        if ($startTransaction) {
            $transaction = \Yii::$app->db->beginTransaction();
        }

        try {
            //throw new Exception("Fehler Fehler Fehler");
            // Get all answer groups mathing the condition
            $questions = self::findAll($condition);

            // Update answer groups
            foreach ($questions as $question) {
                // Archive answer fields of current answer group
                AnswerGroup::archiveAll(['question_id' => $question->id], false);

                // Archive answer group
                $question->archived = 1;
                $question->save();
            }

            // Submit transaction
            if ($startTransaction) {
                $transaction->commit();
            }

            return true;
        } catch (\Throwable $t) {
            Yii::error("Error during questions archiving with message {$t->getMessage()}");

            // Perform rollback if transaction started here
            if ($startTransaction) {
                $transaction->rollBack();
            }

            return $t->getMessage();
        }
    }

    /**
     * @param array $rules
     * @return array
     */
    public function handleVisibilityRulesUpdate(array $rules) : array
    {
        // Placeholder for rule ids and errors
        $ruleIds = [];
        $errors = [];

        try {
            // Get extracted rules that need to be updated
            if ($rulesUpdate = ArrayHelper::getValue($rules, 'update')) {
                // Ensure we got an array for update
                if (is_array($rulesUpdate)) {
                    // Get ids which rules to be updated
                    $ruleIds = array_keys($rulesUpdate);

                    // Update all rules
                    $errors = array_merge($errors, QuestionVisibilityRule::massUpdate($this->id, $rulesUpdate));
                }
            }

            // Delete all missing ids for question
            if (!is_array($ruleIds) || !QuestionVisibilityRule::deleteRulesForQuestion($this->id, $ruleIds)) {
                $errors[] = Yii::t('app', 'Es ist ein Fehler beim Löschen entfernter Regeln aufgetreten.');
            }

            if ($rulesCreate = ArrayHelper::getValue($rules, 'create')) {
                $errors = array_merge($errors, QuestionVisibilityRule::massCreate($this->id, $rulesCreate));
            }
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return [Yii::t('app', 'Es ist ein Speicherfehler aufgetreten.')];
        }

        return $errors;
    }

    /**
     * Handle files update
     *
     * @param array $saveFile Expects array with filenames
     * @param bool $userFile true if file is and user file. Default is false
     * @param int $questionnaireId
     * @return array
     */
    public function handleFilesUpdate(array $saveFile, bool $userFile = false, int $questionnaireId = 0) : array
    {
        $errors = [];

        if (count((array)$saveFile)) {
            foreach ($saveFile as $fileId) {
                // Check id
                if (empty($fileId) || (int)$fileId <= 0) {
                    continue;
                }

                // Get file
                $fileModel = File::findOne([ 'id' => $fileId ]);
                if (!$fileModel) {
                    $errors[] = Yii::t('app', 'Bitte laden Sie die Datei vor dem Speichern hoch.');
                    return $errors;
                }

                // Check user
                if ($fileModel->user_id !== Yii::$app->user->id) {
                    $errors[] = Yii::t('app', 'Sie haben nicht die Berechtigung, diese Datei zu speichern.');
                    return $errors;
                }

                // create needed object
                if ($userFile) {
                    // Get company id
                    $companyId = (int)Yii::$app->session->get('companyId');

                    // Check if file upload has already been registered
                    if ($this->checkUserFileLinkExistence($fileModel->id, $companyId)) {
                        continue;
                    }

                    // Create link
                    $questionFile = new QuestionsHasUserFiles([
                        'questionnaire_id' => ($questionnaireId) ? $questionnaireId : $this->questionnaire_id,
                        'question_id' => $this->id,
                        'file_id' => $fileModel->id,
                        'company_id' => $companyId
                    ]);
                } else {
                    // Check if file upload has already been registered
                    if ($this->checkFileLinkExistence($fileModel->id)) {
                        continue;
                    }

                    // Create link
                    $questionFile = new QuestionsHasFiles([
                        'question_id' => $this->id,
                        'file_id' => $fileModel->id
                    ]);
                }

                // Save file link
                if (!$questionFile->save()) {
                    return $errors = $questionFile->getErrorSummary(true);
                }
            }
        }

        return $errors;
    }

    /**
     * Check if questionnaires has files entry already exists
     *
     * @param int $fileId
     * @return bool
     */
    private function checkFileLinkExistence(int $fileId) : bool
    {
        return QuestionsHasFiles::find()
            ->where([
                'question_id' => $this->id,
                'file_id' => $fileId
            ])
            ->exists();
    }
	
	/**
     * Check if Questionnaires has Questions entry already exists
     *
     * @param int $questionId
     * @param int $questionnaireId
     * @return bool
     */
    public static function checkQuestionnairesHasQuestionsExistence(int $questionId, int $questionnaireId) : bool
    {
        return giiQHQ::find()
        ->where([
            'questionnaire_id' => $questionnaireId,
            'question_id' => $questionId
        ])
        ->exists();
    }

    /**
     * Check if questionnaires has user files entry already exists
     *
     * @param int $fileId
     * @param int $companyId
     * @return bool
     */
    private function checkUserFileLinkExistence(int $fileId, int $companyId) : bool
    {
        return QuestionsHasUserFiles::find()
            ->where([
                'question_id' => $this->id,
                'file_id' => $fileId,
                'company_id' => $companyId
            ])
            ->exists();
    }




}