<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "elearning_answer_groups".
 *
 * @property int $id
 * @property int $question_id
 * @property int $answer_type
 * @property int $source_id
 * @property int $archived
 * @property string $created_at
 * @property string $updated_at
 */
class ElearningAnswerGroups extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'elearning_answer_groups';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['question_id', 'answer_type'], 'required'],
            [['question_id', 'answer_type', 'source_id', 'archived'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['question_id'], 'exist', 'skipOnError' => true, 'targetClass' => ElearningQuestions::className(), 'targetAttribute' => ['question_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'question_id' => Yii::t('app', 'Question ID'),
            'answer_type' => Yii::t('app', 'Answer Type'),
            'source_id' => Yii::t('app', 'Source ID'),
            'archived' => Yii::t('app', 'Archived'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElearningAnswerFields()
    {
        return $this->hasMany(ElearningAnswerFields::className(), ['answer_group_id' => 'id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElearningQuestions()
    {
        return $this->hasOne(ElearningQuestions::className(), ['id' => 'question_id']);
    }
}
