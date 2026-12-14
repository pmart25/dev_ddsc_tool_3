<?php

namespace common\models\gii;

use common\models\Company;
use Yii;
use yii\db\ActiveQuery;

/**
 * This is the model class for table "elearnings".
 *
 * @property int $id
 * @property int $elearning_category_id
 * @property string $title
 * @property string $introduction
 * @property string $details
 * @property int $status
 * @property int $source_id
 * @property string $created_at
 * @property string $updated_at
 *
 * @property ElearningVideos[] $elearningVideos
 * @property Companies[] $companies
 */
class Elearnings extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'elearnings';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['elearning_category_id', 'company_id', 'status', 'source_id'], 'integer'],
            [['title'], 'required'],
            [['title', 'introduction', 'details', 'finished', 'email_text'], 'string'],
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
            'elearning_category_id' => Yii::t('app', 'Elearning Category ID'),
            'companies' => Yii::t('app', 'Unternehmen'),
            'title' => Yii::t('app', 'Title'),
            'introduction' => Yii::t('app', 'Introduction'),
            'details' => Yii::t('app', 'Details'),
            'finished' => Yii::t('app', 'Finished Text'),
            'email_text' => Yii::t('app', 'E-Mail Text'),
            'status' => Yii::t('app', 'Status'),
            'source_id' => Yii::t('app', 'Source ID'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElearningCategories()
    {
        return $this->hasOne(ElearningCategories::className(), ['id' => 'elearning_category_id']);
    }

    public function getCompanies(): ActiveQuery
    {
        return $this->hasMany(Companies::class, ['id' => 'company_id'])
            ->viaTable('elearning_company', ['elearning_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElearningsHasUsers()
    {
        return $this->hasMany(QuestionnairesHasUsers::className(), ['elearnings_id' => 'id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasMany(Users::className(), ['id' => 'users_id'])->viaTable('elearnings_has_users', ['elearnings_id' => 'id']);
    }
}
