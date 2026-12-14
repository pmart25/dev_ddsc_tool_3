<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "answer_field_has_questionnaires".
 *
 * @property int $id
 * @property int $answer_field_id
 * @property int $questionnaire_id
 * @property string $created_at
 *
 * @property AnswerFields $answerField
 * @property Questionnaires $questionnaire
 */
class AnswerFieldHasQuestionnaires extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'answer_field_has_questionnaires';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['answer_field_id', 'questionnaire_id'], 'integer'],
            [['created_at'], 'safe'],
            [['answer_field_id'], 'exist', 'skipOnError' => true, 'targetClass' => AnswerFields::className(), 'targetAttribute' => ['answer_field_id' => 'id']],
            [['questionnaire_id'], 'exist', 'skipOnError' => true, 'targetClass' => Questionnaires::className(), 'targetAttribute' => ['questionnaire_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'answer_field_id' => Yii::t('app', 'Answer Field ID'),
            'questionnaire_id' => Yii::t('app', 'Questionnaire ID'),
            'created_at' => Yii::t('app', 'Created At'),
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
}
