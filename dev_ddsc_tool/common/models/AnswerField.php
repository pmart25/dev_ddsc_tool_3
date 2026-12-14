<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;
use common\models\gii\QuestionnairesHasUsers;
use common\models\gii\CompaniesHasUsers;
use common\models\gii\AnswerFields as giiAnswerFields;
use common\models\AnswerGroups;
use common\models\Questions;
use yii\db\Expression;

/**
 * 
 * User model
 */
class AnswerField extends giiAnswerFields
{
    /** User file upload status */
    const UPLOAD_DISABLED  = 0;
    const UPLOAD_OPTIONAL = 1;
    const UPLOAD_REQUIRED = 2;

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
                'targetClass' => AnswerGroup::class,
                'targetAttribute' => ['answer_group_id' => 'id']
            ],
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAnswerFieldQuestionnaires()
    {
        return $this->hasMany(AnswerFieldHasQuestionnaire::class, ['answer_field_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAnswers()
    {
        // Here are changed with View table for speeding up software
        //return $this->hasMany(ViewAnswersByCompany::class, ['answer_field_id' => 'id']);
        return $this->hasMany(ViewAnswerByCompany::class, ['answer_field_id' => 'id']);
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
     * Create new answer field
     *
     * @param int $answerGroupId
     * @param string|null $title
     * @param int|null $userUploadEnabled
     * @param string|null $userUploadHelp
     * @param bool $encryptAnswer
     *
     * @return AnswerField|null
     */
    public static function createAnswerField(
        int $answerGroupId,
        $userUploadEnabled = null,
        $userUploadHelp = null,
        $title = null,
        bool $encryptAnswer = false
    ) {
        // Create new field object
        $answerField = new self();

        // Set properties
        $answerField->answer_group_id = $answerGroupId;
        $answerField->title = $title;
        $answerField->encrypt_answer = $encryptAnswer;
        $answerField->user_upload_enabled = (int)$userUploadEnabled;
        $answerField->user_upload_info = $userUploadHelp;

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
     * Get selectable user file upload activations
     *
     * @return array
     */
    public static function getSelectableUserUpload() : array
    {
        return [
            self::UPLOAD_DISABLED => Yii::t('app', 'Ohne Dateiupload'),
            self::UPLOAD_OPTIONAL => Yii::t('app', 'Dateiupload optional'),
            self::UPLOAD_REQUIRED => Yii::t('app', 'Dateiupload erforderlich')
        ];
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


    /**
     * Handles the update functionality for answer field questionnaires assignments
     *
     * @param $fields
     * @param $fieldQuestionnaireRelationIds
     * @param $answerGroupId
     * @return array
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public static function handleAnswerFieldsQuestionnairesUpdate(
        $fields,
        &$fieldQuestionnaireRelationIds,
        $answerGroupId
    ) {
        $errors = [];


        // clear non exsitent assignement - need to be executed before new entries are created
        $errors = self::removeAnswerFieldQuestionnaires($fields, $answerGroupId);

        if ($fields) {
            // Handle new fields and catch errors
            $errors = array_merge(
                self::handleNewAnswerFieldQuestionnaires(
                    $fields,
                    $fieldQuestionnaireRelationIds
                ),
                $errors
            );
        }

        return $errors;
    }

    /**
     * Deletes answer field questionnaire assignments
     *
     * @param array $fields
     * @param int $answerGroupId
     *
     * @return array
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public static function removeAnswerFieldQuestionnaires($fields, $answerGroupId): array
    {
        $errors = [];

        //we need the company to only delete assignments for own company
        $companyId = Yii::$app->session->get('companyId');

        // get existing answer field questionnaires assignments which has answers
        $existingAnswerFieldQuestionnaires = AnswerFieldHasQuestionnaire::getAnswerFieldQuestionnairesByAnswerGroup(
            $answerGroupId
        );

        // restructure array for better accessability
        if (count((array)$existingAnswerFieldQuestionnaires)) {
            $existingAnswerFieldQuestionnaires = ArrayHelper::index(
                $existingAnswerFieldQuestionnaires,
                null,
                'answer_field_id'
            );
        }

        // get all existing assignments
        if ($existingAnswerFieldQuestionnaires) {
            foreach ($existingAnswerFieldQuestionnaires as $answerFieldId => $fieldAssignments) {
                foreach ($fieldAssignments as $fieldQuestionnaireAssignment) {
                    $delete = false;

                    // remove if assignment doesn't exist anymore on answer field
                    if (!array_key_exists($answerFieldId, (array)$fields)) {
                        $delete = true;
                    } else {
                        // for better readability
                        $assignedQuestionnaireId = $fieldQuestionnaireAssignment['questionnaire_id'];
                        if (!in_array($assignedQuestionnaireId, $fields[$answerFieldId])) {
                            $delete = true;
                        }
                    }

                    //continue with next entry because data dont need to be deleted
                    if (!$delete) {
                        continue;
                    }

                    $answerFieldQuestionnaire = AnswerFieldHasQuestionnaire::findOne([
                        'id' => $fieldQuestionnaireAssignment['id']
                    ]);

                    if ($answerFieldQuestionnaire) {
                        QuestionnairesHasUsers::deleteAll([
                            'questionnaires_id' => $answerFieldQuestionnaire->questionnaire_id,
                            'system_assigned' => true
                        ]);

                        $answerFieldQuestionnaire->delete();
                    }
                }
            }
        }

        return $errors;
    }


    /**
     * Handles the functionality for adding new answer field questionnaires assignments
     *
     * @param $fields
     * @return array
     */
    public static function handleNewAnswerFieldQuestionnaires($fields, &$fieldQuestionnaireRelationIds): array
    {
        $errors = [];

        if (count((array)$fields) > 0) {
            foreach ($fields as $answerFieldId => $fieldQuestionnairesData) {
                //check if data is available
                if ((is_numeric($answerFieldId) || array_key_exists($answerFieldId, $fieldQuestionnaireRelationIds))
                    && count((array)$fieldQuestionnairesData)) {
                    foreach ($fieldQuestionnairesData as $questionnaireId) {
                        // store it so we can change it
                        $refAnswerFieldId = $answerFieldId;
                        // check if entry already exists to prevent multiple same entry
                        $answerFieldQuestionnaire = AnswerFieldHasQuestionnaire::find()->where(
                            [
                                'answer_field_id' => $answerFieldId,
                                'questionnaire_id' => $questionnaireId
                            ]
                        )->limit(1)->one();

                        //skip if entry already exists - we dont need to create the same entry
                        if ($answerFieldQuestionnaire) {
                            continue;
                        } else {
                            // create model
                            $answerFieldQuestionnaire = new AnswerFieldHasQuestionnaire();
                        }

                        if (array_key_exists($answerFieldId, $fieldQuestionnaireRelationIds)) {
                            $refAnswerFieldId = $fieldQuestionnaireRelationIds[$answerFieldId];
                        }

                        //assign data and save
                        $answerFieldQuestionnaire->answer_field_id = $refAnswerFieldId;
                        $answerFieldQuestionnaire->questionnaire_id = $questionnaireId;
                        $answerFieldQuestionnaire->save();

                        // Preserve errors
                        //return errors if they exist
                        if (count((array)$answerFieldQuestionnaire->getErrorSummary(true))) {
                            $errors = array_merge($errors, $answerFieldQuestionnaire->getErrorSummary(true));
                        }
                    }
                }
            }
        }

        return $errors;
    }

    /**
     * Updates user questionnaire assignments depending on selected answer
     *
     * @param $answer
     * @return array
     * @throws \yii\db\Exception
     */
    public function addQuestionnaireAssignments($answer)
    {
        $errors = [];
        if (count((array)$this->answerFieldQuestionnaires) > 0) {
            foreach ($this->answerFieldQuestionnaires as $fieldQuestionnaire) {
                // check if assignment for in company already exists
                $existingAssignment = Questionnaire::findQuestionnaireAssignmentByCompanyId(
                    $fieldQuestionnaire->questionnaire_id,
                    Yii::$app->session->get('companyId')
                );

                if (!$existingAssignment) {
                    // create user questionnaire assignment due to selected answer
                    $assignmentModel = new QuestionnairesHasUsers();
                    $assignmentModel->questionnaires_id = $fieldQuestionnaire->questionnaire_id;
                    $assignmentModel->users_id = $answer->user_id;
                    $assignmentModel->relation_type = Questionnaire::ASSIGNMENT_TYPE_EDITOR;
                    //$assignmentModel->system_assigned = true;
					$assignmentModel->system_assigned = 1;

                    $assignmentModel->save();

                    //return errors if they exist
                    if (count((array)$assignmentModel->getErrorSummary(true))) {
                        $errors = array_merge($errors, $assignmentModel->getErrorSummary(true));
                    } else {
                        ActivityProtocol::createAnswerQuestionnaireAssignmentProtocol($answer->id, $fieldQuestionnaire);
                    }
                }
            }
        }

        return $errors;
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
     * get a question Id and get all the answer fields Id,
     *
     * @param $question id
     * @return object
     */
    public static function getAnswerFieldsByQuestionId($questionId)
    {

        $command = Yii::$app->db->createCommand("
        SELECT GROUP_CONCAT(DISTINCT CONCAT(`answer_fields`.`id`, ';', `answer_fields`.`user_upload_info`) 
        ORDER BY `answer_fields`.user_upload_enabled DESC SEPARATOR '|') AS user_upload_info 
        FROM `answer_fields` 
        LEFT JOIN answer_groups ag ON answer_fields.answer_group_id = ag.id
        LEFT JOIN questions q ON q.id = ag.question_id
        WHERE q.id = :questionId AND q.archived = FALSE
        ", [':questionId' => $questionId]);
    
        $result = $command->queryOne();
       
        return $result;
    }


}
