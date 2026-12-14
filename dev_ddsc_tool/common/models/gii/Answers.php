<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "answers".
 *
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
 *
 * @property AnswerFields $answerField
 * @property Questionnaires $questionnaire
 * @property Users $user
 */
class Answers extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'answers';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['questionnaire_id', 'answer_field_id', 'user_id'], 'required'],
            [['questionnaire_id', 'answer_field_id', 'user_id', 'is_default', 'is_answered', 'source_id'], 'integer'],
            [['value', 'cryptographic_key'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['answer_field_id'], 'exist', 'skipOnError' => true, 'targetClass' => AnswerFields::className(), 'targetAttribute' => ['answer_field_id' => 'id']],
            [['questionnaire_id'], 'exist', 'skipOnError' => true, 'targetClass' => Questionnaires::className(), 'targetAttribute' => ['questionnaire_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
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
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAnswerField()
    {
        return $this->hasOne(AnswerFields::className(), ['id' => 'answer_field_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnaire()
    {
        return $this->hasOne(Questionnaires::className(), ['id' => 'questionnaire_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::className(), ['id' => 'user_id']);
    }
}
