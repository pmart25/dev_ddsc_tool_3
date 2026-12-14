<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "activity_templates".
 *
 * @property int $id
 * @property string $template
 *
 * @property ActivityProtocols[] $activityProtocols
 */
class ActivityTemplates extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'activity_templates';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['template'], 'required'],
            [['template'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'template' => Yii::t('app', 'Template'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivityProtocols()
    {
        return $this->hasMany(ActivityProtocols::className(), ['template_id' => 'id']);
    }
}
