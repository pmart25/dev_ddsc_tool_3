<?php

use yii\db\Schema;
use yii\db\Migration;

class m180425_063559_questionnaires extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%questionnaires}}',
            [
                'id'=> Schema::TYPE_PK,
                'title'=> Schema::TYPE_TEXT." NOT NULL",
                'created_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP",
                'updated_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
            ],$tableOptions
        );

    }

    public function safeDown()
    {
        $this->dropTable('{{%questionnaires}}');
    }
}
