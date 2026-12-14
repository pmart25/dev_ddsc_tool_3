<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;
use common\models\gii\QuestionnairesHasUsers;
use common\models\gii\CompaniesHasUsers;
use common\models\gii\ElearningAnswerFields as giiElearningAnswerFields;

/**
 * User model
 */
class ElearningAnswerField extends giiElearningAnswerFields
{
    /** User file upload status */
    const OPTION_TRUE  = 1;
    const OPTION_FALSE = 0;
    const OPTION_NORMAL = 2;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['answer_group_id'], 'required'],
            [['answer_group_id'], 'integer'],
            [['title'], 'string'],
            [['title'], 'trim'],
            [['encrypt_answer', 'archived'], 'boolean'],
            [
                ['answer_group_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => ElearningAnswerGroup::class,
                'targetAttribute' => ['answer_group_id' => 'id']
            ],
        ];
    }

 

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAnswers()
    {
        return $this->hasMany(ViewAnswersByCompany::class, ['answer_field_id' => 'id']);
    }

    /**
     * Find single answer field
     *
     * @param int $id
     * @return array|null|\yii\db\ActiveRecord|AnswerField
     */
    public static function findIdentity(int $id)
    {
        return AnswerField::find()
            ->where([
                'id' => $id,
                'archived' => 0
            ])
            ->limit(1)
            ->one();
    }
    
    /**
     * Check if answer field id exists
     *
     * @param int $fieldId
     * @param bool $includeArchived
     *
     * @return bool
     */
    public static function validateFieldById(int $fieldId, bool $includeArchived = false): bool
    {
        $query = self::find()->where(['id' => $fieldId]);

        // Filter archived answer fields
        if (!$includeArchived) {
            $query->andWhere(['archived' => false]);
        }

        return $query->exists();
    }

    /**
     * Validate array of field ids
     * Returns array with valid id's
     *
     * @param array $fieldIds
     *
     * @return array
     */
    public static function validateFieldsByIds(array $fieldIds): array
    {
        // Check if there are any fields
        if (!count((array)$fieldIds)) {
            return [];
        }

        // Prepare valid fields
        $validFields = [];

        // Check field ids
        foreach ($fieldIds as $fieldId) {
            // Catch data type error
            try {
                if (self::validateFieldById($fieldId)) {
                    // Add valid id to valid ids array
                    $validFields[] = $fieldId;
                }
            } catch (\Throwable $t) {
                // Nothing to do here
            }
        }

        // Return valid field ids
        return $validFields;
    }
    
    /**
     * Get selectable user file upload activations
     *
     * @return array
     */
    public static function getSelectableUserUpload() : array
    {
        return [
            self::OPTION_TRUE => Yii::t('app', 'True'),
            self::OPTION_FALSE => Yii::t('app', 'Falsch')
            //self::OPTION_NORMAL => Yii::t('app', 'Dateiupload erforderlich')
        ];
    }
    /**
     * Get selectable Answer Values for answers
     *
     * @return array
     */
    public static function getSelectableAnswerValues() : array
    {
        return [-10=>-10,-9=>-9,-8=>-8,-7=>-7,-6=>-6,-5=>-5,-4=>-4,-3=>-3,-2=>-2,-1=>-1,
            1=>1,2=>2,3=>3,4=>4,5=>5,6=>6,7=>7,8=>8,9=>9,10=>10];
    }
    /**
     * Create new answer field
     *
     * @param int $answerGroupId
     * @param string|null $title
     * @param int|null $answerStatus
     * @param string|null $answerHelp
     * @param bool $encryptAnswer
     *
     * @return AnswerField|null
     */
    public static function createAnswerField(
        int $answerGroupId,
        $answerStatus = null,
        $answerHelp = null,
        $title = null,
        bool $encryptAnswer = false
    ) {
        // Create new field object
        $answerField = new self();

        // Set properties
        $answerField->answer_group_id = $answerGroupId;
        $answerField->title = $title;
        $answerField->encrypt_answer = $encryptAnswer;
        $answerField->answer_status = (int)$answerStatus;
        $answerField->answer_info = $answerHelp;

        // Try to save the field
        $answerField->save();

        // Return the answer field
        // WARNING: Could include errors and may not be saved to the database
        return $answerField;
    }

    /**
     * Get all fields by their answer group
     *
     * @param int $answerGroupId
     * @param bool $includeArchived
     * @param bool $asArray
     *
     * @return array|\yii\db\ActiveRecord[]|AnswerField[]
     */
    public static function findFieldsByAnswerGroupId(int $answerGroupId)
    {
        return self::find()
            ->where([
                'answer_group_id' => $answerGroupId,
                'archived' => false
            ])
            ->all();
    }

    /**
     * Find last created answer of one user of the supplied users company to current answer field
     *
     * @param int $userId
     *
     * @return array|null|\yii\db\ActiveRecord
     */
    public function findAnswersByUserCompanyRelation(int $userId = 0)
    {
        // Get companies from supplied or current logged in user
        if ($userId > 0) {
            $companyIds = CompaniesHasUsers::findAll(['user_id' => $userId]);
        } elseif ($companyId = Yii::$app->session->get('companyId')) {
            $companyIds = [
                ['company_id' => $companyId]
            ];
        } else {
            $companyIds = CompaniesHasUsers::findAll(['user_id' => Yii::$app->user->id]);
        }

        // Get company ids as list
        $companyIds = ArrayHelper::map($companyIds, 'company_id', 'company_id');
        $companyIds = array_keys($companyIds);
        $companyIds = implode(',', $companyIds);

        // Get the user or default answer for this answer field
        $query = ViewAnswersByCompany::find()
            ->where(['answer_field_id' => $this->id])
            ->orderBy(['is_default' => SORT_ASC])
            ->limit(1);

        if (!empty($companyIds)) {
            $answer = $query->andWhere('company_id IS NULL OR company_id IN (' . $companyIds . ')')->one();

            // If the group has been answered we do not want the default answers
            if ($answer !== null && $answer->is_default && $answer->answer_group_has_answers) {
                return null;
            }
        } else {
            $answer = $query->andWhere('company_id IS NULL')->one();
        }

        return $answer;
    }

    /**
     * Archive all fields of answer group, that are not part of this array
     *
     * @param int $answerGroupId The answer group
     * @param array $fieldIds Answer fields you want to keep
     *
     * @return bool
     */
    public static function archiveAnswerFieldsByBlacklist(int $answerGroupId, array $fieldIds): bool
    {
        return self::archiveAll(
            [
                'AND',
                [
                    '=',
                    'answer_group_id',
                    $answerGroupId
                ],
                [
                    'NOT IN',
                    'id',
                    $fieldIds
                ]
            ]
        );
    }

    /**
     * Set archived flag true for all with condition
     *
     * @param $condition
     *
     * @return int
     */
    public static function archiveAll($condition)
    {
        return self::updateAll(['archived' => 1], $condition);
    }

    public static function deleteArchived()
    {
       $objectsToDelete = self::find()->where(['archived' => 1])->all();
       return $objectsToDelete->delete();
    }

    /**
     * Fetches all answer field questionnaire assignments for given company id
     *
     * @param $companyId
     * @return array
     */
    public static function getAnsweredQuestionnaireAssignmentsByCompanyId($companyId): array
    {
        $answeredAssignments = AnswerFieldHasQuestionnaire::find()
            ->alias('afq')
            ->innerJoin(
                ViewAnswersByCompany::tableName() . ' v_a',
                'afq.answer_field_id = v_a.answer_field_id'
            );

        // Filter by company
        if ($companyId > 0) {
            $answeredAssignments->innerJoin(
                CompaniesHasUsers::tableName() . ' cu',
                'cu.company_id = v_a.company_id'
            )->innerJoin(
                QuestionnairesHasUsers::tableName() . ' qu',
                'qu.users_id = cu.user_id'
            )->where([ 'v_a.company_id' => $companyId ]);
        }

        // Execute query
        $answeredAssignments = $answeredAssignments->asArray()->all();

        $assignmentsByQuestionnaire = [];
        if (count((array)$answeredAssignments) > 0) {
            foreach ($answeredAssignments as $answeredAssignment) {
                $assignmentsByQuestionnaire[$answeredAssignment['questionnaire_id']][]
                    = $answeredAssignment['answer_field_id'];
            }
        }

        return $assignmentsByQuestionnaire; // [questionnaireId => [answerFieldId, ...], ...]
    }
    
    /**
     * answerFields array shuffle before to display to the users, so that everytime Show different options
     *
     * @param array $answerFields
     * @return array
     */
    public static function answerFieldsShuffle( $answerFields ): array
    {
        $positiveAnswer = array();
        $negativeAnswer = array();
        $showAnswers    = array();
        $showID         = array();

        // total answers must be more then 4 and then choose from them 4 answers
        if ( is_array($answerFields) && count($answerFields) > 4 )
        {
            //shuffle($answerFields);
            foreach ($answerFields as $key => $answerField)
            {
                
                if($answerField->answer_status > 0)
                {
                    $positiveAnswer[] = $answerFields[$key];
                }else{
                    $negativeAnswer[] = $answerFields[$key];
                }                   
            }
            
            if (!empty($positiveAnswer) && count($positiveAnswer))
            {
                shuffle($positiveAnswer);
                $showAnswers[]    =   $positiveAnswer[0];
                $showID[]         =   $positiveAnswer[0]->id;
            }
            if (!empty($negativeAnswer) && count($negativeAnswer))
            {
                shuffle($negativeAnswer);
                $showAnswers[]    =   $negativeAnswer[0];
                $showID[]         =   $negativeAnswer[0]->id;
            }

            shuffle($answerFields);
            foreach ($answerFields as $key => $answerField)
            {
                if(is_array($showID) && count($showID) && !in_array($answerField->id, $showID) && count($showAnswers) < 4)
                {
                    $showAnswers[]    =   $answerFields[$key];
                }
                    
            }
            
            shuffle($showAnswers);
            return $showAnswers;
            
        }else {
            shuffle($answerFields);
            return $answerFields;
        }
        
    }
}
