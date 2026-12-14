<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "questionnaire_files".
 *
 * @property int $id
 * @property int $questionnaire_id
 * @property string $filename
 * @property int $filesize
 * @property string $path
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Questionnaires $questionnaire
 */
class QuestionnaireFiles extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'questionnaire_files';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['questionnaire_id', 'filename', 'filesize', 'path'], 'required'],
            [['questionnaire_id', 'filesize'], 'integer'],
            [['filename', 'path'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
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
    public function getQuestionnaire()
    {
        return $this->hasOne(Questionnaires::className(), ['id' => 'questionnaire_id']);
    }
}
