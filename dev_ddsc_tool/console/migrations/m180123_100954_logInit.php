<?php

use yii\db\Migration;

/**
 * Class m180123_100954_logInit
 */
class m180123_100954_logInit extends Migration
{
    /**
     * @inheritdoc
     */
    public function safeUp()
    {

        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            // http://stackoverflow.com/questions/766809/whats-the-difference-between-utf8-general-ci-and-utf8-unicode-ci
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('log', [
            'id' => $this->bigPrimaryKey(),
            'level' => $this->integer(),
            'category' => $this->string(),
            'log_time' => $this->double(),
            'prefix' => $this->text(),
            'message' => $this->text(),
            'controller' => $this->text(),
        ], $tableOptions);

        $this->createIndex('idx_log_level', 'log', 'level');
        $this->createIndex('idx_log_category', 'log', 'category');
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropTable('log');

        return false;
    }


}
