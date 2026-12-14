<?php

namespace common\models\gii;

use common\models\Company;
use Yii;
use yii\db\ActiveQuery;

/**
 * This is the model class for table "companies".
 *
 * @property int $id
 * @property string $name
 * @property string $street
 * @property string $street_number
 * @property string $city
 * @property string $zip_code
 * @property string $country
 * @property string $phone
 * @property string $fax
 * @property string $url
 * @property string $created_at
 * @property string $updated_at
 * @property int $status
 * @property int $industry_id
 *
 * @property Industries $industry
 * @property CompaniesHasUsers[] $companiesHasUsers
 * @property Users[] $users
 * @property Questionnaires[] $questionnaires
 * @property QuestionsHasUserFiles[] $questionsHasUserFiles
 * @property Elearnings[] $elearnings
 */
class Companies extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'companies';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'industry_id'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['status', 'industry_id'], 'integer'],
            [['name', 'street', 'city', 'url'], 'string', 'max' => 255],
            [['street_number', 'zip_code'], 'string', 'max' => 10],
            [['country'], 'string', 'max' => 5],
            [['phone', 'fax'], 'string', 'max' => 50],
            [['industry_id'], 'exist', 'skipOnError' => true, 'targetClass' => Industries::className(), 'targetAttribute' => ['industry_id' => 'id']],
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
            'street' => Yii::t('app', 'Street'),
            'street_number' => Yii::t('app', 'Street Number'),
            'city' => Yii::t('app', 'City'),
            'zip_code' => Yii::t('app', 'Zip Code'),
            'country' => Yii::t('app', 'Country'),
            'phone' => Yii::t('app', 'Phone'),
            'fax' => Yii::t('app', 'Fax'),
            'url' => Yii::t('app', 'Url'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
			'status' => Yii::t('app', 'Status'),
            'industry_id' => Yii::t('app', 'Industry ID'),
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
    public function getCompaniesHasUsers()
    {
        return $this->hasMany(CompaniesHasUsers::className(), ['company_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasMany(Users::className(), ['id' => 'user_id'])->viaTable('companies_has_users', ['company_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnaires()
    {
        return $this->hasMany(Questionnaires::className(), ['company_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionsHasUserFiles()
    {
        return $this->hasMany(QuestionsHasUserFiles::className(), ['company_id' => 'id']);
    }

    public function getElearnings(): ActiveQuery
    {
        return $this->hasMany(Elearnings::class, ['id' => 'elearning_id'])
            ->viaTable('elearning_company', ['company_id' => 'id']);
    }
}
