<?php

use yii\db\Schema;
use yii\db\Migration;

class m180425_063551_answer_groups extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%answer_groups}}',
            [
                'id'=> Schema::TYPE_PK,
                'question_id'=> Schema::TYPE_INTEGER."(11) NOT NULL",
                'answer_type'=> Schema::TYPE_INTEGER."(11) NOT NULL",
                'created_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP",
                'updated_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
            ],$tableOptions
        );
        $this->createIndex('fk_answers_questions1_idx','{{%answer_groups}}',['question_id'],false);

    }

    public function safeDown()
    {
        $this->dropIndex('fk_answers_questions1_idx', '{{%answer_groups}}');
        $this->dropTable('{{%answer_groups}}');
    }
}
