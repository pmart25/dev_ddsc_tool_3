<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "question_visibility_rules".
 *
 * @property int $id
 * @property int $question_id
 * @property int $answer_field_id
 * @property int $group
 * @property resource $value
 * @property int $connection_type
 * @property int $source_id
 * @property string $created_at
 * @property string $updated_at
 *
 * @property AnswerFields $answerField
 * @property Questions $question
 */
class QuestionVisibilityRules extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'question_visibility_rules';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['question_id', 'answer_field_id', 'group', 'value', 'connection_type'], 'required'],
            [['question_id', 'answer_field_id', 'group', 'connection_type', 'source_id'], 'integer'],
            [['value'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['answer_field_id'], 'exist', 'skipOnError' => true, 'targetClass' => AnswerFields::className(), 'targetAttribute' => ['answer_field_id' => 'id']],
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
            'answer_field_id' => Yii::t('app', 'Answer Field ID'),
            'group' => Yii::t('app', 'Group'),
            'value' => Yii::t('app', 'Value'),
            'connection_type' => Yii::t('app', 'Connection Type'),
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
    public function getQuestion()
    {
        return $this->hasOne(Questions::className(), ['id' => 'question_id']);
    }
}
