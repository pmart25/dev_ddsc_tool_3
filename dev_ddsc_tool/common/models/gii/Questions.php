<?php

namespace common\models\gii;

use common\models\Document;
use common\models\QuestionDocument;
use Yii;
use yii\db\ActiveQuery;

/**
 * This is the model class for table "questions".
 *
 * @property int $id
 * @property string $title
 * @property string $vimeo_video_url
 * @property int $source_id
 * @property string $created_at
 * @property string $updated_at
 * @property int $archived
 * @property int $sort
 *
 * @property AnswerGroups[] $answerGroups
 * @property QuestionVisibilityRules[] $questionVisibilityRules
 * @property Questionnaires[] $questionnaires
 * @property QuestionsHasFiles[] $questionsHasFiles
 * @property Files[] $files
 * @property QuestionsHasUserFiles[] $questionsHasUserFiles
 * @property QuestionsCategories $category
 */
class Questions extends \yii\db\ActiveRecord
{
    public const FIELD_ID = 'id';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'questions';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'category_id'], 'required'],
            [['source_id', 'archived', 'sort', 'category_id'], 'integer'],
            [['title', 'info_text', 'vimeo_video_url'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
			[['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => QuestionsCategories::className(), 'targetAttribute' => ['category_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'title' => Yii::t('app', 'Title'),
            'info_text' => Yii::t('app', 'Information Text'),
            'vimeo_video_url' => Yii::t('app', 'Vimeo Video Url'),
            'source_id' => Yii::t('app', 'Source ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'archived' => Yii::t('app', 'Archived'),
            'sort' => Yii::t('app', 'Sort'),
			'category_id' => Yii::t('app', 'Category Id'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAnswerGroups()
    {
        return $this->hasMany(AnswerGroups::className(), ['question_id' => 'id']);
    }

	/**
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(QuestionsCategories::className(), ['id' => 'category_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionVisibilityRules()
    {
        return $this->hasMany(QuestionVisibilityRules::className(), ['question_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnaires()
    {
		return $this->hasMany(Questionnaires::className(), ['id' => 'questionnaire_id'])->viaTable('questionnaires_has_questions', ['question_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionsHasFiles()
    {
        return $this->hasMany(QuestionsHasFiles::className(), ['question_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFiles()
    {
        return $this->hasMany(Files::className(), ['id' => 'file_id'])->viaTable('questions_has_files', ['question_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionsHasUserFiles()
    {
        return $this->hasMany(QuestionsHasUserFiles::className(), ['question_id' => 'id']);
    }

    public function getDocuments(): ActiveQuery
    {
        return $this->hasMany(Document::class, [Document::FIELD_ID => QuestionDocument::FIELD_DOCUMENT_ID])
            ->viaTable(QuestionDocument::RELATION_NAME, [QuestionDocument::FIELD_QUESTION_ID => self::FIELD_ID])
            ->inverseOf(Document::QUESTION_RELATION_NAME);
    }
}
