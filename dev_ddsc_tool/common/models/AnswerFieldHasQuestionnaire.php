<?php
/**
 * AnswerFieldHasQuestionnaire.php
 *
 * @author       web-for-life <info@web-for-life.com>
 *
 */

namespace common\models;

use common\models\gii\AnswerFieldHasQuestionnaires as giiAnswerFieldHasQuestionnaires;
use common\models\gii\CompaniesHasUsers;
use common\models\gii\Questionnaires;
use common\models\gii\QuestionnairesHasUsers;
use common\models\gii\ViewQuestionsByCompanies;
use Yii;

/**
 * AnswerFieldHasQuestionnaire.php
 *
 * @package      common\models
 * @author       web-for-life <info@web-for-life.com>
 * @copyright    Web-For-Life 2018
 *
 */
class AnswerFieldHasQuestionnaire extends giiAnswerFieldHasQuestionnaires
{

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnaire()
    {
        return $this->hasOne(Questionnaires::className(), ['id' => 'questionnaire_id']);
    }

    /**
     * @param $answerGroupId
     * @return array
     */
    public static function getAnswerFieldQuestionnairesByAnswerGroup($answerGroupId)
    {
        $fieldQuestionnaires = self::find()
            ->innerJoin(AnswerField::tableName(), AnswerField::tableName().'.id = answer_field_id')
            ->where(['answer_group_id' => $answerGroupId])
            ->asArray()
            ->all();

        return $fieldQuestionnaires;
    }

    /**
     * Deletes user questionnaire assignments which were assigned by an answer.
     * Assignment will only be deleted if another answer didn't triggered the assignment
     *
     * @param $existingAnsweredAssignments
     * @param $companyId
     * @throws \yii\db\Exception
     */
    public function deleteUserQuestionnaireAssignment($existingAnsweredAssignments, $companyId)
    {

        // Get questions with their counted answers
        $tempQuestionnaireQuery = ViewQuestionsByCompanies::find()
            ->select('questionnaire_id, company_id, SUM(count_answers) AS answer_count')
            ->where(['questionnaire_id' => $this->questionnaire_id])
            ->groupBy('company_id')
            ->having('answer_count = 0')
            ->asArray();

        // limit to given company if its given
        if ($companyId) {
            $tempQuestionnaireQuery->andWhere(['company_id' => $companyId]);
        }

        //execute the query and get the results
        $questionsWithAnswers = $tempQuestionnaireQuery->all();


        if ($questionsWithAnswers && count((array)$questionsWithAnswers) > 0) {
            foreach ($questionsWithAnswers as $questionnaireData) {
                //for better accessability/readability
                $questionnaireId = $questionnaireData['questionnaire_id'];
                // delete questionnaire assignment only if
                // questionnaire has no answered questions
                // and assignment isn't create also by another given answer

                if ((count((array)$existingAnsweredAssignments) == 0
                        || (count((array)$existingAnsweredAssignments) > 0
                            && key_exists($questionnaireId, $existingAnsweredAssignments)
                            && count((array)$existingAnsweredAssignments[$questionnaireId]) == 1))
                ) {

                    //delete child questionnaire because assignment is not existing anymore
                    $resultRows = Yii::$app->db->createCommand('DELETE '.QuestionnairesHasUsers::tableName().'.*
                              FROM '.QuestionnairesHasUsers::tableName().'
                              INNER JOIN '.CompaniesHasUsers::tableName().' ON '
                                .QuestionnairesHasUsers::tableName().'.users_id = '
                                .CompaniesHasUsers::tableName().'.user_id
                                 AND company_id = :company_id
                              WHERE questionnaires_id = :questionnaire_id')
                        ->bindValues([
                            ':questionnaire_id' => $questionnaireId,
                            ':company_id' => $questionnaireData['company_id']])
                        ->execute();

                    ActivityProtocol::createAnswerQuestionnaireDeleteProtocol($this);
                }
            }
        }
    }
}
