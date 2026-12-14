<?php

use yii\db\Migration;
use yii\db\Schema;

/**
 * Class m180504_072940_question_files
 */
class m180504_072940_question_files extends Migration
{
    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%question_files}}',
            [
                'id'=> Schema::TYPE_PK,
                'question_id'=> Schema::TYPE_INTEGER."(11) NOT NULL",
                'filename'=> Schema::TYPE_STRING."(255) NOT NULL",
                'filesize'=> Schema::TYPE_INTEGER."(9) NOT NULL",
                'path'=> Schema::TYPE_STRING."(255) NOT NULL",
                'created_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP",
                'updated_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
            ], $tableOptions
        );

        $this->createIndex('fk_question_files_questions1_idx','{{%question_files}}',['question_id'],false);

        $this->addForeignKey('fk_question_files_question_id',
            '{{%question_files}}','question_id',
            '{{%questions}}','id',
            'CASCADE','CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_question_files_question_id', '{{%question_files}}');

        $this->dropIndex('fk_question_files_questions1_idx', '{{%question_files}}');

        $this->dropTable('{{%question_files}}');
    }
}