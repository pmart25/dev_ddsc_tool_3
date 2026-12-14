<?php

namespace frontend\models;

use Yii;

/**
 * Class AjaxCalls
 *
 * @package frontend\models
 */
class AjaxCalls
{
    const RESPONSE_SUCCESS = "success";
    const RESPONSE_ERROR = "error";
    const RESPONSE_VALIDATION = "validation";

    // Error Codes
    const ERROR_CODE_DEFAULT = 418;
    const ERROR_BAD_REQUEST = 400;
    const ERROR_FORBIDDEN = 403;
    const ERROR_METHOD_NOT_ALLOWED = 405;
    const ERROR_UNSUPPORTED_MEDIA_TYPE = 415;

    /**
     * Return error widget
     *
     * @param array|string $errors Plain array of error messages
     * @param int $code
     *
     * @return string
     */
    public static function returnError($errors, int $code = AjaxCalls::ERROR_CODE_DEFAULT)
    {
        Yii::$app->controller->layout = false;

        // Give frontend the hint we got an error
        Yii::$app->response->statusCode = $code;

        // Return error widget for display
        return Yii::$app->controller->render(
            '@frontend/views/widgets/error',
            [ 'errors' => $errors ]
        );
    }
    
    /**
     *
     * Return message widget
     * Possible types are Bootstrap alert types:
     * https://getbootstrap.com/docs/4.0/components/alerts/#link-color
     *
     * @param @required string $message Plain string for message
     * @param string $title [optional] title of message box, with default no title
     * @param string $type [optional] type of message, with default as success-type
     *
     * @return string
     */
    public static function returnMessage($message, $title = "", $type = "success")
    {
        Yii::$app->controller->layout = false;
        
        return Yii::$app->controller->render(
            '@frontend/views/widgets/message',
            [
                "title" => $title,
                "message" => $message,
                "type" => $type
            ]
        );
    }
}
