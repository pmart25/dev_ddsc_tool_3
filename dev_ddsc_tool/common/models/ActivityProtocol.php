<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;
use common\models\gii\ActivityProtocols as giiActivityProtocols;
use common\models\gii\ActivityProtocolFields;
use common\models\gii\ActivityProtocols;
use common\models\gii\CompaniesHasUsers;
use common\modules\WflSimpleCryptography\WflSimpleCryptography;
use yii\helpers\VarDumper;

/**
 * ActivityProtocol model
 */
class ActivityProtocol extends giiActivityProtocols
{
    const PROTOCOL_UPDATE = 1;
    const PROTOCOL_START = 2;
    const PROTOCOL_FINISHED = 3;

    const TEMPLATE_NEW_ANSWER = 1;
    const TEMPLATE_NEW_ANSWER_QUESTIONNAIRE = 2;
    const TEMPLATE_DELETE_ANSWER_QUESTIONNAIRE = 3;

    /**
     * @param int $questionnaireId
     * @param int $companyId
     *
     * @return array
     * @throws \yii\base\InvalidConfigException
     */
    public static function findQuestionnaireProtocolByCompany(int $questionnaireId, int $companyId) : array
    {
        // Load protocol entries

        $queryProtocolEntries = self::find()
            ->innerJoin(
                CompaniesHasUsers::tableName(),
                CompaniesHasUsers::tableName().'.user_id = '.self::tableName().'.user_id'
            )
            ->joinWith([ 'activityProtocolFields apf', 'template at' ], true, 'INNER JOIN')
            ->where([
                'AND',
                [ '=', 'apf.field_name', 'questionnaireId' ],
                [ '=', 'apf.field_value', $questionnaireId ],
                [ '=', CompaniesHasUsers::tableName().'.company_id', $companyId ]
            ])
            ->orderBy([self::tableName().'.created_at' => SORT_DESC])
            ->groupBy(self::tableName().'.id');

        Yii::info("get raw sql in old Protocols");
        Yii::info(VarDumper::export($queryProtocolEntries->createCommand()->getRawSql()));


        $protocolEntries = self::find()
            ->innerJoin(
                CompaniesHasUsers::tableName(),
                CompaniesHasUsers::tableName().'.user_id = '.self::tableName().'.user_id'
            )
            ->joinWith([ 'activityProtocolFields apf', 'template at' ], true, 'INNER JOIN')
            ->where([
                'AND',
                [ '=', 'apf.field_name', 'questionnaireId' ],
                [ '=', 'apf.field_value', $questionnaireId ],
                [ '=', CompaniesHasUsers::tableName().'.company_id', $companyId ]
            ])
            ->orderBy([self::tableName().'.created_at' => SORT_DESC])
            ->groupBy(self::tableName().'.id')
            ->asArray()
            ->all();

        // Check if there are any entries
        if (!is_array($protocolEntries) || empty($protocolEntries)) {
            return [];
        }



    


        // Prepare protocol
        $parsedProtocol = [];

        // Begin with the placeholders
        foreach ($protocolEntries as $entry) {
            $template = ArrayHelper::getValue($entry, 'template.template');
            $fields = ArrayHelper::getValue($entry, 'activityProtocolFields');

            if (is_array($fields) && !empty($fields)) {
                foreach ($fields as $field) {
                    $key = $field['field_name'];
                    $value = $field['field_value'];

                    // Decrypt value
                    if (!empty($field['cryptographic_key'])) {
                        $value = WflSimpleCryptography::decryptData($value, $field['cryptographic_key']);
                    }

                    // Place text
                    $template = str_replace("{{{$key}}}", $value, $template);
                }
            }

            // Use date and time for associative array
            $parsedProtocol[] = [
                'content' => $template,
                'date' => Yii::$app->formatter->asDate($entry['created_at']),
                'time' => Yii::$app->formatter->asTime($entry['created_at'])
            ];
        }

        //var_dump($parsedProtocol);

        return $parsedProtocol;
    }

    /**
     * @param int $answerId
     *
     * @return bool
     * @throws \yii\db\Exception
     */
    public static function createAnswerProtocol(int $answerId) : bool
    {
        if (!$user = User::findIdentity(Yii::$app->user->id)) {
            return false;
        }

        // Load answer
        $answer = Answer::find()->where([ 'id' => $answerId ])
                                ->with(['questionnaire', 'answerField.answerGroup.question'])
                                ->asArray()
                                ->one();

        // Couldn't find answer
        if (!$answer) {
            Yii::warning("Could not write answer protocol. Answer with ID {$answerId} not found.");
            return false;
        }

        // Separate answer field, group, question and questionnaire
        $answerField = ArrayHelper::getValue($answer, 'answerField');
        $answerGroup = ArrayHelper::getValue($answerField, 'answerGroup');
        $question = ArrayHelper::getValue($answerGroup, 'question');
        $questionnaire = ArrayHelper::getValue($answer, 'questionnaire');

        // Prepare answer value for protocol
        switch (ArrayHelper::getValue($answerGroup, 'answer_type')) {
            case AnswerGroup::ANSWER_TYPE_TEXT:
                $answerValue = ArrayHelper::getValue($answer, 'value');
                break;

            case AnswerGroup::ANSWER_TYPE_DROPDOWN:
            case AnswerGroup::ANSWER_TYPE_RADIO:
            case AnswerGroup::ANSWER_TYPE_CHECKBOX:
                $answerValue = ArrayHelper::getValue($answerField, 'title');
                break;

            default:
                return false;
        }

        // Create protocol entry
        return self::saveProtocolFields(self::PROTOCOL_START, self::TEMPLATE_NEW_ANSWER, [
            [ 'key' => 'questionnaireId',    'value' => ArrayHelper::getValue($questionnaire, 'id') ],
            [ 'key' => 'questionnaireTitle', 'value' => ArrayHelper::getValue($questionnaire, 'title') ],
            [ 'key' => 'questionId',         'value' => ArrayHelper::getValue($question, 'id') ],
            [ 'key' => 'questionTitle',      'value' => ArrayHelper::getValue($question, 'title') ],
            [ 'key' => 'answerId',           'value' => $answerId ],
            [ 'key' => 'answerValue',        'value' => $answerValue, 'encrypted' => true ],
            [ 'key' => 'userFirstname',      'value' => $user->getDecryptedFirstname(), 'encrypted' => true ],
            [ 'key' => 'userLastname',       'value' => $user->getDecryptedLastname(), 'encrypted' => true ]
        ]);


    }

    /**
     * Adds protocol entry when a questionnaire is asisgned to a user by answering a question
     *
     * @param $answerId
     * @param $answerFieldQuestionnaire
     * @return bool
     * @throws \yii\db\Exception
     */
    public static function createAnswerQuestionnaireAssignmentProtocol($answerId, $answerFieldQuestionnaire)
    {
        if (!$user = User::findIdentity(Yii::$app->user->id)) {
            return false;
        }

        // Load answer
        $answer = Answer::find()->where([ 'id' => $answerId ])
            ->with('answerField.answerGroup.question')
            ->asArray()
            ->one();

        // Couldn't find answer
        if (!$answer) {
            Yii::warning("Could not write answer protocol. Answer with ID {$answerId} not found.");
            return false;
        }

        // Separate answer field, group, question and questionnaire
        $answerField = ArrayHelper::getValue($answer, 'answerField');
        $answerGroup = ArrayHelper::getValue($answerField, 'answerGroup');
        $question = ArrayHelper::getValue($answerGroup, 'question');
        //get assigned questionnaire
        $questionnaire = $answerFieldQuestionnaire->questionnaire;

        // Prepare answer value for protocol
        switch (ArrayHelper::getValue($answerGroup, 'answer_type')) {
            case AnswerGroup::ANSWER_TYPE_TEXT:
                $answerValue = ArrayHelper::getValue($answer, 'value');
                break;

            case AnswerGroup::ANSWER_TYPE_DROPDOWN:
            case AnswerGroup::ANSWER_TYPE_RADIO:
            case AnswerGroup::ANSWER_TYPE_CHECKBOX:
                $answerValue = ArrayHelper::getValue($answerField, 'title');
                break;

            default:
                return false;
        }

        return self::saveProtocolFields(
            self::PROTOCOL_START,
            self::TEMPLATE_NEW_ANSWER_QUESTIONNAIRE,
            [
                [ 'key' => 'questionnaireId',    'value' => $questionnaire->id ],
                [ 'key' => 'questionnaireTitle', 'value' => $questionnaire->title ],
                [ 'key' => 'assignedQuestionnaireId',    'value' => $questionnaire->id ],
                [ 'key' => 'assignedQuestionnaireTitle', 'value' => $questionnaire->title ],
                [ 'key' => 'questionId',         'value' => ArrayHelper::getValue($question, 'id') ],
                [ 'key' => 'questionTitle',      'value' => ArrayHelper::getValue($question, 'title') ],
                [ 'key' => 'answerId',           'value' => $answerId ],
                [ 'key' => 'answerValue',        'value' => $answerValue, 'encrypted' => true ],
                [ 'key' => 'userFirstname',      'value' => $user->getDecryptedFirstname(), 'encrypted' => true ],
                [ 'key' => 'userLastname',       'value' => $user->getDecryptedLastname(), 'encrypted' => true ]
            ]
        );
    }

    /**
     * Adds protocol entry when a questionnaire is asisgned to a user by answering a question
     *
     * @param $answerId
     * @param $answerFieldQuestionnaire
     * @return bool
     * @throws \yii\db\Exception
     */
    public static function createAnswerQuestionnaireDeleteProtocol($answerFieldQuestionnaire)
    {
        if (!$user = User::findIdentity(Yii::$app->user->id)) {
            return false;
        }

        // Load answer
        $answerField = AnswerField::find()->where([ 'id' => $answerFieldQuestionnaire->answer_field_id])
            ->with('answerGroup.question.questionnaire')
            ->asArray()
            ->one();

        // Couldn't find answer
        if (!$answerFieldQuestionnaire) {
            Yii::warning("Could not write answer field protocol. Answer field questionnaire not found.");
            return false;
        }

        // Separate answer field, group, question and questionnaire
        $answerGroup = ArrayHelper::getValue($answerField, 'answerGroup');
        $question = ArrayHelper::getValue($answerGroup, 'question');
        $questionnaire = ArrayHelper::getValue($question, 'questionnaire');
        //get assigned questionnaire
        $assignmentQuestionnaire = $answerFieldQuestionnaire->questionnaire;

        return self::saveProtocolFields(
            self::PROTOCOL_START,
            self::TEMPLATE_DELETE_ANSWER_QUESTIONNAIRE,
            [
                [ 'key' => 'questionnaireId',    'value' => ArrayHelper::getValue($questionnaire, 'id')  ],
                [ 'key' => 'questionnaireTitle', 'value' => ArrayHelper::getValue($questionnaire, 'title')  ],
                [ 'key' => 'assignedQuestionnaireId',    'value' => $assignmentQuestionnaire->id ],
                [ 'key' => 'assignedQuestionnaireTitle', 'value' => $assignmentQuestionnaire->title ],
                [ 'key' => 'questionId',         'value' => ArrayHelper::getValue($question, 'id') ],
                [ 'key' => 'questionTitle',      'value' => ArrayHelper::getValue($question, 'title') ],
                [ 'key' => 'userFirstname',      'value' => $user->getDecryptedFirstname(), 'encrypted' => true ],
                [ 'key' => 'userLastname',       'value' => $user->getDecryptedLastname(), 'encrypted' => true ]
            ]
        );
    }

    /**
     * Save protocol entry
     *
     * @param int $activityType
     * @param int $templateId
     * @param array $protocolFields
     *
     * @return bool
     * @throws \yii\db\Exception
     */
    private static function saveProtocolFields(int $activityType, int $templateId, array $protocolFields) : bool
    {
        // Start with a transaction
        $transaction = Yii::$app->db->beginTransaction();

        // Create new protocol entry
        $activityProtocol = new ActivityProtocols();
        $activityProtocol->user_id = Yii::$app->user->id;
        $activityProtocol->activity_type = $activityType;
        $activityProtocol->template_id = $templateId;

        // Catch exceptions
        try {
            // Try to save the entry
            if (!$activityProtocol->save()) {
                $transaction->rollBack();

                return false;
            }

            // Go through protocol fields
            foreach ($protocolFields as $field) {
                // Get key and value from field
                $key = ArrayHelper::getValue($field, 'key');
                $value = ArrayHelper::getValue($field, 'value');

                // Check if fields are valid
                if (empty($key) || empty($value)) {
                    $transaction->rollBack();

                    return false;
                }

                // Create protocol field
                $activityProtocolField = new ActivityProtocolFields();

                // Encrypt value
                if (ArrayHelper::getValue($field, 'encrypted') === true) {
                    $activityProtocolField->cryptographic_key = WflSimpleCryptography::generateRandomString();
                    $value = WflSimpleCryptography::encryptData($value, $activityProtocolField->cryptographic_key);
                }

                $activityProtocolField->activity_protocol_id = $activityProtocol->id;
                $activityProtocolField->field_name = $key;
                $activityProtocolField->field_value = (string)$value;       // Cast as string for yii validator

                // Try to save the protocol field
                if (!$activityProtocolField->save()) {
                    $transaction->rollBack();

                    return false;
                }
            }

            // Everything went right
            $transaction->commit();
            return true;
        } catch (\Exception $e) {
            // Log
            Yii::error($e->getMessage());

            // Revert
            $transaction->rollBack();
        }

        // Seems like saving went wrong
        return false;
    }
}
