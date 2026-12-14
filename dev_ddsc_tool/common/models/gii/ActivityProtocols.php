<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "activity_protocols".
 *
 * @property int $id
 * @property int $user_id
 * @property int $activity_type
 * @property int $template_id
 * @property string $created_at
 *
 * @property ActivityProtocolFields[] $activityProtocolFields
 * @property ActivityTemplates $template
 * @property Users $user
 */
class ActivityProtocols extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'activity_protocols';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'activity_type', 'template_id'], 'required'],
            [['user_id', 'activity_type', 'template_id'], 'integer'],
            [['created_at'], 'safe'],
            [['template_id'], 'exist', 'skipOnError' => true, 'targetClass' => ActivityTemplates::className(), 'targetAttribute' => ['template_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'user_id' => Yii::t('app', 'User ID'),
            'activity_type' => Yii::t('app', 'Activity Type'),
            'template_id' => Yii::t('app', 'Template ID'),
            'created_at' => Yii::t('app', 'Created At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivityProtocolFields()
    {
        return $this->hasMany(ActivityProtocolFields::className(), ['activity_protocol_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTemplate()
    {
        return $this->hasOne(ActivityTemplates::className(), ['id' => 'template_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::className(), ['id' => 'user_id']);
    }
}
