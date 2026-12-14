<?php

use yii\db\Schema;
use yii\db\Migration;

class m180425_063552_answers extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%answers}}',
            [
                'id'=> Schema::TYPE_PK,
                'answer_field_id'=> Schema::TYPE_INTEGER."(11) NOT NULL",
                'user_id'=> Schema::TYPE_INTEGER."(11) NOT NULL",
                'is_answered'=> Schema::TYPE_TINYINT."(1) NOT NULL DEFAULT 0",
                'value'=> Schema::TYPE_BINARY." NULL DEFAULT NULL",
                'cryptographic_key'=> Schema::TYPE_BINARY." NULL DEFAULT NULL",
                'created_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP",
                'updated_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
            ],$tableOptions
        );
        $this->createIndex('fk_answers_answer_fields1_idx','{{%answers}}',['answer_field_id'],false);
        $this->createIndex('fk_answers_users1_idx','{{%answers}}',['user_id'],false);

    }

    public function safeDown()
    {
        $this->dropIndex('fk_answers_answer_fields1_idx', '{{%answers}}');
        $this->dropIndex('fk_answers_users1_idx', '{{%answers}}');
        $this->dropTable('{{%answers}}');
    }
}
