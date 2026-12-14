<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "questionnaires_has_files".
 *
 * @property int $questionnaire_id
 * @property int $file_id
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Files $file
 * @property Questionnaires $questionnaire
 */
class QuestionnairesHasFiles extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'questionnaires_has_files';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['questionnaire_id', 'file_id'], 'required'],
            [['questionnaire_id', 'file_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['questionnaire_id', 'file_id'], 'unique', 'targetAttribute' => ['questionnaire_id', 'file_id']],
            [['file_id'], 'exist', 'skipOnError' => true, 'targetClass' => Files::className(), 'targetAttribute' => ['file_id' => 'id']],
            [['questionnaire_id'], 'exist', 'skipOnError' => true, 'targetClass' => Questionnaires::className(), 'targetAttribute' => ['questionnaire_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'questionnaire_id' => Yii::t('app', 'Questionnaire ID'),
            'file_id' => Yii::t('app', 'File ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFile()
    {
        return $this->hasOne(Files::className(), ['id' => 'file_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnaire()
    {
        return $this->hasOne(Questionnaires::className(), ['id' => 'questionnaire_id']);
    }
}
