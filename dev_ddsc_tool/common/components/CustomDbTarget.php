<?php

namespace common\components;

use Yii;
use yii\log\DbTarget;

/**
 * Custom DB Target model which logs additional fields
 *
 * @author       web-for-life
 */
class CustomDbTarget extends DbTarget
{
    /**
     * Stores the log data into the database table
     */
    public function export()
    {
        $tableName = $this->db->quoteTableName($this->logTable);

        $sql = "INSERT INTO $tableName ([[level]], [[category]], [[log_time]], [[prefix]], [[controller]], [[message]])
                VALUES (:level, :category, :log_time, :prefix, :controller, :message)";

        $command = $this->db->createCommand($sql);

        //get the controller
        $controllerId = Yii::$app->controller->id.'/'.Yii::$app->controller->action->id;

        foreach ($this->messages as $message) {
            list($text, $level, $category, $timestamp) = $message;
            if (!is_string($text)) {
                // exceptions may not be serializable if in the call stack somewhere is a Closure
                if ($text instanceof \Throwable || $text instanceof \Exception) {
                    $text = (string)$text;
                } else {
                    $text = VarDumper::export($text);
                }
            }
            $command->bindValues([
                ':level' => $level,
                ':category' => $category,
                ':log_time' => $timestamp,
                ':prefix' => $this->getMessagePrefix($message),
                ':controller' => $controllerId,
                ':message' => $text,
            ])->execute();
        }
    }
}
