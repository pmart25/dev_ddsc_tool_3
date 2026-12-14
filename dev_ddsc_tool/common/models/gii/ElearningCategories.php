<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "elearning_categories".
 *
 * @property int $id
 * @property string $title
 * @property int $sort
 * @property int $hide_in_menu
 * @property string $created_at
 * @property string $updated_at
 */
class ElearningCategories extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'elearning_categories';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title'], 'required'],
            [['sort', 'hide_in_menu'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['title'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'title' => Yii::t('app', 'Title'),
            'sort' => Yii::t('app', 'Sort'),
            'hide_in_menu' => Yii::t('app', 'Hide In Menu'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElearnings()
    {
        return $this->hasMany(Elearnings::className(), ['elearning_category_id' => 'id']);
    }
}
