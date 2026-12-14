<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;
use common\models\gii\ElearningAnswers as giiElearningAnswers;

/**
 * Answer model
 */
class ElearningAnswer extends giiElearningAnswers
{
    /**
     * Find Answers for answer field by one user
     *
     * @param int $userId
     * @param int $answerFieldId
     * @param bool $asArray
     *
     * @return array|\yii\db\ActiveRecord[]
     */
    public static function findUsersAnswerByAnswerFieldId(int $userId, int $answerFieldId, bool $asArray = false)
    {
        $query = self::find()->where(['user_id' => $userId, 'answer_field_id' => $answerFieldId]);

        // Make array if desired
        if ($asArray) {
            $query->asArray();
        }

        return $query->limit(1)->one();
    }
    
    /**
     * Get answer by id
     *
     * @param int $answerId
     *
     * @return array|\yii\db\ActiveRecord[]|self
     */
    public static function findById(int $answerId)
    {
        return self::find()->where(['id' => $answerId])->limit(1)->one();
    }

    /**
     * Validates answer data by its type
     *
     * @param $fieldType
     * @param $answers
     * @return null
     */
    public static function validateData($fieldType, &$answers)
    {
        $errors = null;
        switch ($fieldType) {
            case ElearningAnswerGroup::ANSWER_TYPE_TEXT:
                $errors = self::validateText($answers);
                break;
            case ElearningAnswerGroup::ANSWER_TYPE_DROPDOWN:
                $errors = self::validateDropdown($answers);
                break;
            case ElearningAnswerGroup::ANSWER_TYPE_RADIO:
                $errors = self::validateRadio($answers);
                break;
            case ElearningAnswerGroup::ANSWER_TYPE_CHECKBOX:
                $errors = self::validateCheckbox($answers);
                break;
            default:
                $errors = [Yii::t('app', 'Wir konnten die Antwort nicht verarbeiten.')];
                break;
        }

        return $errors;
    }

    /**
     * Validates the answer data for textfield
     *
     * @param $answers
     * @return array|null
     */
    public static function validateText(&$answers)
    {
        $errors = null;
        foreach ($answers as $index => $answerData) {
            if (!$errors && !$answerData['id']) {
                $errors[] = Yii::t('app', 'Die Antwort kann nicht gespeichert werden.');
            }

            if (!$answerData['value']) {
                unset($answers[$index]);
            }
        }

        return $errors;
    }

    /**
     * Validates the answer data for dropdown
     *
     * @param $answers
     * @return array|null
     */
    public static function validateDropdown(&$answers)
    {
        $errors = null;
        foreach ($answers as $answerData) {
            if (!$errors && !$answerData['id']) {
                $errors[] = Yii::t('app', 'Antwort kann nicht identifiziert werden.');
            }
        }

        return $errors;
    }

    /**
     * Validates the answer data for radio
     *
     * @param $answers
     * @return array|null
     */
    public static function validateRadio(&$answers)
    {
        $errors = null;
        foreach ($answers as $answerData) {
            if (!$errors && !$answerData['id']) {
                $errors[] = Yii::t('app', 'Antwort kann nicht identifiziert werden.');
            }
        }

        return $errors;
    }

    /**
     * Validates the answer data for checkbox
     *
     * @param $answers
     * @return array|null
     */
    public static function validateCheckbox(&$answers)
    {
        $errors = null;
        foreach ($answers as $answerData) {
            if (!$errors && !$answerData['id']) {
                $errors[] = Yii::t('app', 'Antwort kann nicht identifiziert werden.');
            }
        }

        return $errors;
    }

    /**
     * Saves given answer data. Previous Answers are deleted if answer field is not archived
     *
     * @param int $groupId
     * @param int $questionnaireId
     * @param array $answers
     * @param bool $isDefault
     *
     * @return null|Answer[]
     * @throws \yii\db\Exception
     */
    public static function saveAnswer(int $groupId, int $questionnaireId, array $answers, $isDefault)
    {
        // Begin with transaction
        $transaction = Yii::$app->db->beginTransaction();

        $errors = [];
        // save all given answers (there can be multiple for example for checkboxes)
        foreach ($answers as $answerData) {
            $answer = new ElearningAnswer();
            $answer->answer_field_id = $answerData['id'];
            $answer->user_id = Yii::$app->user->identity->getId();
            $answer->elearning_id = $questionnaireId;
            $answer->is_answered = $answerData['isAnswer'];
            if ($isDefault) {
                $answer->is_default = 1;
            } else {
                $answer->is_default = 0;
            }

            $value = ($answerData['value'] || $answerData['value'] == 0) ? $answerData['value'] : null;
            if ($value !== null) 
            {
                $value = strip_tags($value);
            }
            $answer->value = $value;
            $answer->save();

            if (count((array)$answer->getErrorSummary(true))) {
                $errors = array_merge($errors, $answer->getErrorSummary(true));
            }
        }

        if (!empty($errors)) {
            $transaction->rollBack();
            return null;
        }

        $transaction->commit();
        return $answers;
    }

    /**
     * Fetches all answers for an answer group given by users assigned to the company of current user
     *
     * @param $groupId
     * @param $isDefault
     * @return array|\yii\db\ActiveRecord[]
     */
    public static function getGroupAnswersByCurrentUserCompany($groupId, $isDefault)
    {
        $existingGroupAnswers = [];

        $companyId = Yii::$app->session->get('companyId');

        $query = ViewAnswersByCompany::find()
            ->where([
                'answer_group_id' => $groupId,
                'is_default' => $isDefault
            ])
            ->orderBy(['is_default' => SORT_ASC]);

        if ($isDefault) {
            $existingGroupAnswers = $query->andWhere('company_id IS NULL')->asArray()->all();
        } elseif ($companyId) {
            $existingGroupAnswers = $query->andWhere(['company_id' => $companyId])->asArray()->all();
        }

        return $existingGroupAnswers;
    }
    
    /**
     * answers update to archived and set statistic ID for complete schulung  (For Example Moderator)
     *
     * @param int $answerId
     * @param int $statisticId
     *
     * @return bool
     * @throws \yii\db\Exception
     */
    public static function saveAnswerArchived(int $answerId, int $statisticId) : bool
    {
        // Start with a transaction
        $transaction = Yii::$app->db->beginTransaction();
        
        // Create new Statistics entry
        $answer = self::findById($answerId);
        $answer->statistic_id  = $statisticId;
        $answer->archived  = 1;
        
        // Catch exceptions
        try {
            // Try to save the entry
            if (!$answer->save()) {
                $transaction->rollBack();
                
                return false;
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
