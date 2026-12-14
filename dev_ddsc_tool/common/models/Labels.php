<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "labels".
 *
 * @property int $id
 * @property string|null $title
 * @property int|null $category
 * @property int|null $belongs_company
 * @property string $created_at
 * @property string $updated_at
 */
class Labels extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'labels';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['category', 'belongs_company'], 'integer'],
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
            'id' => 'ID',
            'title' => 'Title',
            'category' => 'Category',
            'belongs_company' => 'Belongs Company',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}
