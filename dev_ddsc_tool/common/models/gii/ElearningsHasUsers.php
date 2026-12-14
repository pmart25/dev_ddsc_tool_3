<?php

namespace common\models\gii;

use Yii;
use DateTime;

/**
 * This is the model class for table "elearnings_has_users".
 *
 * @property int $elearnings_id
 * @property int $users_id
 * @property int $relation_type Define if user is creator or responder
 * @property string $due_date
 * @property bool $repeat_training
 * @property int $repeat_interval
 * @property int $system_assigned
 * @property string $created_at
 * @property string $updated_at
 */
class ElearningsHasUsers extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'elearnings_has_users';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['elearnings_id', 'users_id'], 'required'],
            [['elearnings_id', 'users_id', 'relation_type', 'system_assigned', 'repeat_training'], 'integer'],
            [['repeat_interval'], 'string'],
            [['due_date', 'created_at', 'updated_at'], 'safe'],
            [['elearnings_id', 'users_id'], 'unique', 'targetAttribute' => ['elearnings_id', 'users_id']],
            [['elearnings_id'], 'exist', 'skipOnError' => true, 'targetClass' => Elearnings::className(), 'targetAttribute' => ['elearnings_id' => 'id']],
            [['users_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::className(), 'targetAttribute' => ['users_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'elearnings_id' => Yii::t('app', 'Elearnings ID'),
            'users_id' => Yii::t('app', 'Users ID'),
            'relation_type' => Yii::t('app', 'Relation Type'),
            'due_date' => Yii::t('app', 'Due Date'),
            'system_assigned' => Yii::t('app', 'System Assigned'),
            'repeat_training' => Yii::t('app', 'Wiederkehrende Schulung'),
            'repeat_interval' => Yii::t('app', 'Schulung Interval'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getelearnings()
    {
        return $this->hasOne(Elearnings::className(), ['id' => 'elearnings_id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasOne(Users::className(), ['id' => 'users_id']);
    }


    /**
     * return a list of users with due date overdue, with the date given. $date shall be introduced in the format 'Y-m-d'
     * 
     * @return \yii\db\ActiveQuery
     */
    
     public function usersWithDueDateOverdue ( $date ) {

        $format = 'Y-m-d';
        $dateTime =  DateTime::createFromFormat($format, $date);
        
        if ($dateTime && $dateTime->format($format) === $date)  //check; if is correct return a list of users

            return ElearningsHasUsers::find()
            ->orWhere(['and',
            ['<=', 'due_date', $date],
            ['system_assigned'=>0]
            ])
            ->orWhere(['and',
            ['<=', 'due_date', $date],
            ['system_assigned'=>1],
            ['repeat_training'=>1]
            ])->all();
         
        else {

            return "error: date not correct";
        }    


     }
}
