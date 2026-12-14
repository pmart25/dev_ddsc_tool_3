<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "questionnaires_has_industries".
 *
 * @property int $questionnaire_id
 * @property int $industry_id
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Industries $industries
 * @property Questionnaires $questionnaire
 */
class QuestionnairesHasIndustries extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'questionnaires_has_industries';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['questionnaire_id', 'industry_id'], 'required'],
            [['questionnaire_id', 'industry_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['questionnaire_id', 'industry_id'], 'unique', 'targetAttribute' => ['questionnaire_id', 'industry_id']],
            [['industry_id'], 'exist', 'skipOnError' => true, 'targetClass' => Industries::className(), 'targetAttribute' => ['industry_id' => 'id']],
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
            'industry_id' => Yii::t('app', 'Industry ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIndustry()
    {
        return $this->hasOne(Industries::className(), ['id' => 'industry_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnaire()
    {
        return $this->hasOne(Questionnaires::className(), ['id' => 'questionnaire_id']);
    }
}
