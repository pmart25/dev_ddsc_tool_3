<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "view_files".
 *
 * @property string $linked_to
 * @property string $id
 * @property int $orig_id
 * @property int $ref_id
 * @property string $filename
 * @property int $filesize
 * @property string $path
 */
class ViewFiles extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'view_files';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['orig_id', 'ref_id', 'filesize'], 'integer'],
            [['filename', 'path'], 'required'],
            [['filename', 'path'], 'string'],
            [['linked_to'], 'string', 'max' => 13],
            [['id'], 'string', 'max' => 25],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'linked_to' => Yii::t('app', 'Linked To'),
            'id' => Yii::t('app', 'ID'),
            'orig_id' => Yii::t('app', 'Orig ID'),
            'ref_id' => Yii::t('app', 'Ref ID'),
            'filename' => Yii::t('app', 'Filename'),
            'filesize' => Yii::t('app', 'Filesize'),
            'path' => Yii::t('app', 'Path'),
        ];
    }
}
