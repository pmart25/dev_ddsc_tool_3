<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use common\models\gii\CompaniesHasUsers;
use common\models\gii\ElearningQuestions as giiElearningQuestions;
use common\models\gii\ElearningAnswerGroups;

/**
 * Question model
 */
class ElearningQuestion extends giiElearningQuestions
{
    /** @var string SCENARIO_FORM_CREATE */
    const SCENARIO_FORM_CREATE = 'scenarioFormCreate';

    /** @var string SCENARIO_FORM_UPDATE */
    const SCENARIO_FORM_UPDATE = 'scenarioFormUpdate';

    /** @var int $count_answers */
    public $count_answers;

    /** @var int $count_default_answers */
    public $count_default_answers;

    /** @var null|bool $isAnswered Cache response of isAnswered method */
    private $isAnswered = null;

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        $scenarios = parent::scenarios();

        $scenarios[self::SCENARIO_FORM_CREATE] = ['elearning_id', 'title', 'wissen_frage', 'main_question'];
        $scenarios[self::SCENARIO_FORM_UPDATE] = ['title', 'wissen_frage', 'main_question'];

        return $scenarios;
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
            [['wissen_frage'], 'required'],
            [['wissen_frage'], 'string', 'max' => 500000],
            [['title'], 'string', 'max' => 1000000],
        ]);
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return array_merge(parent::attributeLabels(), [
            'title' => Yii::t('app', 'Frage'),
            'wissen_frage' => Yii::t('app', 'Wissen frage'),
            'main_question' => Yii::t('app', 'Hauptfrage'),
            'created_at' => Yii::t('app', 'Erstellt am'),
            'updated_at' => Yii::t('app', 'Aktualisiert am'),
            'archived' => Yii::t('app', 'Archiviert'),
        ]);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElearningAnswerGroups()
    {
        return $this->hasMany(ElearningAnswerGroups::class, ['question_id' => 'id']);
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
     * Get All question of this elearning id
     *
     * @param int $elearningId
     *
     * @return array|\yii\db\ActiveRecord[]|self
     */
    public static function findAllQuestionsByElearningId(int $elearningId)
    {
        return self::find()
        ->where(['elearning_id' => $elearningId, 'archived' => false])
        ->asArray()
        ->all();
    }
    /**
     * Get All Related question to this main questions by question id and elearning id
     *
     * @param int $questionId
     * @param int $elearningId
     *
     * @return array|\yii\db\ActiveRecord[]|self
     */
    public static function findAllRelatedQuestionsById(int $elearningId, int $questionId)
    {
        return self::find()
        ->where(['elearning_id' => $elearningId, 'main_question' => $questionId])
        ->asArray()
        ->all();
    }
    
    /**
     * Get All main questions by elearning id
     *
     * @param int $elearningId
     *
     * @return array|\yii\db\ActiveRecord[]|self
     */
    public static function findAllMainQuestionsByElearningId(int $elearningId, int $questionID = 0)
    {

       
        $questions = self::find()
                        ->where(['elearning_id' => $elearningId, 'main_question' => 0])
                        ->andWhere(['!=','id', $questionID])
                        ->orderBy(['sort' => SORT_ASC])
                        ->asArray()
                        ->all();
                        
        return ArrayHelper::map($questions, 'id', 'wissen_frage');
    }

    /**
     * Get all questions by their elearning id
     *
     * @param int $elearningId The elearning id, questions are linked with (eg. templates)
     * @param int $answersElearningId The elearning id answers have been made for (eg. elearnings from
     * template)
     *
     * @return array|\yii\db\ActiveRecord[]|Question[]
     */
    public static function findQuestionsByQuestionnaireId(int $elearningId, int $answersElearningId)
    {
        return self::find()
            ->alias('qe')
            ->select([
                'qe.*'
            ])
            ->joinWith(
                [
                    // Answer Groups
                    'elearningAnswerGroups ag' => function (\yii\db\ActiveQuery $query) {
                        $query->onCondition([ 'ag.archived' => false ]);
                    },

                    // Answer Fields
                    'elearningAnswerGroups.elearningAnswerFields af' => function (\yii\db\ActiveQuery $query) {
                        $query->onCondition([ 'af.archived' => false ]);
                    },
                    'elearningAnswerGroups.elearningAnswerFields.elearningAnswers a' =>
                        function (\yii\db\ActiveQuery $query) use ($elearningId, $answersElearningId) {
                            // Answers only for specific elearning
                            $query->onCondition([
                                'OR',
                                [ '=', 'a.elearning_id', $answersElearningId],
                                [ '=', 'a.elearning_id', $elearningId ]
                            ]);                          
                        }
                ],
                true,
                'LEFT JOIN'
            )
            ->where([
                'qe.elearning_id' => $elearningId,
                'qe.archived' => false
            ])
            ->orderBy(new Expression('IF(qe.sort > 0, qe.sort, 999999999) ASC, id ASC'))
            ->groupBy([
                'qe.id'
            ])
            ->all();
    }
    /**
     * Get all main questions by their elearning id
     *
     * @param int $elearningId The elearning id, questions are linked with (eg. templates)
     * @param int $answersElearningId The elearning id answers have been made for (eg. elearnings from
     * template)
     *
     * @return array|\yii\db\ActiveRecord[]|Question[]
     */
    public static function findMainQuestionsByQuestionnaireId(int $elearningId, int $answersElearningId)
    {
        return self::find()
        ->alias('qe')
        ->select([
            'qe.*'
        ])
        ->joinWith(
            [
                // Answer Groups
                'elearningAnswerGroups ag' => function (\yii\db\ActiveQuery $query) {
                $query->onCondition([ 'ag.archived' => false ]);
                },
                
                // Answer Fields
                'elearningAnswerGroups.elearningAnswerFields af' => function (\yii\db\ActiveQuery $query) {
                $query->onCondition([ 'af.archived' => false ]);
                
                },
                'elearningAnswerGroups.elearningAnswerFields.elearningAnswers a' =>
                function (\yii\db\ActiveQuery $query) use ($elearningId, $answersElearningId) {
                    // Answers only for specific elearning
                    $user = Yii::$app->user->identity->getId();
                    $query->onCondition([
                        'AND',
                        [ '=', 'a.elearning_id', $elearningId],
                        [ '=', 'a.user_id', $user ]
                    ]);
                    
                    $query->onCondition([ 'a.archived' => false ]);
                }
                ],
                true,
                'LEFT JOIN'
                    )
                    ->where([
                        'qe.elearning_id' => $elearningId,
                        'qe.archived' => false,
                        'qe.main_question' => false
                    ])
                    ->orderBy(new Expression('IF(qe.sort > 0, qe.sort, 999999999) ASC, id ASC'))
                    ->groupBy([
                        'qe.id'
                    ])
                    ->all();
    }
    /**
     * Get all Sub questions by their elearning id
     *
     * @param int $elearningId The elearning id, questions are linked with (eg. templates)
     * @param int $answersElearningId The elearning id answers have been made for (eg. elearnings from
     * template)
     *
     * @return array|\yii\db\ActiveRecord[]|Question[]
     */
    public static function findSubQuestionsByQuestionnaireId(int $elearningId, int $answersElearningId)
    {
        return self::find()
        ->alias('qe')
        ->select([
            'qe.*'
        ])
        ->joinWith(
            [
                // Answer Groups
                'elearningAnswerGroups ag' => function (\yii\db\ActiveQuery $query) {
                $query->onCondition([ 'ag.archived' => false ]);
                },
                
                // Answer Fields
                'elearningAnswerGroups.elearningAnswerFields af' => function (\yii\db\ActiveQuery $query) {
                $query->onCondition([ 'af.archived' => false ]);
                
                },
                'elearningAnswerGroups.elearningAnswerFields.elearningAnswers a' =>
                function (\yii\db\ActiveQuery $query) use ($elearningId, $answersElearningId) {
                    // Answers only for specific elearning
                    $user = Yii::$app->user->identity->getId();
                    $query->onCondition([
                        'AND',
                        [ '=', 'a.elearning_id', $elearningId],
                        [ '=', 'a.user_id', $user ]
                    ]);
                    
                    $query->onCondition([ 'a.archived' => false ]);
                }
                ],
                true,
                'LEFT JOIN'
                    )
                    ->where([
                        'AND',
                        [ '=', 'qe.archived', false ],
                        [ '=', 'qe.elearning_id', $elearningId ],
                        [ '!=', 'qe.main_question', 0 ]
                    ])
                    ->orderBy(new Expression('IF(qe.sort > 0, qe.sort, 999999999) ASC, id ASC'))
                    ->groupBy([
                        'qe.id'
                    ])
                    ->all();
    }
    
    /**
     * Get Single question by questionID and by their elearning id
     *
     * @param int $elearningId The elearning id, questions are linked with (eg. templates)
     * @param int $answersElearningId The elearning id answers have been made for (eg. elearnings from
     * template)
     *
     * @return array|\yii\db\ActiveRecord[]|Question[]
     */
    public static function findQuestionByQuestionnaireId(int $elearningId, int $questionID)
    {
        return self::find()
        ->alias('qe')
        ->select([
            'qe.*'
        ])
        ->joinWith(
            [
                // Answer Groups
                'elearningAnswerGroups ag' => function (\yii\db\ActiveQuery $query) {
                $query->onCondition([ 'ag.archived' => false ]);
                },
                
                // Answer Fields
                'elearningAnswerGroups.elearningAnswerFields af' => function (\yii\db\ActiveQuery $query) {
                $query->onCondition([ 'af.archived' => false ]);
                
                },
                'elearningAnswerGroups.elearningAnswerFields.elearningAnswers a' =>
                function (\yii\db\ActiveQuery $query) use ($elearningId, $questionID) {
                    // Answers only for specific elearning
                    $user = Yii::$app->user->identity->getId();
                    $query->onCondition([
                        'AND',
                        [ '=', 'a.elearning_id', $elearningId],
                        [ '=', 'a.user_id', $user ]
                    ]);
                    
                    $query->onCondition([ 'a.archived' => false ]);
                }
                ],
                true,
                'LEFT JOIN'
                    )
                    ->where([
                        'AND',
                        [ '=', 'qe.archived', false ],
                        [ '=', 'qe.elearning_id', $elearningId ],
                        [ '=', 'qe.id', $questionID ]
                    ])
                    ->groupBy([
                        'qe.id'
                    ])
                    ->one();
    }
    
    /**
     * Get questions with answer groups and answer fields by elearning
     *
     * @param int $elearningId
     * @return array|Question[]
     */
    public static function findQuestionsWithAnswerFields(int $elearningId) : array
    {
        return self::find()
            ->alias('q')
            ->joinWith([
                'elearningAnswerGroups ag' => function (\yii\db\ActiveQuery $query) {
                    $query->onCondition([
                            'AND',
                            [ '=', 'ag.archived', false ],
                            [ 'IN', 'ag.answer_type', ElearningAnswerGroup::ANSWER_TYPE_WITH_MULTIPLE_FIELDS ]
                        ]);
                },
                'elearningAnswerGroups.elearningAnswerFields af' => function (\yii\db\ActiveQuery $query) {
                    $query->select([
                            'af.id',
                            'af.answer_group_id',
                            'af.title',
                            'af.wissen_frage'
                        ])
                        ->onCondition(['af.archived' => false]);
                }
            ], true, 'INNER JOIN')
            ->where([
                'AND',
                [ '=', 'q.archived', false ],
                [ '=', 'q.elearning_id', $elearningId ]
            ])
            ->asArray()
            ->all();
    }

    /**
     * Check question visibility rules, if current question should be displayed according to relevant related answers
     * IMPORTANT! When changing this code, please read comments carefully and update them according to your changes
     *
     * @return bool
     */
    public function isVisibleByRule() : bool
    {
        // Visibility rules do not affect superadmins and admins
        if (!Yii::$app->session->get('companyId')) {
            return true;
        }

        // Get rules
        $rules = QuestionVisibilityRule::getRulesByQuestion($this->id);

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

    /**
     * Check if the current question has been answered by a user of the company of supplied or currently logged in user
     *
     * @param int $elearningId
     * @return bool
     */
    public function isAnswered(int $elearningId) : bool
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

        // Get one single answer with needed properties
        $answer = ElearningAnswer::find()
            ->alias('a')
            ->select([
                'a.id'
            ])
            ->innerJoin(
                CompaniesHasUsers::tableName() . ' cu',
                "cu.company_id = {$companyId}"
            )
            ->innerJoin(
                ElearningAnswerField::tableName() . ' af',
                'af.id = a.answer_field_id AND af.archived = 0'
            )
            ->where([
                'a.is_answered' => 1,
                'a.elearning_id' => $elearningId
            ])
            ->andWhere(new Expression('a.user_id = cu.user_id'))
            ->limit(1)
            ->asArray()
            ->one();

        // Check if there are any answers
        if (!count((array)$answer)) {
            $this->isAnswered = false;
            return false;
        }

        $this->isAnswered = false;
        return false;
    }
    /**
     * Check if the current question has been answered by a user of the company of supplied or currently logged in user
     *
     * @param int $elearningId
     * @return bool
     */
    public function isUserAnswered(int $elearningId) : bool
    {
        // Check if this question has an id (is not the case if new object)
        if (!$this->id) {
            return false;
        }
        $user = Yii::$app->user->identity->getId();
        // Get one single answer with needed properties
        $answer = ElearningAnswer::find()
        ->alias('a')
        ->select([
            'a.id'
        ])
        ->innerJoin(
            ElearningAnswerField::tableName() . ' af',
            'af.id = a.answer_field_id AND af.archived = 0'            
            )
        ->innerJoin(
            ElearningAnswerGroup::tableName() . ' ag',
            "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$this->id}"
            )
        ->where([
            'a.archived' => false,
            'a.elearning_id' => $elearningId
                ])
        ->andWhere(new Expression('a.user_id ='.$user))
        ->limit(1)
        ->asArray()
        ->one();
                
                // Check if there are any answers
                if (!count((array)$answer)) {
                    $this->isAnswered = false;
                    return false;
                }else{
                    $this->isAnswered = true;
                    return true;
                } 
    }


      /**
     * Check if the current question has been answered by a user of the company of supplied by user ID
     *
     * @param int $elearningId
     * @return bool
     */
    public function isUserIdAnswered(int $elearningId, int $userId) : bool
    {
        // Check if this question has an id (is not the case if new object)
        if (!$this->id) {
            return false;
        }
        $user = $userId;
        // Get one single answer with needed properties
        $answer = ElearningAnswer::find()
        ->alias('a')
        ->select([
            'a.id'
        ])
        ->innerJoin(
            ElearningAnswerField::tableName() . ' af',
            'af.id = a.answer_field_id AND af.archived = 0'            
            )
        ->innerJoin(
            ElearningAnswerGroup::tableName() . ' ag',
            "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$this->id}"
            )
        ->where([
            'a.archived' => false,
            'a.elearning_id' => $elearningId
                ])
        ->andWhere(new Expression('a.user_id ='.$user))
        ->limit(1)
        ->asArray()
        ->one();
                
                // Check if there are any answers
                if (!count((array)$answer)) {
                    $this->isAnswered = false;
                    return false;
                }else{
                    $this->isAnswered = true;
                    return true;
                } 
    }
    
    /**
     * Check if the current question has been answered by a user 
     *
     * @param int $elearningId
     * @param int $questionId
     * @return bool
     */
    public static function userQuestionAnswers(int $elearningId, int $questionId) : array
    {

        $user = Yii::$app->user->identity->getId();
        // Get one single answer with needed properties
        $answer = ElearningAnswer::find()
        ->alias('a')
        ->select([
            'a.id',
            'a.value',
            'a.is_answered',
        ])
        ->innerJoin(
            ElearningAnswerField::tableName() . ' af',
            'af.id = a.answer_field_id AND af.archived = 0'
            )
        ->innerJoin(
            ElearningAnswerGroup::tableName() . ' ag',
            "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$questionId}"
            )
        ->where([
            'a.archived' => false,
            'a.elearning_id' => $elearningId,
            'a.user_id' => $user
        ])
        ->asArray()
        ->all();
                
        // Check if there are any answers
        if (!count((array)$answer)) {
            return array();
        }else{
            return $answer;
        }        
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
                ElearningAnswerGroup::archiveAll(['question_id' => $question->id], false);

                // Archive answer group
                $question->archived = true;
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
}
