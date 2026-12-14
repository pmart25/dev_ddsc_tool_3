<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "question_has_mindmap_shorttext".
 *
 * @property int $id
 * @property int $question_id
 * @property int $mindmap_shorttext_id
 * @property string $created_at
 * @property string $updated_at
 */
class QuestionHasMindmapShorttext extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'question_has_mindmap_shorttext';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['question_id', 'mindmap_shorttext_id'], 'required'],
            [['question_id', 'mindmap_shorttext_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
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
            'mindmap_shorttext_id' => Yii::t('app', 'Mindmap Shorttext ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }
}
