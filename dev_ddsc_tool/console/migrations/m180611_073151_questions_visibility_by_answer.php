<?php

use yii\db\Migration;

/**
 * Class m180611_073151_questions_visibility_by_answer
 */
class m180611_073151_questions_visibility_by_answer extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(
            'question_visibility_rules',
            [
                'id' => $this->primaryKey(),
                'question_id' => $this->integer()->notNull(),
                'answer_field_id' => $this->integer()->notNull(),
                'group' => $this->smallInteger()->notNull(),
                'value' => $this->binary()->notNull(),
                'connection_type' => $this->smallInteger()->notNull()
            ]
        );

        $this->createIndex(
            'fk_questions_idx',
            'question_visibility_rules',
            ['question_id'],
            false
        );

        $this->createIndex(
            'fk_answer_fields_idx',
            'question_visibility_rules',
            ['answer_field_id'],
            false
        );

        $this->addForeignKey(
            'fk_questions',
            'question_visibility_rules',
            'question_id',
            'questions',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_answer_fields',
            'question_visibility_rules',
            'answer_field_id',
            'answer_fields',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_answer_fields', 'question_visibility_rules');
        $this->dropForeignKey('fk_questions', 'question_visibility_rules');

        $this->dropTable('question_visibility_rules');

        return true;
    }
}
