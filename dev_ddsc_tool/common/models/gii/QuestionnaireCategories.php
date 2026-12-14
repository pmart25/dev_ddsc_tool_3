<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "questionnaire_categories".
 *
 * @property int $id
 * @property string $title
 * @property int $sort
 * @property string $created_at
 * @property string $updated_at
 * @property int $hide_in_menu
 *
 * @property Questionnaires[] $questionnaires
 */
class QuestionnaireCategories extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'questionnaire_categories';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title'], 'required'],
            [['sort', 'hide_in_menu'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['title'], 'string', 'max' => 255],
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
            'sort' => Yii::t('app', 'Sort'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'hide_in_menu' => Yii::t('app', 'Hide In Menu'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnaires()
    {
        return $this->hasMany(Questionnaires::className(), ['questionnaire_category_id' => 'id']);
    }
}
