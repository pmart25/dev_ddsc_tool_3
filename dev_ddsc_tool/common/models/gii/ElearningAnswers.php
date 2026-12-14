<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "elearning_answers".
 *
 * @property int $id
 * @property int $elearning_id
 * @property int $answer_field_id
 * @property int $user_id
 * @property int $is_default
 * @property int $is_answered
 * @property resource $value
 * @property resource $cryptographic_key
 * @property int $source_id
 * @property string $created_at
 * @property string $updated_at
 */
class ElearningAnswers extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'elearning_answers';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['elearning_id', 'answer_field_id', 'user_id'], 'required'],
            [['elearning_id', 'answer_field_id', 'user_id', 'is_default', 'is_answered', 'source_id', 'statistic_id', 'archived'], 'integer'],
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
            'id' => Yii::t('app', 'ID'),
            'elearning_id' => Yii::t('app', 'Elearning ID'),
            'answer_field_id' => Yii::t('app', 'Answer Field ID'),
            'user_id' => Yii::t('app', 'User ID'),
            'is_default' => Yii::t('app', 'Is Default'),
            'is_answered' => Yii::t('app', 'Is Answered'),
            'value' => Yii::t('app', 'Value'),
            'cryptographic_key' => Yii::t('app', 'Cryptographic Key'),
            'source_id' => Yii::t('app', 'Source ID'),
            'statistic_id' => Yii::t('app', 'Statistic ID'),
            'archived' => Yii::t('app', 'Archived'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElearningAnswerField()
    {
        return $this->hasOne(ElearningAnswerFields::className(), ['id' => 'answer_field_id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElearning()
    {
        return $this->hasOne(Elearnings::className(), ['id' => 'elearning_id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::className(), ['id' => 'user_id']);
    }
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStatistic()
    {
        return $this->hasOne(ElearningUsersStatistics::className(), ['id' => 'statistic_id']);
    }
}
