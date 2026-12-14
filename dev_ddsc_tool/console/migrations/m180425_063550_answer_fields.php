<?php

use yii\db\Schema;
use yii\db\Migration;

class m180425_063550_answer_fields extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%answer_fields}}',
            [
                'id'=> Schema::TYPE_PK,
                'answer_group_id'=> Schema::TYPE_INTEGER."(11) NOT NULL",
                'title'=> Schema::TYPE_TEXT." NOT NULL",
                'created_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP",
                'updated_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
                'encrypt_answer'=> Schema::TYPE_TINYINT."(1) NULL DEFAULT 0",
            ],$tableOptions
        );
        $this->createIndex('fk_answer_fields_answer_groups1_idx','{{%answer_fields}}',['answer_group_id'],false);

    }

    public function safeDown()
    {
        $this->dropIndex('fk_answer_fields_answer_groups1_idx', '{{%answer_fields}}');
        $this->dropTable('{{%answer_fields}}');
    }
}
