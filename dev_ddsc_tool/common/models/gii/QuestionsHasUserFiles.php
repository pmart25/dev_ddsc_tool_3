<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "questions_has_user_files".
 *
 * @property int $questionnaire_id
 * @property int $question_id
 * @property int $file_id
 * @property int $company_id
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Companies $company
 * @property Files $file
 * @property Questionnaires $questionnaire
 * @property Questions $question
 */
class QuestionsHasUserFiles extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'questions_has_user_files';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['questionnaire_id', 'question_id', 'file_id', 'company_id'], 'required'],
            [['questionnaire_id', 'question_id', 'file_id', 'company_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['questionnaire_id', 'question_id', 'file_id', 'company_id'], 'unique', 'targetAttribute' => ['questionnaire_id', 'question_id', 'file_id', 'company_id']],
            [['company_id'], 'exist', 'skipOnError' => true, 'targetClass' => Companies::className(), 'targetAttribute' => ['company_id' => 'id']],
            [['file_id'], 'exist', 'skipOnError' => true, 'targetClass' => Files::className(), 'targetAttribute' => ['file_id' => 'id']],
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
            'questionnaire_id' => Yii::t('app', 'Questionnaire ID'),
            'question_id' => Yii::t('app', 'Question ID'),
            'file_id' => Yii::t('app', 'File ID'),
            'company_id' => Yii::t('app', 'Company ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCompany()
    {
        return $this->hasOne(Companies::className(), ['id' => 'company_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFile()
    {
        return $this->hasOne(Files::className(), ['id' => 'file_id']);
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

    public static function getEntryByUserFileId( int $file_id)
    {
        return self::find()->where([ "file_id" => $file_id ])->one();
    }
}
