<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "answer_groups".
 *
 * @property int $id
 * @property int $question_id
 * @property int $answer_type
 * @property int $source_id
 * @property string $created_at
 * @property string $updated_at
 * @property int $archived
 *
 * @property AnswerFields[] $answerFields
 * @property Questions $question
 */
class AnswerGroups extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'answer_groups';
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
            [['question_id'], 'exist', 'skipOnError' => true, 'targetClass' => Questions::className(), 'targetAttribute' => ['question_id' => 'id']],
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
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'archived' => Yii::t('app', 'Archived'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAnswerFields()
    {
        return $this->hasMany(AnswerFields::className(), ['answer_group_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestion()
    {
        return $this->hasOne(Questions::className(), ['id' => 'question_id']);
    }
}
