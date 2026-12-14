<?php

namespace common\models;

use Yii;
use yii\base\Exception;
use yii\base\NotSupportedException;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii\web\IdentityInterface;
use common\components\EmailUniqueValidation;
use common\components\MailHelper;
use common\models\gii\AuthAssignment;
use common\models\gii\CompaniesHasUsers;
use common\models\gii\UsersHasCompanies;
use common\models\gii\Departments;
use common\models\gii\Users as giiUsers;
use common\modules\WflSimpleCryptography\behaviors\CryptographicKeyBehavior;
use common\modules\WflSimpleCryptography\WflSimpleCryptography;

/**
 * User model
 */
class User extends giiUsers implements IdentityInterface
{
    const STATUS_DELETED = 0;
    const STATUS_ACTIVE = 10;

    /** Role names */
    const ROLE_SUPERADMIN = 'superadmin';
    const ROLE_ADMIN = 'admin';
    const ROLE_RESTRICTEDADMIN = 'restrictedadmin';
    const ROLE_MODERATOR = 'moderator';
    const ROLE_USER = 'user';

    // time in the past used to check if invitation is valid
    const VALID_INVITE_TOKEN_EXPRESSION_STRING = '(NOW() - INTERVAL 2 WEEK)';

    // Salutation options
    const SALUTATIONS = [2 => 'Herr', 3 => 'Frau'];

    /** @var string $Password */
    public $password;

    /** @var string $repeatPassword */
    public $repeatPassword;

    /** @var string role - used when assigning to user */
    public $role;

    /** @var string $assigned_at Field for questionnaires list containing assigned field; not used inside this model */
    public $assigned_at;

    /** @var string $due_date Field for questionnaires list containing due_date field; not used inside this model */
    public $due_date;

    const SCENARIO_DEFAULT = 'default';
    const SCENARIO_INVITE_MODERATOR = 'inviteModerator';
    const SCENARIO_UPDATE_MODERATOR = 'updateModerator';
    const SCENARIO_CREATE = 'create';
    const SCENARIO_INVITE = 'invite';
    const SCENARIO_SIGNUP = 'signup';
    const SCENARIO_UPDATE = 'update';
    const SCENARIO_SELF_UPDATE = 'selfUpdate';

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        return [
            self::SCENARIO_DEFAULT => [],
            self::SCENARIO_INVITE_MODERATOR => [
                'email',
                'salutation',
                'firstname',
                'lastname',
                'phone',
                'department_id',
                
            ],
            self::SCENARIO_UPDATE_MODERATOR => [
                'email',
                'salutation',
                'firstname',
                'lastname',
                'phone',
                'department_id',
                'newsletter',
            ],
            self::SCENARIO_INVITE => [
                'salutation',
                'firstname',
                'lastname',
                'email',
                'phone',
                'department_id',
                'executive',
                'position',
                'role',
                
            ],
            self::SCENARIO_CREATE  => [
                'salutation',
                'firstname',
                'lastname',
                'email',
                'phone',
                'department_id',
                'executive',
                'newsletter',
                'position',
                'password',
                'repeatPassword',
                'role',
                            ],
            self::SCENARIO_UPDATE  => [
                'salutation',
                'firstname',
                'lastname',
                'email',
                'phone',
                'department_id',
                'executive',
                'newsletter',
                'position',
                'role',
               
            ],
            self::SCENARIO_SELF_UPDATE => [
                'salutation',
                'firstname',
                'lastname',
                'phone',
                'newsletter',
                'password',
                'repeatPassword',
                
            ],
            self::SCENARIO_SIGNUP  => [
                'salutation',
                'firstname',
                'lastname',
                'phone',
                'department_id',
                'executive',
                'newsletter',
                'position',
                'password',
                'repeatPassword'
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        $parentRules = parent::rules();

        return array_merge($parentRules, [
            // Required
            [['firstname', 'lastname', 'email', 'salutation'], 'required'],
            [['password', 'repeatPassword'], 'required', 'except' => [self::SCENARIO_SELF_UPDATE]],

            // Trim
            [['username', 'email'], 'trim'],

            // Status field
            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_DELETED]],

            // Email field
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', EmailUniqueValidation::class],
            // TODO: Test str to lower filter here
            ['email', 'filter', 'filter' => 'strtolower'],

            // Username field
            ['username', 'string', 'min' => 2, 'max' => 255],

            // Password field
            ['password', 'string', 'min' => 8],
            [
                'repeatPassword',
                'compare',
                'compareAttribute' => 'password',
                'skipOnEmpty' => false,
                'message' => Yii::t('app', 'Passwörter stimmen nicht überein.')
            ],

            // Role field
            ['role', 'string'],
            ['role', 'required'],
            ['role', 'validateRoleAssignment'],
        ]);
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return array_merge(parent::attributeLabels(), [
            'username' => Yii::t('app', 'E-Mail'),
            'password_hash' => Yii::t('app', 'Passwort'),
            'password' => Yii::t('app', 'Passwort'),
            'repeatPassword' => Yii::t('app', 'Passwort wiederholen'),
            'email' => Yii::t('app', 'E-Mail'),
            'firstname' => Yii::t('app', 'Vorname'),
            'lastname' => Yii::t('app', 'Nachname'),
            'phone' => Yii::t('app', 'Telefon'),
            'status' => Yii::t('app', 'Status'),
            'created_at' => Yii::t('app', 'Erstellt am'),
            'updated_at' => Yii::t('app', 'Bearbeitet am'),
            'salutation' => Yii::t('app', 'Anrede'),
            'department_id' => Yii::t('app', 'Abteilung'),
            'executive' => Yii::t('app', 'Führungskraft'),
            'newsletter' => Yii::t('app', 'Info-Mails zu wichtigen Entwicklungen im Datenschutz und Feature-Updates unseres Portals erhalten'),
            'position' => Yii::t('app', 'Positionsbezeichnung'),
            'invitation_time' => Yii::t('app', 'Eingeladen am'),
            'role' => Yii::t('app', 'Rolle'),
            'assigned_at' => Yii::t('app', 'Zugewiesen am'),
            'due_date' => Yii::t('app', 'Fälligkeitsdatum'),
        ]);
    }

    /**
     * Checks if given role can be assigned by current user
     *
     * @param $attribute
     * @param $params
     * @param $validator
     */
    public function validateRoleAssignment($attribute, $params, $validator)
    {
        // get roles that can be assigned by current user
        $assignableRoles = User::getAssignableRoles();

        // check if given rolen is in assignable roles or invalid
        if (!array_key_exists($this->$attribute, $assignableRoles)) {
            $this->addError($attribute, Yii::t('app', 'Role kann nicht zugewiesen werden.'));
        }
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            CryptographicKeyBehavior::class,
        ];
    }

    /**
     * @inheritdoc
     */
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
    }

    /**
     * @inheritdoc
     * @throws NotSupportedException
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        throw new NotSupportedException('"findIdentityByAccessToken" is not implemented.');
    }

    /**
     * Finds user by username
     *
     * @param string $username
     *
     * @return static|null
     * @throws Exception
     */
    public static function findByUsername($username)
    {
        return static::findOne([
            'username' => WflSimpleCryptography::generateHash(trim(strtolower($username))),
            'status' => self::STATUS_ACTIVE
        ]);
    }

    /**
     * Finds user by password reset token
     *
     * @param string $token password reset token
     *
     * @return static|null
     */
    public static function findByPasswordResetToken($token)
    {
        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }

        return static::findOne([
            'password_reset_token' => $token,
            'status'               => self::STATUS_ACTIVE,
        ]);
    }

    /**
     * Get users filtered by company id
     *
     * @param int $companyId
     *
     * @return User[]
     */
    public static function findUsersByCompanyId($companyId)
    {
        if (is_null($companyId)) {
            return false;
        }
        return self::find()
            ->alias('u')
            ->innerJoin(
                CompaniesHasUsers::tableName() . ' cu',
                'cu.user_id = u.id'
            )
            ->where([
                'AND',
                [ '=', 'cu.company_id', $companyId ],
                [ '=', 'u.status', User::STATUS_ACTIVE ]     
            ])
            ->all();
    }




     /**
     * Get all users filtered by company id
     *
     * @param int $companyId
     *
     * @return User[]
     */
    public static function findAllUsersByCompanyId($companyId)
    {
        if (is_null($companyId)) {
            return false;
        }
        return self::find()
            ->alias('u')
            ->innerJoin(
                CompaniesHasUsers::tableName() . ' cu',
                'cu.user_id = u.id'
            )
            ->where([ 'cu.company_id' => $companyId           
            ])
            ->all();
    }

    /**
     * Finds out if password reset token is valid
     *
     * @param string $token password reset token
     *
     * @return bool
     */
    public static function isPasswordResetTokenValid($token)
    {
        if (empty($token)) {
            return false;
        }

        $timestamp = (int)substr($token, strrpos($token, '_') + 1);
        $expire    = Yii::$app->params['user.passwordResetTokenExpire'];

        return $timestamp + $expire >= time();
    }

    public function isSameCompany(int $userId) : bool
    {
        return CompaniesHasUsers::find()
            ->alias('cu')
            ->innerJoin(
                CompaniesHasUsers::tableName() . ' cu_2',
                "cu_2.user_id = {$userId}"
            )
            ->where([
                'cu.user_id' => $this->id
            ])
            ->andWhere(new Expression('cu.company_id = cu_2.company_id'))
            ->exists();
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * @inheritdoc
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * @inheritdoc
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     *
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        // Check if the user has yet set his password
        if ($this->password_hash === null) {
            return false;
        }

        // Check the password
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     *
     * @throws Exception
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * Generates "remember me" authentication key
     * @throws Exception
     */
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    /**
     * Generates new password reset token
     * @throws Exception
     */
    public function generatePasswordResetToken()
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Removes password reset token
     */
    public function removePasswordResetToken()
    {
        $this->password_reset_token = null;
    }

    /**
     * Gets the decrypted email
     *
     * @return bool|string
     */
    public function getDecryptedFirstname()
    {
        return WflSimpleCryptography::decryptData($this->firstname, $this->cryptographic_key);
    }

    /**
     * Gets the decrypted email
     *
     * @return bool|string
     */
    public function getDecryptedLastname()
    {
        return WflSimpleCryptography::decryptData($this->lastname, $this->cryptographic_key);
    }

    /**
     * Gets the decrypted email
     *
     * @return bool|string
     */
    public function getDecryptedEmail()
    {
        return WflSimpleCryptography::decryptData($this->email, $this->cryptographic_key);
    }

    /**
     * Gets the decrypted email
     *
     * @return bool|string
     */
    public function getDecryptedPhone()
    {
        return WflSimpleCryptography::decryptData($this->phone, $this->cryptographic_key);
    }

    public function getFullName(): string
    {
        return $this->getDecryptedFirstname() . ' ' . $this->getDecryptedLastname();
    }

    /**
     * Assigns given role to user
     *
     * @param string $roleName name (key) of the role which should be assigned
     *
     * @return bool
     * @throws \Exception
     */
    public function assignRole($roleName): bool
    {
        try {
            $auth = Yii::$app->authManager;
            $role = $auth->getRole($roleName);
            if ($role && $auth->assign($role, $this->id)) {
                return true;
            }
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
        }

        return false;
    }

    /**
     * Revokes all roles from user
     */
    public function resetRoles(): bool
    {
        try {
            $auth = Yii::$app->authManager;
            return $auth->revokeAll($this->id);
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
        }

        return false;
    }

    /**
     * Generates saves user data and trigger the invitation email
     *
     * @param bool $invitingCompany Wether we should send a company or user invitation mail
     * @param int $companyID if there is import users from excel file
     *
     * @return bool
     * @throws \Exception
     * @throws \Throwable
     */
    public function inviteUser(bool $invitingCompany = false, int $companyID = null) : bool
    {
        // Set invitation time
        $this->invitation_time = date('Y-m-d H:i:s');
        
        // Get company ID 
        $company_ID = (isset($companyID))? $companyID: Yii::$app->session->get('companyId');
        
        // Create the user
        if (!$this->createUser()) {
            return false;
        }
        
        try {
            if(isset($company_ID))
            {
                // Get current users company
                if (!$company = Company::findIdentity((int)$company_ID)) {
                    // Could not get the current users company; delete user
                    $this->delete();
                    return false;
                }

                // Try to assign new user to current users company
                if (!$this->assignUserToCompany($company->id)) {
                    $this->delete();
                    return false;
                }
            }
			
            // Send invitation mail
          /*
            if ($this->sendInvitationMail($invitingCompany)) {
                return true;
            }
          */

        
        
        
            //if User Moderator:

        if (Yii::$app->user->can('moderator')) {
            // Try to send the invitation mail
           // Yii::info("send invitation as moderator");
            if ($this->sendInvitationMail($invitingCompany)) {
                // Succeeded
                return true;
            } 
        }


        //if user Superadmin or Admin
        if (Yii::$app->user->can('superadmin') ||  Yii::$app->user->can('admin')) {
            // Try to send the invitation mail
            //Yii::info("send invitation as admin");
            if ($this->sendInvitationMailAsAdmin($invitingCompany)) {
                // Succeeded
                return true;
            } 

        }
      
			
        } catch (\Exception $e) {
            Yii::error("Error during user invitation(inviteUser). The error was: {$e->getMessage()}");
        }
        return false;
    }

    /**
     * Send invitation mail to current user
     *
     * @param bool $adminInvitation Whether send mail for new company or new user within existing company
     * @return bool
     */
    public function sendInvitationMail(bool $adminInvitation) : bool
    {
        // Check if token is persistent
        if (empty($this->auth_key)) {
            return false;
        }

        // link expire date, its two weeks from invitation time
        $date = strtotime($this->invitation_time);
        $date = strtotime("+2 weeks", $date);
        $expireDate = date('d.m.Y H:i:s', $date);
        $userCompany = CompaniesHasUsers::find()->where([ 'user_id' => $this->id])->one();
        $company = Company::find()->where([ 'id' => $userCompany->company_id])->one();
        $companyName = $company->name;
        // Send mail
        if ($adminInvitation) {
            $sendMail = MailHelper::sendCompanyInvitationMail([
                'email' => $this->getDecryptedEmail(),
                'salutation' => $this->salutation,
                'firstname' => $this->getDecryptedFirstname(),
                'lastname' => $this->getDecryptedLastname(),
                'companyName' => (isset($companyName)) ? $company->name : '',
                'companyInvitation' => 1,
                'expireDate' => $expireDate,
                'token' => $this->auth_key
            ]);
        } else {

            $sendMail = MailHelper::sendInvitationMail([
                'email' => $this->getDecryptedEmail(),
                'salutation' => $this->salutation,
                'firstname' => $this->getDecryptedFirstname(),
                'lastname' => $this->getDecryptedLastname(),
                'bySalutation' => Yii::$app->user->identity->salutation,
                'byFirstname' => Yii::$app->user->identity->getDecryptedFirstname(),
                'byLastname' => Yii::$app->user->identity->getDecryptedLastname(),
                'companyName' => (isset($companyName)) ? $company->name : '',
                'companyInvitation' => 0,
                'expireDate' => $expireDate,
                'token' => $this->auth_key
            ]);
        }

        // Check if mail sent successfully
        return $sendMail;
    }


   /**
     * Send invitation mail to current user
     *
     * @param bool $adminInvitation Whether send mail for new company or new user within existing company
     * @return bool
     */
    public function sendInvitationMailAsAdmin() : bool
    {
        // Check if token is persistent
        if (empty($this->auth_key)) {
            return false;
        }

        // link expire date, its two weeks from invitation time
        $date = strtotime($this->invitation_time);
        $date = strtotime("+2 weeks", $date);
        $expireDate = date('d.m.Y H:i:s', $date);
        $userCompany = CompaniesHasUsers::find()->where([ 'user_id' => $this->id])->one();
        $company = Company::find()->where([ 'id' => $userCompany->company_id])->one();
        $companyName = $company->name;
        // Send mail

        $sendMail = MailHelper::sendInvitationMailAsAdmin([
                'email' => $this->getDecryptedEmail(),
                'salutation' => $this->salutation,
                'firstname' => $this->getDecryptedFirstname(),
                'lastname' => $this->getDecryptedLastname(),
                'bySalutation' => Yii::$app->user->identity->salutation,
                'byFirstname' => Yii::$app->user->identity->getDecryptedFirstname(),
                'byLastname' => Yii::$app->user->identity->getDecryptedLastname(),
                'companyName' => (isset($companyName)) ? $company->name : '',
                'companyInvitation' => 0,
                'expireDate' => $expireDate,
                'token' => $this->auth_key
            ]);
        
        // Check if mail sent successfully
        return $sendMail;
    }



    /**
     * Generates saves user data and trigger the invitation email by Super Admin import
     *
     * @param int $companyID if there is import users from excel file
     *
     * @return bool
     * @throws \Exception
     * @throws \Throwable
     */
    public function importInviteUser(int $companyID = null, $FileData) : bool
    {

        // Set invitation time
        $this->invitation_time = date('Y-m-d H:i:s');
        
        // Get company ID 
        $company_ID = (isset($companyID))? $companyID: Yii::$app->session->get('companyId');
        
        // Create the user
        if (!$this->createUser()) {
            return false;
        }
        
        try {
            // Assign user to company of current user
            if (Yii::$app->user->can(User::ROLE_MODERATOR)   || Yii::$app->user->can(User::ROLE_SUPERADMIN)) {
				
				if(isset($company_ID))
                {
					// Get current users company
					if (!$company = Company::findIdentity((int)$company_ID)) {
						// Could not get the current users company; delete user
						$this->delete();
						return false;
					}
					
					// Try to assign new user to current users company
					if (!$this->assignUserToCompany($company->id)) {
						$this->delete();
						return false;
					}
				}
            }
			
            // Send invitation mail
            if ($this->sendImportInvitationMail($FileData, $company->id )) {
                return true;
            }
			
        } catch (\Exception $e) {
            Yii::error("Error during user invitation(importInviteUser). The error was: {$e->getMessage()}");
        }
        return false;
    }

	/**
     * Send invitation mail to current user when impoting by super user
     *
     * @param bool $adminInvitation Whether send mail for new company or new user within existing company
     * @return bool
     */
    public function sendImportInvitationMail( $FileData, $companyId ) : bool
    {
        // Check if token is persistent
        if (empty($this->auth_key)) {
            return false;
        }
        
        // link expire date, its two weeks from invitation time
        $date = strtotime($this->invitation_time);
        $date = strtotime("+2 weeks", $date);
        $expireDate = date('d.m.Y H:i:s', $date);
        
        // Send mail
    
        $company = Company::find()->where([ 'id' => $companyId])->one();
        $companyName = $company->name;

        $sendMail = MailHelper::sendImportInvitationMail([
            'email' => $this->getDecryptedEmail(),
            'salutation' => $this->salutation,
            'firstname' => $this->getDecryptedFirstname(),
            'lastname' => $this->getDecryptedLastname(),
            'bySalutation' => Yii::$app->user->identity->salutation,
            'byFirstname' => Yii::$app->user->identity->getDecryptedFirstname(),
            'byLastname' => Yii::$app->user->identity->getDecryptedLastname(),
            'companyName' => (isset($companyName)) ? $companyName : '',
            'expireDate' => $expireDate,
            'fileName' => $FileData->name,
            'fileEmail' => $FileData->email,
            'token' => $this->auth_key
        ]);
        if($sendMail)
        	return true;
	}

    /**
     * Saves new user in database.
     * Encrypts needed data before inserting data into database.
     *
     * @param bool $withPassword
     *
     * @return bool
     * @throws \Exception
     */
    public function createUser(bool $withPassword = false) : bool
    {
        // Validate user data
        if (!$this->validate()) {
            return false;
        }

        // Begin with transaction
        $transaction = \Yii::$app->db->beginTransaction();

        
        try {
            // Encrypt and hash user data before saving
            $this->encryptUserData();
            $this->generateAuthKey();

            //Set language

            $this->language = "de";

            // Save password if it has been set
            if ($withPassword) {
                $this->setPassword($this->password);
            }

            // Save user
            if (!$this->save(false)) {
                // Reset transaction
                $transaction->rollBack();

                return false;
            }

            // assign role if set
            if ($this->role && $this->assignRole($this->role)) {
                // Save transaction
                $transaction->commit();

                return true;
            }
        } catch (\Exception $e) {
            Yii::error("Error during user creation. The error was: {$e->getMessage()}");
        }

        // Saving failed
        $transaction->rollBack();
        return false;
    }

    /**
     * Encrypt current users data
     *
     * @throws Exception
     */
    public function encryptUserData()
    {
        $emailIsDecryptable = WflSimpleCryptography::decryptData($this->email, $this->cryptographic_key);
        if (!empty($this->email) && $emailIsDecryptable === false) {
            $this->username = WflSimpleCryptography::generateHash($this->email);
            $this->email    = WflSimpleCryptography::encryptData($this->email, $this->cryptographic_key);
        }

        $firstnameIsDecryptable = WflSimpleCryptography::decryptData($this->firstname, $this->cryptographic_key);
        if (!empty($this->firstname) && $firstnameIsDecryptable === false) {
            $this->firstname = WflSimpleCryptography::encryptData($this->firstname, $this->cryptographic_key);
        }

        $lastnameIsDecryptable = WflSimpleCryptography::decryptData($this->lastname, $this->cryptographic_key);
        if (!empty($this->lastname) && $lastnameIsDecryptable === false) {
            $this->lastname = WflSimpleCryptography::encryptData($this->lastname, $this->cryptographic_key);
        }

        $phoneIsDecryptable = WflSimpleCryptography::decryptData($this->phone, $this->cryptographic_key);
        if (!empty($this->phone) && $phoneIsDecryptable === false) {
            $this->phone = WflSimpleCryptography::encryptData($this->phone, $this->cryptographic_key);
        }
    }

    /**
     * Decrypt current users data
     */
    public function decryptUserData()
    {
        $email = WflSimpleCryptography::decryptData($this->email, $this->cryptographic_key);
        if ($email !== false) {
            $this->email = $email;
        }

        $firstname = WflSimpleCryptography::decryptData($this->firstname, $this->cryptographic_key);
        if ($firstname !== false) {
            $this->firstname = $firstname;
        }

        $lastname = WflSimpleCryptography::decryptData($this->lastname, $this->cryptographic_key);
        if ($lastname !== false) {
            $this->lastname = $lastname;
        }

        $phone = WflSimpleCryptography::decryptData($this->phone, $this->cryptographic_key);
        if ($phone !== false) {
            $this->phone = $phone;
        }
    }

    /**
     * @param $companyId
     * @return bool
     */
    public function assignUserToCompany($companyId)
    {
        try {
            //now save the connection user to company
            $companyUser = new CompaniesHasUsers();
            $companyUser->company_id = $companyId;
            $companyUser->user_id = $this->id;

            return $companyUser->save();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }
    
    /**
     * @param $companyId
     * @param $userId
     * @return bool
     */
    public static function assignCompanyToUser($companyId, $userId)
    {
        try {
            //now save the connection company to user (Restricted Admin)
            $userCompany = new UsersHasCompanies();
            $userCompany->company_id = $companyId;
            $userCompany->user_id = $userId;
            
            return $userCompany->save();
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }

    /**
     * Fetches a user by given auth key.
     *
     * @param $authKey
     *
     * @return array|null|\yii\db\ActiveRecord|User
     */
    public static function findUserByAuthKey($authKey)
    {
        return static::find()->where(['auth_key' => $authKey])->limit(1)->one();
    }

    /**
     * Check if the invitation time is not older than specified in self::VALID_INVITE_TOKEN_EXPRESSION_STRING
     *
     * @param $token
     *
     * @return string
     */
    public static function isInvitationLinkValid($token): string
    {
        $expressionTimeComparison = new Expression(self::VALID_INVITE_TOKEN_EXPRESSION_STRING);

        return self::find()
                   ->where(['auth_key' => $token])
                   ->andWhere(['>=', 'invitation_time', $expressionTimeComparison])
                   ->exists();
    }


    /**
     * Saves the user with password if validation is successful
     *
     * @return bool
     */
    public function signup() : bool
    {
        if (!$this->validate()) {
            return false;
        }

        try {
            $this->encryptUserData();

            $this->setPassword($this->password);
            $this->generateAuthKey();

            return $this->save(false);
        } catch (Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }

    /**
     * Checks which roles can be assigne by current user
     *
     * @return array
     */
    public static function getAssignableRoles()
    {
        $roles = [];
        $auth  = Yii::$app->authManager;
        // check for admin
        if (Yii::$app->user->can('assignAdmin')) {
            $adminRole               = $auth->getRole(self::ROLE_ADMIN);
            $roles[$adminRole->name] = Yii::t('app', $adminRole->description);
        }
        
        // check for admin
        if (Yii::$app->user->can('assignRestrictedAdmin')) {
            $resadminRole               = $auth->getRole(self::ROLE_RESTRICTEDADMIN);
            $roles[$resadminRole->name] = Yii::t('app', $resadminRole->description);
        }

        // check for moderator
        if (Yii::$app->user->can('assignModerator')) {
            $modRole               = $auth->getRole(self::ROLE_MODERATOR);
            $roles[$modRole->name] = Yii::t('app', $modRole->description);
        }

        //check for user
        if (Yii::$app->user->can('assignUser')) {
            $userRole               = $auth->getRole(self::ROLE_USER);
            $roles[$userRole->name] = Yii::t('app', $userRole->description);
        }

        return $roles;
    }

    /**
     * Get query of user list filtered by current users company
     *
     * @return \Yii\db\Query
     */
    public static function listQuerySuperadmin()
    {
        return User::find()
                   ->innerJoin(
                       AuthAssignment::tableName(),
                       AuthAssignment::tableName() . '.user_id = ' . User::tableName() . '.id'
                   )
                   ->where([
                       'AND',
                       //['=', User::tableName() . '.status', User::STATUS_ACTIVE],
                       ['IN', User::tableName() . '.status', [User::STATUS_ACTIVE, User::STATUS_DELETED]],
                       ['<>', User::tableName() . '.id', Yii::$app->user->id],
                       ['IN', AuthAssignment::tableName() . '.item_name', [User::ROLE_SUPERADMIN, User::ROLE_ADMIN, User::ROLE_RESTRICTEDADMIN]]
                   ]);
    }

    /**
     * Get query of user id with the role superadmin
     *
     * @return \Yii\db\Query
     */
    public static function getAllSuperadminIds()
    {
       
        return AuthAssignment::find()
       ->where([ 'item_name' => User::ROLE_SUPERADMIN ])
       ->orWhere([ 'item_name' => User::ROLE_ADMIN ])
       ->orWhere([ 'item_name' =>User::ROLE_RESTRICTEDADMIN ])
       ->all();
            
      
    }
    
    
    
    /**
     * Get query of user list filtered by current users company
     *
     * @return \Yii\db\Query
     */
    public static function listQueryModerator()
    {
        // Find companies of current user
        $companyIds = CompaniesHasUsers::find()->where(['user_id' => Yii::$app->user->id])->asArray()->all();
        $companyIds = ArrayHelper::map($companyIds, 'company_id', 'company_id');

        return User::find()
                   ->innerJoin(
                    AuthAssignment::tableName(),
                    AuthAssignment::tableName() . '.user_id = ' . User::tableName() . '.id'
                   )
                   ->where([
                       'AND',
                       //['=', User::tableName() . '.status', User::STATUS_ACTIVE],
                       ['IN', User::tableName() . '.status', [User::STATUS_ACTIVE, User::STATUS_DELETED]],
                       ['<>', User::tableName() . '.id', Yii::$app->user->id],
                       ['IN', CompaniesHasUsers::tableName() . '.company_id', $companyIds]
                   ]);
    }


     /**
     * Get query of user list filtered by current users company
     *
     * @return \Yii\db\Query
     */
    public static function listQueryModeratorCompanyUsers()
    {
        // Find companies of current user
        //$companyIds = CompaniesHasUsers::find()->where(['user_id' => Yii::$app->user->id])->asArray()->all();
        //$companyIds = ArrayHelper::map($companyIds, 'company_id', 'company_id');
        $companyId = Yii::$app->session->get('companyId');

        return User::find()
                ->alias('u')
                ->innerJoin(
                    CompaniesHasUsers::tableName() . ' cu',
                    'cu.user_id = u.id'
                )
                ->where([
                    'AND',
                    [ '=', 'cu.company_id', $companyId ],
                    [ '=', 'u.status', User::STATUS_ACTIVE ]     
                ])
                ->all();
    }




    /**
     * Get Moderators of a company
     *
     * @return \Yii\db\Query
     */
    public static function listCompanyModeratorsWithNewsletter()
    {
            // get current company
        $company = Company::findIdentity((int)Yii::$app->session->get('companyId'));

        return User::find()
        ->alias('u')
        ->leftJoin(
            CompaniesHasUsers::tableName() . ' cu',
            'cu.user_id = u.id'
            )
        ->leftJoin(
            AuthAssignment::tableName(). ' ua',
            'ua.user_id = u.id'
            )
        ->where([
            'AND',
            ['=', 'u.status', User::STATUS_ACTIVE],
            ['=', 'cu.company_id', $company->id],
            ['=', 'ua.item_name', User::ROLE_MODERATOR],
            ['=', 'u.newsletter', 1]
        ])
        ->asArray()->all();
    }
	
	    /**
     * Get query of all user list for a given company
     * 
     * @param $companyId
     * @return \Yii\db\Query
     */
    public static function listCompanyAllUsers($companyId)
    {
        // get all the Moderators and Users
        return User::find()
        ->innerJoin(
            CompaniesHasUsers::tableName(),
            CompaniesHasUsers::tableName() . '.user_id = ' . User::tableName() . '.id'
            )
        ->where([
            CompaniesHasUsers::tableName() . '.company_id' => $companyId
        ])
        ->asArray()->all();
    }

	    /**
     * Get query of all user list for a given company as object
     * 
     * @param $companyId
     * @return \Yii\db\Query
     */
    public static function listCompanyAllUsersById($companyId)
    {
        // get all the Moderators and Users
        return User::find()
        ->innerJoin(
            CompaniesHasUsers::tableName(),
            CompaniesHasUsers::tableName() . '.user_id = ' . User::tableName() . '.id'
            )
        ->where([
            CompaniesHasUsers::tableName() . '.company_id' => $companyId
        ])
        ->all();
    }

    /**
     * Get first role of current user
     *
     * @return mixed|\yii\rbac\Role
     */
    public function getFirstRole()
    {
        // Get roles from user
        $roles = Yii::$app->authManager->getRolesByUser($this->id);

        // Return first role
        return array_shift($roles);
    }

     /**
     * Get first role of current user as String
     *
     * @return string
     */
    public function getFirstRoleAsString()
    {
        // Get roles from user
        $role = AuthAssignment::find()->where([ 'user_id' => $this->id ])->one();

        // Return first role
        return $role->item_name;
    }




    /**
     * Get moderator user id by company id
     *
     * @param int $companyId
     * @return array|null|\yii\db\ActiveRecord|User
     */
    public static function getModeratorByCompanyId(int $companyId)
    {
        return User::find()
            ->joinWith(["companies c"])
            ->where(["c.id" => $companyId])
            ->one();
    }


    /**
     * Get the available departments
     *
     * @return array
     */
    public static function getDepartments(): array
    {
   

         return Departments::find()->orderBy('name')->asArray()->all();

    }
	 


	 /**
     * Get query of user list filtered by Moderators
     *
     * @return \Yii\db\Query
     */
    public static function listModerator()
    {
        // get all the Moderators
        return User::find()
            ->innerJoin(
                AuthAssignment::tableName(),
                AuthAssignment::tableName() . '.user_id = ' . User::tableName() . '.id'
                )
            ->where([
                'AND',
                ['=', User::tableName() . '.status', User::STATUS_ACTIVE],
                ['=', User::tableName() . '.newsletter', 1],
				['IS NOT', User::tableName() . '.password_hash', NULL],
                ['IN', AuthAssignment::tableName() . '.item_name', [User::ROLE_MODERATOR]]
            ])
            ->all();
    }
	
	/**
     * Send Newsletter Email to the user
     *
     * @param object $user the user object to whome send this email
     * @param string $emailSubject newsletter email subject
     * @param string $emailBody newsletter email body
     * @return bool
     */
    public static function sendModeratorNewsletterMail($emailSubject, $emailBody, $user = NULL, $attachments = []) : bool
    {
        // Send mail
        if(isset($user)){
           
            if ( $userCompany = CompaniesHasUsers::find()->where([ 'user_id' => $user->id])->one() )
             {
             
                $company = Company::find()->where([ 'id' => $userCompany->company_id])->one(); 
                $companyName = $company->name;
             }
            else 
             {
                $companyName = "";
             } 


            $sendMail = MailHelper::sendNewsletterMail([
                'email' => $user->getDecryptedEmail(),
                'salutation' => $user->salutation,
                'firstname' => $user->getDecryptedFirstname(),
                'lastname' => $user->getDecryptedLastname(),
                'emailSubject' => $emailSubject,
                'emailBody' => $emailBody,
                'attachments' => $attachments,
                'companyName' => (isset($companyName)) ? $companyName : '',
            ]);
        }else{
            $sendMail = MailHelper::sendNewsletterMail([
                'email' => 'beratung@ddsc.de',
                'salutation' => 2,
                'firstname' => 'FirstName',
                'lastname' => 'LastName',
                'emailSubject' => $emailSubject,
                'emailBody' => $emailBody,
                'attachments' => $attachments,
                'companyName' => (isset($companyName)) ? $companyName : '',
            ]);
        }
        
        // Check if mail sent successfully
        return $sendMail;
    }
    
    /**
     * Send Userlist mail to Administrator when Moderator upload file
     *
     * @return bool
     */
    public function sendUserlistMail($company, $extension) : bool
    {
        $file = '../../uploads/user-import/' . $company->id . '.' . $extension;
            
        // Send mail
        $companyId = (int)Yii::$app->session->get('companyId');
        $company = Company::find()->where([ 'id' => $companyId])->one();
        $companyName = $company->name;


        $sendMail = MailHelper::sendImportUserlistMail([
            'email' => $this->getDecryptedEmail(),
            'salutation' => $this->salutation,
            'firstname' => $this->getDecryptedFirstname(),
            'lastname' => $this->getDecryptedLastname(),
            'company' => (isset($company)) ? $company: '',
            'companyName' => (isset($companyName)) ? $company->name : '',
            'file' => (file_exists($file)) ? $file: ''
            
        ]);
        
        // Check if mail sent successfully
        return $sendMail;
    }



    /**
     * Get Language for Users
     * @return mixed
     */
    public static function getLanguage($userId)
    {
        

        $language =User::find()
        ->where(["id" => $userId])
        ->one();

       if (!$language || !$userId){
        $languageUser = "de";
       }else {
        $languageUser = $language['language'];
       }
      
        return $languageUser;
    } 
    
     /**
     * Get Language for Users
     * @return mixed
     */
    public static function setLanguage($userId, $language)
    {
      if(!$language)
      {
        $language ='de';
         
      }

       try {
        
        
        
        $user = User::findOne($userId);
        $user->language = $language;
        $user->save();

        
       
       } catch (\Exception $e) {
        Yii::error($e->getMessage());
      }
    } 

 

}
