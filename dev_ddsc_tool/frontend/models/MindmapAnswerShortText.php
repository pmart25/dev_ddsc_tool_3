<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "mindmap_answer_short_text".
 *
 * @property int $id
 * @property int $question_id
 * @property int $answer_field_id
 * @property string|null $short_text
 * @property string|null $icon
 * @property string $created_at
 * @property string $updated_at
 */
class MindmapAnswerShortText extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mindmap_answer_short_text';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['question_id', 'answer_field_id'], 'required'],
            [['question_id', 'answer_field_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['short_text', 'icon'], 'string', 'max' => 255],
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
            'short_text' => Yii::t('app', 'Short Text'),
            'icon' => Yii::t('app', 'Icon'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }
}
