<?php
namespace common\modules\WflSimpleCryptography;

use Yii;
use \yii\base\Module;

/**
 * WflSimpleCryptography model
 */
class WflSimpleCryptography extends Module
{

    /**
     * Encrypt data
     *
     * @param string $data
     * @param string $secretKey
     *
     * @return string
     */
    public static function encryptData($data, string $secretKey)
    {
        if (!isset(Yii::$app->params['encryption_key']) || empty(Yii::$app->params['encryption_key'])) {
            die('No encryption_key available');
        }

        $secretKey .= Yii::$app->params['encryption_key'];

        return Yii::$app->getSecurity()->encryptByKey($data, $secretKey);
    }

    /**
     * Decrypt data
     *
     * @param string $data
     * @param string $secretKey
     *
     * @return bool|string
     */
    public static function decryptData($data, string $secretKey)
    {
        if (!isset(Yii::$app->params['encryption_key']) || empty(Yii::$app->params['encryption_key'])) {
            die('No encryption_key available');
        }

        $secretKey .= Yii::$app->params['encryption_key'];

        return Yii::$app->getSecurity()->decryptByKey($data, $secretKey);
    }

    /**
     * Generate a random string for salts and encryption passwords
     *
     * @param int $length Length of the random string
     * @return string
     * @throws \yii\base\Exception
     */
    public static function generateRandomString(int $length = 64) : string
    {
        return Yii::$app->getSecurity()->generateRandomKey($length);
    }

    /**
     * Generate a hash for the supplied data
     *
     * @param string $data
     *
     * @return string
     * @throws \yii\base\Exception
     */
    public static function generateHash($data) : string
    {
        if (!isset(Yii::$app->params['hashing_key']) || empty(Yii::$app->params['hashing_key'])) {
            die('No hashing_key available.');
        }

        return str_replace($data, '', Yii::$app->getSecurity()->hashData($data, Yii::$app->params['hashing_key']));
    }
}
