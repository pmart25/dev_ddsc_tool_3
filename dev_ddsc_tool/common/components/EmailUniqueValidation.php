<?php
/**
 * EmailUniqueValidation.php
 *
 * @package    common\components
 * @copyright  Web For Life 2018
 * @link http://web-for-life.com
 */

namespace common\components;

use Yii;
use yii\validators\Validator;
use common\models\User;

/**
 * Class EmailUniqueValidation
 * Check if the email hash is already registered
 *
 * @package common\components
 * @copyright  Web For Life 2018
 */
class EmailUniqueValidation extends Validator
{
    /**
     * Validates the uniqueness of the email address
     * This method serves as the inline validation for email
     *
     * @param \yii\base\Model $model
     * @param string $attribute the attribute currently being validated
     * @throws \yii\base\Exception
     * @internal param array $params the additional name-value pairs given in the rule
     */
    public function validateAttribute($model, $attribute)
    {
        // Find user from validation
        $user = User::findByUsername(trim(strtolower($model->$attribute)));

        // Check if a user record with this username exists and except,
        // if the found user is the same as the one validated
        if ($user && $user->id !== $model->id) {
            $this->addError($model, $attribute, Yii::t('app', 'Diese E-Mail Adresse wurde bereits registriert.'));
        }
    }
}
