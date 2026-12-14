<?php

namespace common\models\gii;

use Yii;
use common\models\User;
use yii\db\QueryBuilder;;

/**
 * This is the model class for table "elearning_users_statistics".
 *
 * @property int $id
 * @property int $elearning_id
 * @property int $users_id
 * @property int $status
 * @property int $result
 * @property string $created_at
 * @property string $updated_at
 * @property string $ended_at
 */
class ElearningUsersStatistics extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'elearning_users_statistics';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['elearning_id', 'user_id'], 'required'],
            [['elearning_id', 'user_id', 'status', 'result'], 'integer'],
            [['created_at', 'updated_at', 'ended_at'], 'safe'],
            [['elearning_id'], 'exist', 'skipOnError' => true, 'targetClass' => Elearnings::className(), 'targetAttribute' => ['elearning_id' => 'id']],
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
            'elearning_id' => Yii::t('app', 'Elearning ID'),
            'user_id' => Yii::t('app', 'User ID'),
            'status' => Yii::t('app', 'Status'),
            'result' => Yii::t('app', 'Result'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'ended_at' => Yii::t('app', 'Due Date'),
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getelearning()
    {
        return $this->hasOne(Elearnings::className(), ['id' => 'elearning_id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::className(), ['id' => 'user_id']);
    }
    

   

}
