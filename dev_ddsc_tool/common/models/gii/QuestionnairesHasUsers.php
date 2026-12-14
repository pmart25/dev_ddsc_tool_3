<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "questionnaires_has_users".
 *
 * @property int $questionnaires_id
 * @property int $users_id
 * @property int $relation_type
 * @property string $due_date
 * @property int $system_assigned
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Questionnaires $questionnaires
 * @property Users $users
 */
class QuestionnairesHasUsers extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'questionnaires_has_users';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['questionnaires_id', 'users_id'], 'required'],
            [['questionnaires_id', 'users_id', 'relation_type', 'system_assigned'], 'integer'],
            [['due_date', 'created_at', 'updated_at'], 'safe'],
            [['questionnaires_id', 'users_id'], 'unique', 'targetAttribute' => ['questionnaires_id', 'users_id']],
            [['questionnaires_id'], 'exist', 'skipOnError' => true, 'targetClass' => Questionnaires::className(), 'targetAttribute' => ['questionnaires_id' => 'id']],
            [['users_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::className(), 'targetAttribute' => ['users_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'questionnaires_id' => Yii::t('app', 'Questionnaires ID'),
            'users_id' => Yii::t('app', 'Users ID'),
            'relation_type' => Yii::t('app', 'Relation Type'),
            'due_date' => Yii::t('app', 'Due Date'),
            'system_assigned' => Yii::t('app', 'System Assigned'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnaires()
    {
        return $this->hasOne(Questionnaires::className(), ['id' => 'questionnaires_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasOne(Users::className(), ['id' => 'users_id']);
    }
}
