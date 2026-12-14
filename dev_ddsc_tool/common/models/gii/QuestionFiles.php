<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "question_files".
 *
 * @property int $id
 * @property int $question_id
 * @property string $filename
 * @property int $filesize
 * @property string $path
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Questions $question
 */
class QuestionFiles extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'question_files';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['question_id', 'filename', 'filesize', 'path'], 'required'],
            [['question_id', 'filesize'], 'integer'],
            [['filename', 'path'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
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
            'question_id' => Yii::t('app', 'Question ID'),
            'filename' => Yii::t('app', 'Filename'),
            'filesize' => Yii::t('app', 'Filesize'),
            'path' => Yii::t('app', 'Path'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestion()
    {
        return $this->hasOne(Questions::className(), ['id' => 'question_id']);
    }
}
