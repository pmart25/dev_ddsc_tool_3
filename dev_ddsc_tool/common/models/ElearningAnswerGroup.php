<?php
namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;
use common\models\gii\ElearningAnswerGroups as giiElearningAnswerGroups;

/**
 * User model
 */
class ElearningAnswerGroup extends giiElearningAnswerGroups
{
    /** @var int ANSWER_TYPE_TEXT */
    const ANSWER_TYPE_TEXT = 1;

    /** @var int ANSWER_TYPE_TEXTAREA -- Will probably come in the future */
    //const ANSWER_TYPE_TEXTAREA = 2;

    /** @var int ANSWER_TYPE_DROPDOWN */
    const ANSWER_TYPE_DROPDOWN = 3;

    /** @var int ANSWER_TYPE_RADIO */
    const ANSWER_TYPE_RADIO = 4;

    /** @var int ANSWER_TYPE_CHECKBOX */
    const ANSWER_TYPE_CHECKBOX = 5;

    /** @var array ANSWER_TYPE_WITH_MULTIPLE_FIELDS Defines which answer types can have multiple fields */
    const ANSWER_TYPE_WITH_MULTIPLE_FIELDS = [
        self::ANSWER_TYPE_DROPDOWN,
        self::ANSWER_TYPE_RADIO,
        self::ANSWER_TYPE_CHECKBOX
    ];

    /** @var string SCENARIO_FORM_CREATE */
    const SCENARIO_FORM_CREATE = 'scenarioFormCreate';

    /** @var string SCENARIO_FORMUPDATE */
    const SCENARIO_FORM_UPDATE = 'scenarioFormUpdate';

    /** @var bool $changedFieldType Deletes existing fields on fields update if true */
    public $changedFieldType = false;

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        $scenarios = parent::scenarios();

        $scenarios[self::SCENARIO_FORM_CREATE] = [ 'question_id', 'answer_type' ];
        $scenarios[self::SCENARIO_FORM_UPDATE] = [ 'answer_type' ];

        return $scenarios;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElearningAnswerFields()
    {
        return $this->hasMany(ElearningAnswerField::class, ['answer_group_id' => 'id']);
    }

    /**
     * Get all available answer types
     *
     * @return array
     */
    public static function getAnswerTypes(): array
    {
        return [
            //self::ANSWER_TYPE_TEXT     => Yii::t('app', 'Textfeld'),
           // self::ANSWER_TYPE_DROPDOWN => Yii::t('app', 'Dropdown'),
            //self::ANSWER_TYPE_RADIO    => Yii::t('app', 'Radiobuttons'),
            self::ANSWER_TYPE_CHECKBOX => Yii::t('app', 'Checkboxen'),
        ];
    }

    /**
     * Find answer group with question and answer fields
     *
     * @param int $answerGroupId
     * @return array|\yii\db\ActiveRecord|AnswerGroup
     */
    public static function findElearningAnswerGroupById(int $answerGroupId)
    {
        return self::find()
            ->where([ 'id' => $answerGroupId ])
            ->limit(1)
            ->one();
    }

    /**
     * Get new or if available existing answer group by question id
     *
     * @param $questionId
     *
     * @return array|AnswerGroup|null|\yii\db\ActiveRecord
     */
    public static function ensureAnswerGroupForQuestionId($questionId)
    {
        if ($answerGroup = self::findAnswerGroupByQuestionId($questionId)) {
            return $answerGroup;
        }

        return new self();
    }

    /**
     * Find single answer group by question id
     *
     * @param int $questionId
     *
     * @return array|null|\yii\db\ActiveRecord|AnswerGroup
     */
    public static function findAnswerGroupByQuestionId($questionId)
    {
        return self::find()
            ->alias('ag')
            ->where([
                'ag.question_id' => $questionId,
                'ag.archived' => false
            ])
            ->joinWith([
                'elearningAnswerFields af' => function (\yii\db\ActiveQuery $query) {
                    $query->onCondition([ 'af.archived' => false ]);
                }
            ])
            ->limit(1)
            ->one();
    }

    /**
     * Get all fields by their answer group
     *
     * @param int $questionId
     * @param bool $includeArchived
     * @param bool $asArray
     *
     * @return array|\yii\db\ActiveRecord[]|AnswerGroup[]
     */
    public static function findGroupsByQuestionId(int $questionId)
    {
        return self::find()
            ->where([
                'question_id' => $questionId,
                'archived' => false
            ])
            ->all();
    }

    /**
     * Archive answer groups matching the condition with their answer fields
     *
     * @param $condition
     * @param bool $startTransaction
     *
     * @return bool
     * @throws \yii\db\Exception
     */
    public static function archiveAll($condition, bool $startTransaction = true)
    {
        // Handle updates inside a transaction if case something failes
        if ($startTransaction) {
            $transaction = \Yii::$app->db->beginTransaction();
        }

        try {
            // Get all answer groups mathing the condition
            $answerGroups = self::findAll($condition);

            // Update answer groups
            foreach ($answerGroups as $answerGroup) {
                // Archive answer fields of current answer group
                AnswerField::archiveAll([ 'answer_group_id' => $answerGroup->id ]);

                // Archive answer group
                $answerGroup->archived = true;
                $answerGroup->save();
            }

            // Submit transaction
            if ($startTransaction) {
                $transaction->commit();
            }

            return true;
        } catch (\Throwable $t) {
            Yii::error("Error during answer groups archiving with message {$t->getMessage()}");

            // Perform rollback if transaction started here
            if ($startTransaction) {
                $transaction->rollBack();
            }

            return false;
        }
    }

    /**
     * Handle answer fields update
     *
     * @param array $fields Expects array like [new => [title a, title b], update => [ id2 => title c, id42 => title d]]
     * @param array $fieldQuestionnaireRelationIds
     * @param array $userUploadEnabled
     * @param array $userUploadHelp
     *
     * @return array
     */
    public function handleAnswerFieldsUpdate(
        $fields,
        &$fieldQuestionnaireRelationIds,
        $answerStatus,
        $answerHelp
    ) : array {
        // Clear existing answer fields if field type changed
        if ($this->changedFieldType === true) {
            AnswerField::archiveAll([ 'answer_group_id' => $this->id ]);
        }

        // Handle fields based on field type
        switch ($this->answer_type) {

            /*
             * Dropdown, radio or checkbox with options
             */

            //case self::ANSWER_TYPE_DROPDOWN:
            case self::ANSWER_TYPE_RADIO:
            case self::ANSWER_TYPE_CHECKBOX:
                // Handle existing fields and catch errors
                $errors = $this->handleExistingAnswerFields(
                ArrayHelper::getValue($fields, 'update'),
                $answerStatus,
                $answerHelp
                );
                
                // Handle new fields and catch errors
                $errors = array_merge(
                    $this->handleNewAnswerFields(
                        ArrayHelper::getValue($fields, 'create'),
                        $fieldQuestionnaireRelationIds,
                        $answerStatus,
                        $answerHelp
                    ),
                    $errors
                );

                // Return catched errors
                return $errors;
                break;

            /*
             * Unknown field type
             */

            default:
                return [ Yii::t('app', 'Es wurde eine unbekannte Antwortoption ausgewählt.') ];
                break;
        }
    }

    /**
     * Update fields
     *
     * @param array $fields
     * @param array $userUploadEnabled
     * @param array $userUploadHelp
     *
     * @return array
     */
    private function handleExistingAnswerFields($fields, $answerStatus, $answerHelp) : array
    {
        // Check if fields is a array
        if (!is_array($fields)) {
            return [];
        }

        // Validate field ids
        $fieldIds = array_keys($fields);
        $validFieldIds = ElearningAnswerField::validateFieldsByIds($fieldIds);

        // Archive by user deleted fields
        ElearningAnswerField::archiveAnswerFieldsByBlacklist($this->id, $validFieldIds);
        //ElearningAnswerField::deleteAll(['archived' => 1]);

        // Get answer fields for update
        $answerFields = ElearningAnswerField::findFieldsByAnswerGroupId($this->id);

        // Update answer fields
        $errors = [];
        foreach ($answerFields as $answerField) {
            $answerField->title = ArrayHelper::getValue($fields, $answerField->id);
            $answerField->answer_status = (int)ArrayHelper::getValue($answerStatus, $answerField->id);
            $answerField->answer_info = ArrayHelper::getValue($answerHelp, $answerField->id);
            $answerField->save();

            // Catch errors
            if (count((array)$answerField->getErrorSummary(true))) {
                $errors = array_merge($errors, $answerField->getErrorSummary(true));
            }
        }

        // Return errors; if no errors occurred, empty array is returned
        return $errors;
    }

    /**
     * Create new fields from array
     *
     * @param array $fields
     * @param array $fieldQuestionnaireRelationIds
     * @param array $userUploadEnabled
     * @param array $userUploadHelp
     *
     * @return array
     */
    private function handleNewAnswerFields(
        $fields,
        &$fieldQuestionnaireRelationIds,
        $answerStatus,
        $answerHelp
    ) : array {
        // Check if fields is a array
        if (!is_array($fields)) {
            return [];
        }

        // Insert new answer fields
        $errors = [];
        foreach ($fields as $fieldUuid => $field) {
            // Create field
            $createdField = ElearningAnswerField::createAnswerField(
                $this->id,
                ArrayHelper::getValue($answerStatus, $fieldUuid),
                ArrayHelper::getValue($answerHelp, $fieldUuid),
                $field,
                false
            );

            // Preserve errors
            if (count((array)$createdField->getErrorSummary(true))) {
                $errors = array_merge($errors, $createdField->getErrorSummary(true));
            }

            // save reference between uuid and id
            $fieldQuestionnaireRelationIds[$fieldUuid] = $createdField->id;
        }

        // Return errors
        return $errors;
    }
}
