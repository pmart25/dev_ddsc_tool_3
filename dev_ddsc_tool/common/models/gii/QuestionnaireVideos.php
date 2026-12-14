<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "questionnaire_videos".
 *
 * @property int $id
 * @property int $questionnaire_id
 * @property string $video_url
 * @property string $video_provider
 * @property int $source_id
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Questionnaires $questionnaire
 */
class QuestionnaireVideos extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'questionnaire_videos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['questionnaire_id', 'video_url', 'video_provider'], 'required'],
            [['questionnaire_id', 'source_id'], 'integer'],
            [['video_url'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['video_provider'], 'string', 'max' => 50],
            [['questionnaire_id'], 'exist', 'skipOnError' => true, 'targetClass' => Questionnaires::className(), 'targetAttribute' => ['questionnaire_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'questionnaire_id' => Yii::t('app', 'Questionnaire ID'),
            'video_url' => Yii::t('app', 'Video Url'),
            'video_provider' => Yii::t('app', 'Video Provider'),
            'source_id' => Yii::t('app', 'Source ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnaire()
    {
        return $this->hasOne(Questionnaires::className(), ['id' => 'questionnaire_id']);
    }
}
