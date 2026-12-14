<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "files".
 *
 * @property int $id
 * @property int $user_id
 * @property string $file_name
 * @property string $file_alias
 * @property string $file_extension
 * @property int $file_size
 * @property string $store_path
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Users $user
 * @property QuestionnairesHasFiles[] $questionnairesHasFiles
 * @property Questionnaires[] $questionnaires
 * @property QuestionsHasFiles[] $questionsHasFiles
 * @property Questions[] $questions
 * @property QuestionsHasUserFiles[] $questionsHasUserFiles
 */
class Files extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'files';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'file_size'], 'integer'],
            [['file_name', 'file_alias', 'file_extension', 'file_size', 'store_path'], 'required'],
            [['file_alias', 'store_path'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['file_name'], 'string', 'max' => 64],
            [['file_extension'], 'string', 'max' => 10],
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
            'user_id' => Yii::t('app', 'User ID'),
            'file_name' => Yii::t('app', 'File Name'),
            'file_alias' => Yii::t('app', 'File Alias'),
            'file_extension' => Yii::t('app', 'File Extension'),
            'file_size' => Yii::t('app', 'File Size'),
            'store_path' => Yii::t('app', 'Store Path'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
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
    public function getQuestionnairesHasFiles()
    {
        return $this->hasMany(QuestionnairesHasFiles::className(), ['file_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnaires()
    {
        return $this->hasMany(Questionnaires::className(), ['id' => 'questionnaire_id'])->viaTable('questionnaires_has_files', ['file_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionsHasFiles()
    {
        return $this->hasMany(QuestionsHasFiles::className(), ['file_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestions()
    {
        return $this->hasMany(Questions::className(), ['id' => 'question_id'])->viaTable('questions_has_files', ['file_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionsHasUserFiles()
    {
        return $this->hasMany(QuestionsHasUserFiles::className(), ['file_id' => 'id']);
    }
}
