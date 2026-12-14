<?php

namespace common\models\gii;

use Yii;

/**
 * This is the model class for table "users".
 *
 * @property int $id
 * @property string $username
 * @property string $auth_key
 * @property string $password_hash
 * @property string $password_reset_token
 * @property resource $email
 * @property resource $firstname
 * @property resource $lastname
 * @property resource $phone
 * @property int $status
 * @property string $created_at
 * @property string $updated_at
 * @property resource $cryptographic_key
 * @property int $salutation
 * @property int $department_id
 * @property int $executive
 * @property int $newsletter
 * @property string $position
 * @property string $invitation_time
 *
 * @property ActivityProtocols[] $activityProtocols
 * @property Answers[] $answers
 * @property AuthAssignment[] $authAssignments
 * @property AuthItem[] $itemNames
 * @property CompaniesHasUsers[] $companiesHasUsers
 * @property Companies[] $companies
 * @property Files[] $files
 * @property QuestionnairesHasUsers[] $questionnairesHasUsers
 * @property Questionnaires[] $questionnaires
 * @property Departments $department
 */
class Users extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'users';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['username', 'email', 'cryptographic_key'], 'required'],
            [['email', 'firstname', 'lastname', 'phone', 'cryptographic_key'], 'string'],
            [['status', 'salutation', 'department_id', 'executive', 'newsletter'], 'integer'],
            [['created_at', 'updated_at', 'invitation_time'], 'safe'],
            [['username', 'password_hash', 'password_reset_token', 'position'], 'string', 'max' => 255],
            [['auth_key'], 'string', 'max' => 32],
            [['username'], 'unique'],
            [['password_reset_token'], 'unique'],
            [['department_id'], 'exist', 'skipOnError' => true, 'targetClass' => Departments::className(), 'targetAttribute' => ['department_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'username' => Yii::t('app', 'Username'),
            'auth_key' => Yii::t('app', 'Auth Key'),
            'password_hash' => Yii::t('app', 'Password Hash'),
            'password_reset_token' => Yii::t('app', 'Password Reset Token'),
            'email' => Yii::t('app', 'Email'),
            'firstname' => Yii::t('app', 'Firstname'),
            'lastname' => Yii::t('app', 'Lastname'),
            'phone' => Yii::t('app', 'Phone'),
            'status' => Yii::t('app', 'Status'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'cryptographic_key' => Yii::t('app', 'Cryptographic Key'),
            'salutation' => Yii::t('app', 'Salutation'),
            'department_id' => Yii::t('app', 'Department ID'),
            'executive' => Yii::t('app', 'Executive'),
            'newsletter' => Yii::t('app', 'Newsletter'),
            'position' => Yii::t('app', 'Position'),
            'invitation_time' => Yii::t('app', 'Invitation Time'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivityProtocols()
    {
        return $this->hasMany(ActivityProtocols::className(), ['user_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAnswers()
    {
        return $this->hasMany(Answers::className(), ['user_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAuthAssignments()
    {
        return $this->hasMany(AuthAssignment::className(), ['user_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItemNames()
    {
        return $this->hasMany(AuthItem::className(), ['name' => 'item_name'])->viaTable('auth_assignment', ['user_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCompaniesHasUsers()
    {
        return $this->hasMany(CompaniesHasUsers::className(), ['user_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCompanies()
    {
        return $this->hasMany(Companies::className(), ['id' => 'company_id'])->viaTable('companies_has_users', ['user_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFiles()
    {
        return $this->hasMany(Files::className(), ['user_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnairesHasUsers()
    {
        return $this->hasMany(QuestionnairesHasUsers::className(), ['users_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getQuestionnaires()
    {
        return $this->hasMany(Questionnaires::className(), ['id' => 'questionnaires_id'])->viaTable('questionnaires_has_users', ['users_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDepartment()
    {
        return $this->hasOne(Departments::className(), ['id' => 'department_id']);
    }
}
