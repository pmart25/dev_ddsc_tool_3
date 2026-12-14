<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "questionnaires".
 *
 * @property int $id
 * @property int $questionnaire_category_id
 * @property int $company_id
 * @property string $title
 * @property string $introduction
 * @property int $status
 * @property int $is_template
 * @property int $source_id
 * @property int $template_id
 * @property int $complete_email
 * @property string $created_at
 * @property string $updated_at
 *
 * @property AnswerFieldHasQuestionnaires[] $answerFieldHasQuestionnaires
 * @property Answers[] $answers
 * @property QuestionnaireVideos[] $questionnaireVideos
 * @property Companies $company
 * @property QuestionnaireCategories $questionnaireCategory
 * @property Questionnaires $template
 * @property Questionnaires[] $questionnaires
 * @property QuestionnairesHasFiles[] $questionnairesHasFiles
 * @property Files[] $files
 * @property QuestionnairesHasIndustries[] $questionnairesHasIndustries
 * @property Industries[] $industries
 * @property QuestionnairesHasUsers[] $questionnairesHasUsers
 * @property Users[] $users
 * @property Questions[] $questions
 * @property QuestionsHasUserFiles[] $questionsHasUserFiles
 */
class Questionnaires extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'questionnaires';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['questionnaire_category_id', 'company_id', 'status', 'is_template', 'source_id', 'template_id', 'complete_email'], 'integer'],
            [['title'], 'required'],
            [['title', 'introduction'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['company_id'], 'exist', 'skipOnError' => true, 'targetClass' => Companies::className(), 'targetAttribute' => ['company_id' => 'id']],
            [['questionnaire_category_id'], 'exist', 'skipOnError' => true, 'targetClass' => QuestionnaireCategories::className(), 'targetAttribute' => ['questionnaire_category_id' => 'id']],
            [['template_id'], 'exist', 'skipOnError' => true, 'targetClass' => Questionnaires::className(), 'targetAttribute' => ['template_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'questionnaire_category_id' => Yii::t('app', 'Questionnaire Category ID'),
            'company_id' => Yii::t('app', 'Company ID'),
            'title' => Yii::t('app', 'Title'),
            'introduction' => Yii::t('app', 'Introduction'),
            'status' => Yii::t('app', 'Status'),
            'is_template' => Yii::t('app', 'Is Template'),
            'source_id' => Yii::t('app', 'Source ID'),
            'template_id' => Yii::t('app', 'Template ID'),
            'complete_email' => Yii::t('app', 'Fertige E-Mail'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAnswerFieldHasQuestionnaires()
    {
        return $this->hasMany(AnswerFieldHasQuestionnaires::className(), ['questionnaire_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAnswers()
    {
        return $this->hasMany(Answers::className(), ['questionnaire_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnaireVideos()
    {
        return $this->hasMany(QuestionnaireVideos::className(), ['questionnaire_id' => 'id']);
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
    public function getQuestionnaireCategory()
    {
        return $this->hasOne(QuestionnaireCategories::className(), ['id' => 'questionnaire_category_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTemplate()
    {
        return $this->hasOne(Questionnaires::className(), ['id' => 'template_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnaires()
    {
        return $this->hasMany(Questionnaires::className(), ['template_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnairesHasFiles()
    {
        return $this->hasMany(QuestionnairesHasFiles::className(), ['questionnaire_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFiles()
    {
        return $this->hasMany(Files::className(), ['id' => 'file_id'])->viaTable('questionnaires_has_files', ['questionnaire_id' => 'id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnairesHasIndustries()
    {
        return $this->hasMany(QuestionnairesHasIndustries::className(), ['questionnaire_id' => 'id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIndustries()
    {
        return $this->hasMany(Industries::className(), ['id' => 'industry_id'])->viaTable('questionnaires_has_industries', ['questionnaire_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnairesHasUsers()
    {
        return $this->hasMany(QuestionnairesHasUsers::className(), ['questionnaires_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasMany(Users::className(), ['id' => 'users_id'])->viaTable('questionnaires_has_users', ['questionnaires_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestions()
    {
        return $this->hasMany(Questions::className(), ['id' => 'question_id'])->viaTable('questionnaires_has_questions', ['questionnaire_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionsHasUserFiles()
    {
        return $this->hasMany(QuestionsHasUserFiles::className(), ['questionnaire_id' => 'id']);
    }
}
