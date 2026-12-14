<?php
namespace frontend\models;

use Yii;
use yii\base\Model;
use yii\base\InvalidParamException;
use common\models\User;

/**
 * Password reset form
 */
class ResetPasswordForm extends Model
{
    /** @var int EXPIRY_TIME 3 hours */
    const EXPIRY_TIME = 60*60*3;

    /** @var string $password */
    public $password;

    /** @var string $repeatPassword */
    public $repeatPassword;

    /** @var \common\models\User $user */
    private $user;

    /**
     * Creates a form model given a token.
     *
     * @param string $token
     * @param array $config name-value pairs that will be used to initialize the object properties
     * @throws \yii\base\InvalidParamException if token is empty or not valid
     */
    public function __construct(string $token, $config = [])
    {
        // Check if there is any token
        if (empty($token)) {
            throw new InvalidParamException(Yii::t('app', 'Das Passwort darf nicht leer sein.'));
        }

        // Try to find the user
        $this->user = User::findByPasswordResetToken($token);
        if (!$this->user) {
            throw new InvalidParamException(Yii::t('app', 'Ihr Passwort-Link ist ungültig.'));
        }

        // Check expiry date
        if (!$this->validateTokenExpiry($token)) {
            throw new InvalidParamException(Yii::t('app', 'Ihr Passwort-Link ist abgelaufen.'));
        }

        parent::__construct($config);
    }

    /**
     * @inheritdoc
     */
    public function rules() : array
    {
        return [
            [['password', 'repeatPassword'], 'required'],
            ['password', 'string', 'min' => 8],
            [
                'repeatPassword',
                'compare',
                'compareAttribute' => 'password',
                'skipOnEmpty' => false,
                'message' => Yii::t('app', 'Passwörter stimmen nicht überein.')
            ]
        ];
    }

    /**
     * Use attribute labels from user
     *
     * @return array
     */
    public function attributeLabels() : array
    {
        return [
            'password' => Yii::t('app', 'Passwort'),
            'repeatPassword' => Yii::t('app', 'Passwort wiederholen')
        ];
    }

    /**
     * Resets password.
     *
     * @return bool if password was reset.
     * @throws \yii\base\Exception
     */
    public function resetPassword() : bool
    {
        $user = $this->user;
        $user->setPassword($this->password);
        $user->removePasswordResetToken();

        return $user->save(false);
    }

    /**
     * Check if password reset token is expired
     *
     * @param string $token
     * @return bool
     */
    private function validateTokenExpiry(string $token) : bool
    {
        try {
            // Extract timestamp from token
            $timestamp = (int)substr($token, -10);

            if (time() < $timestamp + self::EXPIRY_TIME) {
                return true;
            }
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
        }
        return false;
    }
}
