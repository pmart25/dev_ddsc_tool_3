<?php

namespace common\models;

use common\models\gii\QuestionsHasFiles;
use common\models\gii\QuestionsHasUserFiles;
use Yii;
use yii\helpers\ArrayHelper;
use common\models\gii\Answers as giiAnswers;
use common\models\gii\CompaniesHasUsers;
use common\models\TempActivityProtocol;

/**
 * Answer model
 */
class Answer extends giiAnswers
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
            case AnswerGroup::ANSWER_TYPE_TEXT:
                $errors = self::validateText($answers);
                break;
            case AnswerGroup::ANSWER_TYPE_DROPDOWN:
                $errors = self::validateDropdown($answers);
                break;
            case AnswerGroup::ANSWER_TYPE_RADIO:
                $errors = self::validateRadio($answers);
                break;
            case AnswerGroup::ANSWER_TYPE_CHECKBOX:
                $errors = self::validateCheckbox($answers);
                break;

            case AnswerGroup::ANSWER_TYPE_DATE:
                $errors = self::validateDate($answers);
                break;

            case AnswerGroup::ANSWER_TYPE_DATETIME:
                $errors = self::validateDatetime($answers);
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
     * Validates the answer data for date
     *
     * @param $answers
     * @return array|null
     */
    public static function validateDate(&$answers)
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
     * Validates the answer data for datetime
     *
     * @param $answers
     * @return array|null
     */
    public static function validateDatetime(&$answers)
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
     *  Checks if user file upload is required and valid for this answer
     *
     * @param $questionId
     * @param $answers
     * @param $postData
     *
     * @return array|null
     */
    public static function validateUserFileUpload($questionId, &$answers, $postData)
    {
        $errors = null;
        foreach ($answers as $answerData) {
            if (!$errors && $answerData['id']) {
                $answerField = AnswerField::find()->where(['id' => $answerData['id']])->one();

                // check if file already exists for answer
                $userFile = QuestionsHasUserFiles::find()->where([
                    'question_id' => $questionId,
                    'company_id' => Yii::$app->session->get('companyId')
                ])->one();

                if (intval($answerField->user_upload_enabled) === 2
                    && !$userFile
                    && (!isset($postData['fileId']) || empty($postData['fileId']))) {
                       $errors[] = Yii::t('app', 'Bitte laden Sie eine Datei hoch.');
                }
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
        
        // get answers which were answered for this groupID by current users company
        $existingGroupAnswers = self::getGroupAnswersByCurrentUserCompany($groupId, $isDefault, $questionnaireId);

        //var_dump($existingGroupAnswers);

        if (count((array)$existingGroupAnswers) > 0) {
            // map array for better access when deleting
            $existingGroupAnswerIds = ArrayHelper::getColumn($existingGroupAnswers, 'id');
            $existingGroupAnswerFieldIds = ArrayHelper::getColumn($existingGroupAnswers, 'answer_field_id');
           
            // delete old assignments
            if ($companyId = Yii::$app->session->get('companyId')) {
                Questionnaire::deleteQuestionnaireAssignmentsByAnswerField(
                    $existingGroupAnswerFieldIds,
                    $companyId,
                    true
                );
            }

            // remove already given answers
            Answer::deleteAll(['id' => $existingGroupAnswerIds]);
        }
       


        $errors = [];
        // save all given answers (there can be multiple for example for checkboxes)

        foreach ($answers as $k => $answerData) {
            $answer = new Answer();
            $answer->answer_field_id = $answerData['id'];
            $answer->user_id = Yii::$app->user->identity->getId();
            
            $UserCompanyId = CompaniesHasUsers::find()->where(["user_id" => Yii::$app->user->identity->getId()] )->one();
                       
            //check if user belongs to the company
            if( ($UserCompanyId) &&
               ( !yii::$app->user->can('admin') || !yii::$app->user->can('superadmin')) )
            {
                $answer->company_id =  $UserCompanyId->company_id;
                

            } if( !$UserCompanyId    &&
                ( yii::$app->user->can('admin') || yii::$app->user->can('superadmin')))    
            {
                $companyId = Yii::$app->session->get('companyId');
                $answer->company_id = $companyId;

            } else {
                $errors = array_merge($errors, $answer->getErrorSummary(true));
            }
              



            $answer->questionnaire_id = $questionnaireId;

            if ($isDefault) {
                $answer->is_default = 1;
            } else {
                $answer->is_answered = 1;
            }

            $value = ($answerData['value'] || $answerData['value'] == 0) ? $answerData['value'] : null;
            if ($value !== null) {
                $value = strip_tags($value);
            }
            $answer->value = $value;
            
            $answer->save();

            if (count((array)$answer->getErrorSummary(true))) {
                $errors = array_merge($errors, $answer->getErrorSummary(true));
            }else{
                // Save activity protocol
                Yii::info("I save the protocols!");
                ActivityProtocol::createAnswerProtocol($answer->id);
                

            }
          
            TempActivityProtocol::createAnswerProtocol($answer->id);
        

            $answerField = AnswerField::findIdentity($answer->answer_field_id);

            if (Yii::$app->session->get('companyId') && is_null($answerField)) {
                $errors = array_merge($errors, $answerField->addQuestionnaireAssignments($answer));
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
     * @param $questionnaireId
     * @return array|\yii\db\ActiveRecord[]
     */
    public static function getGroupAnswersByCurrentUserCompany($groupId, $isDefault, $questionnaireId)
    {
        $existingGroupAnswers = [];

        $companyId = Yii::$app->session->get('companyId');

        $questionnaireTemplate = Questionnaire::findIsFromTemplateById($questionnaireId);
        
        // Here are changed with View table for speeding up software
        //$query = ViewAnswersByCompany::find()
        if ($questionnaireTemplate){
            
            $query = ViewAnswerByCompany::find()
            ->where([
                'answer_group_id' => $groupId,
                'questionnaire_id' => $questionnaireId,
                'is_default' => $isDefault
            ])
            ->orderBy(['is_default' => SORT_ASC]);

            if ($isDefault) {
                $existingGroupAnswers = $query->andWhere('company_id IS NULL')->asArray()->all();
            } elseif ($companyId) {
                $existingGroupAnswers = $query->andWhere(['company_id' => $companyId])->asArray()->all();
            }
        }else{

            $query = ViewAnswerByCompany::find()
            ->alias('v')
            ->leftJoin(
                Questionnaire::tableName() . ' q',
                "q.id = v.questionnaire_id"
                )
                ->where([
                    'v.answer_group_id' => $groupId,
                    'v.is_default' => $isDefault
                ])
                ->andwhere([
                    'OR',
                    [ '=', 'q.is_template', 0 ],
                    [ '<', 'q.template_id', 1 ]
                ])
                ->orderBy(['is_default' => SORT_ASC]);

                if ($isDefault) {
                    $existingGroupAnswers = $query->andWhere('v.company_id IS NULL')->asArray()->all();
                } elseif ($companyId) {
                    $existingGroupAnswers = $query->andWhere(['v.company_id' => $companyId])->asArray()->all();
                }
        }



        return $existingGroupAnswers;
    }
}
