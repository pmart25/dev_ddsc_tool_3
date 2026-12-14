<?php

use yii\db\Schema;
use yii\db\Migration;

class m180425_063601_questions extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%questions}}',
            [
                'id'=> Schema::TYPE_PK,
                'questionnaire_id'=> Schema::TYPE_INTEGER."(11) NOT NULL",
                'title'=> Schema::TYPE_TEXT." NOT NULL",
                'created_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP",
                'updated_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
            ],$tableOptions
        );
        $this->createIndex('fk_questions_questionnaires1_idx','{{%questions}}',['questionnaire_id'],false);

    }

    public function safeDown()
    {
        $this->dropIndex('fk_questions_questionnaires1_idx', '{{%questions}}');
        $this->dropTable('{{%questions}}');
    }
}
