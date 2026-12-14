<?php

use yii\db\Schema;
use yii\db\Migration;

class m180524_135233_answer_field_has_questionnaires extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%answer_field_has_questionnaires}}',
            [
                'id'=> $this->primaryKey(11)->unsigned(),
                'answer_field_id'=> $this->integer(11)->null()->defaultValue(null),
                'questionnaire_id'=> $this->integer(11)->null()->defaultValue(null),
                'created_at'=> $this->datetime()->null()->defaultExpression("CURRENT_TIMESTAMP"),
            ],
            $tableOptions
        );

        $this->createIndex(
            'fk_answer_fields_idx',
            '{{%answer_field_has_questionnaires}}',
            ['answer_field_id'],
            false
        );

        $this->addForeignKey(
            'fk_answer_fields_id',
            '{{%answer_field_has_questionnaires}}',
            'answer_field_id',
            '{{%answer_fields}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_questionnaires_id',
            '{{%answer_field_has_questionnaires}}',
            'questionnaire_id',
            '{{%questionnaires}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%answer_field_has_questionnaires}}');
    }
}
