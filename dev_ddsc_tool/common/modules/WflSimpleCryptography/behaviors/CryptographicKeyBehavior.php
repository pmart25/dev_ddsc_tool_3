<?php
/**
 * @copyright Copyright (c) 2018 Web For Life e. K.
 */

namespace common\modules\WflSimpleCryptography\behaviors;

use common\modules\WflSimpleCryptography\WflSimpleCryptography;
use yii\base\InvalidCallException;
use yii\db\BaseActiveRecord;
use yii\behaviors\AttributeBehavior;

/**
 * CryptographicKeyBehavior automatically fills the specified attributes with a new generated key for encryption.
 *
 * To use CryptographicKeyBehavior, insert the following code to your ActiveRecord class:
 *
 * ```php
 * use common\modules\WflSimpleCryptography\CryptographicKeyBehavior;
 *
 * public function behaviors()
 * {
 *     return [
 *         CryptographicKeyBehavior::className(),
 *     ];
 * }
 * ```
 *
 * By default, CryptographicKeyBehavior will fill the `cryptographic_key` attribute with a new key
 * when the associated AR object is being inserted.
 *
 * Because attribute values will be set automatically by this behavior, they are usually not user input and should
 * therefore not be validated, i.e. `CryptographicKeyBehavior` should not appear in the
 * [[\yii\base\Model::rules()|rules()]] method of the model.
 *
 *
 * For the above implementation to work with MySQL database, please declare the columns(`created_at`) as blob.
 *
 * If your attribute names are different or you want to use a different way of calculating the cryptograhpic_key,
 * you may configure the [[createdAtAttribute]] and [[value]] properties like the following:
 *
 * ```php
 * use yii\db\Expression;
 *
 * public function behaviors()
 * {
 *     return [
 *         [
 *             'class' => CryptographicKeyBehavior::className(),
 *             'createdAtAttribute' => 'cryptographic_key',
 *             'value' => 'your key',
 *         ],
 *     ];
 * }
 * ```
 *
 * @author David Kurt <david.kurt@web-for-life.com>
 */
class CryptographicKeyBehavior extends AttributeBehavior
{
    /**
     * @var string the attribute that will receive timestamp value
     * Set this property to false if you do not want to record the creation time.
     */
    public $createdAtAttribute = 'cryptographic_key';

    /**
     * {@inheritdoc}
     *
     * In case, when the value is `null`, a new key will be created by the default module method
     */
    public $value;


    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();

        if (empty($this->attributes)) {
            $this->attributes = [
                BaseActiveRecord::EVENT_INIT => [$this->createdAtAttribute],
            ];
        }
    }

    /**
     * {@inheritdoc}
     * @throws \yii\base\Exception
     */
    protected function getValue($event)
    {
        if ($this->value === null) {
            return WflSimpleCryptography::generateRandomString();
        }

        return parent::getValue($event);
    }
}
