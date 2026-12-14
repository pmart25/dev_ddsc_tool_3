<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "elearning_answer_fields".
 *
 * @property int $id
 * @property int $answer_group_id
 * @property string $title
 * @property int $source_id
 * @property int $encrypt_answer
 * @property int $archived
 * @property string $created_at
 * @property string $updated_at
 */
class ElearningAnswerFields extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'elearning_answer_fields';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['answer_group_id', 'title'], 'required'],
            [['answer_group_id', 'source_id', 'encrypt_answer', 'answer_status', 'archived'], 'integer'],
            [['title'], 'string'],
            [['answer_info'], 'string', 'max' => 255],
            [['created_at', 'updated_at'], 'safe'],
            [['answer_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => ElearningAnswerGroups::className(), 'targetAttribute' => ['answer_group_id' => 'id']],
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
            'encrypt_answer' => Yii::t('app', 'Encrypt Answer'),
            'answer_status' => Yii::t('app', 'Answer Value'),
            'answer_info' => Yii::t('app', 'Answer Info'),
            'archived' => Yii::t('app', 'Archived'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElearningAnswerGroup()
    {
        return $this->hasOne(ElearningAnswerGroups::className(), ['id' => 'answer_group_id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElearningAnswers()
    {
        return $this->hasMany(ElearningAnswers::className(), ['answer_field_id' => 'id']);
    }
}
