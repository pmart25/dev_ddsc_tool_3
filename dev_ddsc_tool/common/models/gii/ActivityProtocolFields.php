<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "activity_protocol_fields".
 *
 * @property int $id
 * @property int $activity_protocol_id
 * @property string $field_name
 * @property resource $field_value
 * @property resource $cryptographic_key
 * @property string $created_at
 *
 * @property ActivityProtocols $activityProtocol
 */
class ActivityProtocolFields extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'activity_protocol_fields';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['activity_protocol_id'], 'required'],
            [['activity_protocol_id'], 'integer'],
            [['field_value', 'cryptographic_key'], 'string'],
            [['created_at'], 'safe'],
            [['field_name'], 'string', 'max' => 255],
            [['activity_protocol_id'], 'exist', 'skipOnError' => true, 'targetClass' => ActivityProtocols::className(), 'targetAttribute' => ['activity_protocol_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'activity_protocol_id' => Yii::t('app', 'Activity Protocol ID'),
            'field_name' => Yii::t('app', 'Field Name'),
            'field_value' => Yii::t('app', 'Field Value'),
            'cryptographic_key' => Yii::t('app', 'Cryptographic Key'),
            'created_at' => Yii::t('app', 'Created At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivityProtocol()
    {
        return $this->hasOne(ActivityProtocols::className(), ['id' => 'activity_protocol_id']);
    }
}
