<?php

use yii\db\Schema;
use yii\db\Migration;

class m180522_154913_activity_templates extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%activity_templates}}',
            [
                'id'=> $this->primaryKey(11),
                'template'=> $this->string(255)->notNull(),
            ],$tableOptions
        );

    }

    public function safeDown()
    {
        $this->dropTable('{{%activity_templates}}');
    }
}
