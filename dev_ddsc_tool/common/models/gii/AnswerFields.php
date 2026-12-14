<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "answer_fields".
 *
 * @property int $id
 * @property int $answer_group_id
 * @property string $title
 * @property int $source_id
 * @property string $created_at
 * @property string $updated_at
 * @property int $encrypt_answer
 * @property int $archived
 * @property int $user_upload_enabled
 * @property string $user_upload_info
 *
 * @property AnswerFieldHasQuestionnaires[] $answerFieldHasQuestionnaires
 * @property AnswerGroups $answerGroup
 * @property Answers[] $answers
 * @property QuestionVisibilityRules[] $questionVisibilityRules
 */
class AnswerFields extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'answer_fields';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['answer_group_id'], 'required'],
            [['answer_group_id', 'source_id', 'encrypt_answer', 'archived', 'user_upload_enabled'], 'integer'],
            [['title'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['user_upload_info'], 'string', 'max' => 255],
            [['answer_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => AnswerGroups::className(), 'targetAttribute' => ['answer_group_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'answer_group_id' => Yii::t('app', 'Answer Group ID'),
            'title' => Yii::t('app', 'Title'),
            'source_id' => Yii::t('app', 'Source ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'encrypt_answer' => Yii::t('app', 'Encrypt Answer'),
            'archived' => Yii::t('app', 'Archived'),
            'user_upload_enabled' => Yii::t('app', 'User Upload Enabled'),
            'user_upload_info' => Yii::t('app', 'User Upload Info'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAnswerFieldHasQuestionnaires()
    {
        return $this->hasMany(AnswerFieldHasQuestionnaires::className(), ['answer_field_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAnswerGroup()
    {
        return $this->hasOne(AnswerGroups::className(), ['id' => 'answer_group_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAnswers()
    {
        return $this->hasMany(Answers::className(), ['answer_field_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionVisibilityRules()
    {
        return $this->hasMany(QuestionVisibilityRules::className(), ['answer_field_id' => 'id']);
    }
}
