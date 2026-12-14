<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "view_answers_by_companies".
 *
 * @property int $company_id
 * @property int $id
 * @property int $questionnaire_id
 * @property int $answer_field_id
 * @property int $user_id
 * @property int $is_default
 * @property int $is_answered
 * @property resource $value
 * @property resource $cryptographic_key
 * @property int $source_id
 * @property string $created_at
 * @property string $updated_at
 * @property int $answer_group_id
 * @property int $answer_group_has_answers
 */
class ViewAnswersByCompanies extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'view_answers_by_companies';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['company_id', 'id', 'questionnaire_id', 'answer_field_id', 'user_id', 'is_default', 'is_answered', 'source_id', 'answer_group_id', 'answer_group_has_answers'], 'integer'],
            [['questionnaire_id', 'answer_field_id', 'user_id', 'answer_group_id'], 'required'],
            [['value', 'cryptographic_key'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'company_id' => Yii::t('app', 'Company ID'),
            'id' => Yii::t('app', 'ID'),
            'questionnaire_id' => Yii::t('app', 'Questionnaire ID'),
            'answer_field_id' => Yii::t('app', 'Answer Field ID'),
            'user_id' => Yii::t('app', 'User ID'),
            'is_default' => Yii::t('app', 'Is Default'),
            'is_answered' => Yii::t('app', 'Is Answered'),
            'value' => Yii::t('app', 'Value'),
            'cryptographic_key' => Yii::t('app', 'Cryptographic Key'),
            'source_id' => Yii::t('app', 'Source ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'answer_group_id' => Yii::t('app', 'Answer Group ID'),
            'answer_group_has_answers' => Yii::t('app', 'Answer Group Has Answers'),
        ];
    }
}
