<?php

namespace common\models\gii;

use Yii;
use yii\db\ActiveQuery;


/**
 * This is the model class for table "industries".
 *
 * @property int $id
 * @property string $name
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Companies[] $companies
 * @property QuestionnairesHasIndustries[] $questionnairesHasIndustries
 * @property Questionnaires[] $questionnaires
 */
class Industries extends \yii\db\ActiveRecord
{
    public const RELATION_NAME = 'industries';
    public const FIELD_ID = 'id';
    public const FIELD_NAME = 'name';
    public const DOCUMENTS_RELATION_NAME = 'documents';


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'industries';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'name' => Yii::t('app', 'Name'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCompanies()
    {
        return $this->hasMany(Companies::className(), ['industry_id' => 'id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnairesHasIndustries()
    {
        return $this->hasMany(QuestionnairesHasIndustries::className(), ['industry_id' => 'id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnaires()
    {
        return $this->hasMany(Questionnaires::className(), ['id' => 'questionnaire_id'])->viaTable('questionnaires_has_industries', ['industry_id' => 'id']);
    }

    public function getDocuments(): ActiveQuery
    {
        return $this->hasMany(Questionnaires::className(), ['id' => 'questionnaire_id'])->viaTable('questionnaires_has_industries', ['industry_id' => 'id']);
    }

}
