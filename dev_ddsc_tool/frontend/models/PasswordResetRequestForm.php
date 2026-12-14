<?php
namespace frontend\models;

use common\components\MailHelper;
use common\modules\WflSimpleCryptography\WflSimpleCryptography;
use Yii;
use yii\base\Model;
use common\models\User;
use common\models\gii\CompaniesHasUsers;
use common\models\Company;

/**
 * Password reset request form
 */
class PasswordResetRequestForm extends Model
{
    public $email;


    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            ['email', 'trim'],
            ['email', 'filter', 'filter' => 'strtolower'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'emailExists'],
        ];
    }

    /**
     * Checks if email exists in database
     *
     * @param $attribute
     * @param $params
     * @param $validator
     * @throws \yii\base\Exception
     */
    public function emailExists($attribute, $params, $validator)
    {
        // username is equal email. username is hashed and can be easily be found without knowing the exact user
        // email is encrypted with user specific key which can only be decrypted by knowing the user.
        $user = user::find()->where([
            'username' => WflSimpleCryptography::generateHash($this->$attribute),
            'status' => User::STATUS_ACTIVE
        ]);

        // check if given rolen is in assignable roles or invalid
        if (!$user) {
            $this->addError($attribute, Yii::t('app', 'Ihre E-Mail Adresse wurde nicht gefunden.'));
        }
    }

    /**
     * Sends an email with a link, for resetting the password.
     *
     * @return bool whether the email was send
     * @throws \yii\base\Exception
     */
    public function sendEmail()
    {
        /* @var $user User */
        $user = User::findOne([
            'status' => User::STATUS_ACTIVE,
            'username' => WflSimpleCryptography::generateHash($this->email),
        ]);

        if (!$user) {
            return false;
        }

        // Generate reset token if one is required
        if (!User::isPasswordResetTokenValid($user->password_reset_token)) {
            $user->generatePasswordResetToken();
            if (!$user->save(false)) {
                return false;
            }
        }

        if($userCompany = CompaniesHasUsers::find()->where([ 'user_id' => $user->id])->one())
        {
            $company = Company::find()->where([ 'id' => $userCompany->company_id])->one();
            $companyName = $company->name;

        } else {
           
            $companyName = "";

        }


        // Send mail with reset token
        return MailHelper::sendPasswordResetTokenMail([
            'email' => $user->getDecryptedEmail(),
            'firstname' => $user->getDecryptedFirstname(),
            'lastname' => $user->getDecryptedLastname(),
            'companyName' => (isset($companyName)) ? $companyName : '',
            'token' => $user->password_reset_token
        ]);
    }
}
