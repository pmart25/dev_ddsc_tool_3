<?php

namespace common\models;

use Yii;
use yii\db\conditions\ExistsCondition;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use common\models\gii\CompaniesHasUsers;
use common\models\gii\QuestionVisibilityRules as giiQuestionVisibilityRules;

/**
 * Answer model
 */
class QuestionVisibilityRule extends giiQuestionVisibilityRules
{
    /** @var int CONNECTION_AND */
    const CONNECTION_AND = 1;

    /** @var int CONNECTION_OR */
    const CONNECTION_OR = 2;

    /** @var int VALUE_INACTIVE */
    const VALUE_INACTIVE = 0;

    /** @var int VALUE_ACTIVE */
    const VALUE_ACTIVE = 1;

    /** @var int|null $answers_count */
    public $answers_count;

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        return array_merge(parent::scenarios(), [
            self::SCENARIO_DEFAULT => ['question_id', 'answer_field_id', 'group', 'value', 'connection_type']
        ]);
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
            [['question_id', 'answer_field_id', 'group', 'value', 'connection_type'], 'required'],
            [['group'], 'in', 'range' => array_keys(self::getPossibleGroups())],
            [['value'], 'in', 'range' => array_keys(self::getPossibleValues())],
            [['connection_type'], 'in', 'range' => array_keys(self::getPossibleConnectionTypes())]
        ]);
    }

    /**
     * Get possible connection type values
     *
     * @return array
     */
    public static function getPossibleConnectionTypes() : array
    {
        return [
            self::CONNECTION_AND => Yii::t('app', 'UND'),
            self::CONNECTION_OR => Yii::t('app', 'ODER'),
        ];
    }

    /**
     * Get possible values for rule
     *
     * @return array
     */
    public static function getPossibleValues() : array
    {
        return [
            self::VALUE_INACTIVE => Yii::t('app', 'Nicht Aktiviert'),
            self::VALUE_ACTIVE => Yii::t('app', 'Aktiviert'),
        ];
    }

    /**
     * Get possible values for group field
     *
     * @return array
     */
    public static function getPossibleGroups() : array
    {
        return [
            1 => Yii::t('app', 'Gruppe 1'),
            2 => Yii::t('app', 'Gruppe 2'),
            3 => Yii::t('app', 'Gruppe 3'),
            4 => Yii::t('app', 'Gruppe 4'),
            5 => Yii::t('app', 'Gruppe 5'),
            6 => Yii::t('app', 'Gruppe 6'),
            7 => Yii::t('app', 'Gruppe 7'),
            8 => Yii::t('app', 'Gruppe 8'),
            9 => Yii::t('app', 'Gruppe 9'),
            10 => Yii::t('app', 'Gruppe 10'),
            11 => Yii::t('app', 'Gruppe 11'),
            12 => Yii::t('app', 'Gruppe 12'),
            13 => Yii::t('app', 'Gruppe 13'),
            14 => Yii::t('app', 'Gruppe 14'),
            15 => Yii::t('app', 'Gruppe 15'),
            16 => Yii::t('app', 'Gruppe 16'),
            17 => Yii::t('app', 'Gruppe 17'),
            18 => Yii::t('app', 'Gruppe 18'),
            19 => Yii::t('app', 'Gruppe 19'),
            20 => Yii::t('app', 'Gruppe 20')
        ];
    }

    /**
     * Get visibility rules by question with answer field and answers for company of current user
     *
     * @param int $questionId
	 * @param $questionnaire
     * @return array|QuestionVisibilityRule[]
     */
    public static function getRulesByQuestion(int $questionId, $questionnaire = NULL) : array
    {
        // Get company id
        $companyId = (int)Yii::$app->session->get('companyId');

        $subQuery = self::find()
            ->alias('qvr')
            ->joinWith(self::getJoins($companyId, $questionnaire))
            ->where([ 'qvr.question_id' => $questionId ])
            ->andWhere(['IS NOT', 'a_2.id', null]);

        // Add joins for answers count
        if ($companyId) {
            $subQuery->leftJoin(
                AnswerGroup::tableName() . ' ag_2',
                'ag_2.question_id = q.id AND ag_2.archived = 0'
            )->leftJoin(
                AnswerField::tableName() . ' af_2',
                'af_2.answer_group_id = ag_2.id AND af_2.archived = 0'
            )->leftJoin(
                Answer::tableName() . ' a_2',
                'a_2.answer_field_id = af_2.id AND a_2.is_answered = 1 AND a_2.user_id = cu.user_id'
            );
        }

        $query = self::find()
            ->alias('qvr')
            ->select([
                'qvr.*',
                // Add count when moderator/user hit's this method; count is needed for question visibility logic
                'answers_count' => $companyId ? new ExistsCondition('EXISTS', $subQuery) : new Expression('0'),
            ])
            ->joinWith(self::getJoins($companyId, $questionnaire))
            ->where([ 'qvr.question_id' => $questionId ])
            ->orderBy([
                'qvr.id' => SORT_ASC
            ])
            ->groupBy([
                'qvr.id'
            ]);

        return $query->all();
    }

    /**
     * Create multiple rules
     *
     * @param int $questionId
     * @param array $rules [[question_id, answer_field_id, group, value, connection_type],[questio..]]
     * @return array If errors occurred, messages in array, otherwise empty array
     */
    public static function massCreate(int $questionId, array $rules) : array
    {
        // Check if there are any rules
        if (!count((array)$rules)) {
            return [];
        }

        $errors = [];
        foreach ($rules as $id => $ruleData) {
            // Find the rule
            $rule = new self();
            $rule->load($rules, $id);
            $rule->question_id = $questionId;

            if (!$rule->save()) {
                $errors = array_merge($errors, $rule->getErrorSummary(true));
            }
        }

        return $errors;
    }

    /**
     * Update multiple rules
     * Array keys need to be the id of the rules to be updated
     *
     * @param int $questionId
     * @param array $rules [id => [question_id, answer_field_id, group, value, connection_type], id => [questio..]]
     * @return array If errors occurred, messages in array, otherwise empty array
     */
    public static function massUpdate(int $questionId, array $rules) : array
    {
        // Check if there are any rules
        if (!count((array)$rules)) {
            return [];
        }

        $errors = [];
        foreach ($rules as $id => $ruleData) {
            // Find the rule
            if ($rule = self::findOne([ 'id' => intval($id) ])) {
                $rule->load($rules, $id);
                $rule->question_id = $questionId;

                if (!$rule->save()) {
                    $errors = array_merge($errors, $rule->getErrorSummary(true));
                }
            }
        }

        return $errors;
    }

    /**
     * Delete all rules for single question except rule ids supplied to except
     *
     * @param int $questionId
     * @param int[] $except
     * @return bool
     */
    public static function deleteRulesForQuestion(int $questionId, array $except = []) : bool
    {
        try {
            // Ensure except ids are integer
            foreach ($except as $key => $id) {
                if (!intval($id)) {
                    unset($except[$key]);
                }
            }

            // Delete all rules for question where id is not inside except
            self::deleteAll([
                'AND',
                ['=', 'question_id', $questionId],
                ['NOT IN', 'id', $except]
            ]);
            return true;
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }

    /**
     * @param int $companyId
     * @param $questionnaire
     * @return \Closure[]
     */
    private static function getJoins(int $companyId, $questionnaire): array
    {
        return [
            'answerField af' => function (\yii\db\ActiveQuery $query) use ($companyId) {
                $query->onCondition(
                    [
                        'af.archived' => false
                    ]
                );

                // We need doubled company join: dump joinWith wouldn't let us left join companies before
                // answers but that's what we need here .. thank you *u*king yii.... for nothing....
                if ($companyId)
                {
                    $query->leftJoin(
                        CompaniesHasUsers::tableName() . ' cu',
                        "cu.company_id = {$companyId}"
                    );
                }
            },
            'answerField.answers a' => function (\yii\db\ActiveQuery $query) use ($companyId, $questionnaire) {
                if ($companyId)
                {
                    // This company join is needed so yii can do it in it's subquery ... yaaay
                    $query->leftJoin(
                        CompaniesHasUsers::tableName() . ' cu',
                        "cu.company_id = {$companyId}"
                    )->andOnCondition(
                        [
                            'OR',
                            ['=', 'a.company_id', new Expression('cu.company_id')],
                            ['=', 'a.is_default', 1],
                        ]
                    );

                    // check if questionnaire is made from template
                    if ($questionnaire && $questionnaire->template_id)
                    {
                        $query->andOnCondition(
                            [
                                'a.questionnaire_id' => $questionnaire->id
                            ]
                        );
                    }

                } else
                {
                    $query->onCondition(
                        [
                            'a.is_default' => 1
                        ]
                    );
                }
            },
            'answerField.answerGroup.question q' => function (\yii\db\ActiveQuery $query) {
                $query->onCondition(['q.archived' => false]);
            }
        ];
    }
}
