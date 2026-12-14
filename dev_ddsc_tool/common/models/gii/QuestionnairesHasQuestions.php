<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "questionnaires_has_questions".
 *
 * @property int $id
 * @property int $questionnaire_id
 * @property int $question_id
 * @property int $sort
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Questionnaires $questionnaire
 * @property Users $user
 */
class QuestionnairesHasQuestions extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'questionnaires_has_questions';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['questionnaire_id', 'question_id'], 'required'],
            [['questionnaire_id', 'question_id', 'sort'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['questionnaire_id', 'question_id'], 'unique', 'targetAttribute' => ['questionnaire_id', 'question_id']],
            [['questionnaire_id'], 'exist', 'skipOnError' => true, 'targetClass' => Questionnaires::className(), 'targetAttribute' => ['questionnaire_id' => 'id']],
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
            'questionnaire_id' => Yii::t('app', 'Questionnaire ID'),
            'question_id' => Yii::t('app', 'Question ID'),
			'sort' => Yii::t('app', 'Sort'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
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
    public function getQuestion()
    {
        return $this->hasOne(Questions::className(), ['id' => 'question_id']);
    }
}
