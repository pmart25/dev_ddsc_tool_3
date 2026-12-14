<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "view_questions_by_companies".
 *
 * @property int $company_id
 * @property int $question_id
 * @property int $questionnaire_id
 * @property string $title
 * @property int $count_answers
 * @property int $count_default_answers
 */
class ViewQuestionsByCompanies extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'view_questions_by_companies';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['company_id', 'questionnaire_id', 'title'], 'required'],
            [['company_id', 'question_id', 'questionnaire_id', 'count_answers', 'count_default_answers'], 'integer'],
            [['title'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'company_id' => Yii::t('app', 'Company ID'),
            'question_id' => Yii::t('app', 'Question ID'),
            'questionnaire_id' => Yii::t('app', 'Questionnaire ID'),
            'title' => Yii::t('app', 'Title'),
            'count_answers' => Yii::t('app', 'Count Answers'),
            'count_default_answers' => Yii::t('app', 'Count Default Answers'),
        ];
    }
}
