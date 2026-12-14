<?php

namespace common\models\gii;

use yii\db\ActiveQuery;

/**
 * @property int $id
 * @property int $elearning_id
 * @property int $company_id
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Companies $company
 * @property Elearnings $elearning
 */
class ElearningCompany extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'elearning_company';
    }

    public function rules()
    {
        return [
            [['elearning_id', 'company_id'], 'required'],
            [['elearning_id', 'company_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['company_id'], 'exist', 'skipOnError' => true, 'targetClass' => Companies::class, 'targetAttribute' => ['company_id' => 'id']],
            [['elearning_id'], 'exist', 'skipOnError' => true, 'targetClass' => Elearnings::class, 'targetAttribute' => ['elearning_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'elearning_id' => 'Elearning ID',
            'company_id' => 'Company ID',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getCompany(): ActiveQuery
    {
        return $this->hasOne(Companies::class, ['id' => 'company_id']);
    }

    public function getElearning(): ActiveQuery
    {
        return $this->hasOne(Elearnings::class, ['id' => 'elearning_id']);
    }

    public static function getElearningAvailableByCompany($companyId): array
    {

        return self::find()
              ->where(['company_id' =>  $companyId])
              ->all();

    }
}
