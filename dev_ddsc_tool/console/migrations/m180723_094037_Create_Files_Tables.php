<?php

use yii\db\Migration;

/**
 * Class m180723_094037_Create_Files_Tables
 */
class m180723_094037_Create_Files_Tables extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // files

        $this->createTable(
            'files',
            [
                'id' => $this->primaryKey(),
                'user_id' => $this->integer()->null(),
                'file_name' => $this->string(64)->notNull(),
                'file_alias' => $this->text()->notNull(),
                'file_extension' => $this->string(10)->notNull(),
                'file_size' => $this->integer()->notNull(),
                'store_path' => $this->text()->notNull(),
                'created_at'=> $this->dateTime()->notNull()->defaultExpression("CURRENT_TIMESTAMP"),
                'updated_at'=> $this->dateTime()
                    ->notNull()
                    ->defaultExpression("CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"),
            ]
        );

        $this->addForeignKey(
            'fk_files_users1',
            'files',
            'user_id',
            'users',
            'id',
            'SET NULL',
            'CASCADE'
        );

        // questionnaires_has_files

        $this->createTable(
            'questionnaires_has_files',
            [
                'questionnaire_id' => $this->integer()->notNull(),
                'file_id' => $this->integer()->notNull(),
                'created_at'=> $this->dateTime()->notNull()->defaultExpression("CURRENT_TIMESTAMP"),
                'updated_at'=> $this->dateTime()
                    ->notNull()
                    ->defaultExpression("CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"),
            ]
        );

        $this->addPrimaryKey(
            'pk_on_questionnaires_has_files',
            'questionnaires_has_files',
            [ 'questionnaire_id', 'file_id' ]
        );

        $this->addForeignKey(
            'fk_questionnaires_has_files_questionnaires1',
            'questionnaires_has_files',
            'questionnaire_id',
            'questionnaires',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_questionnaires_has_files_files1',
            'questionnaires_has_files',
            'file_id',
            'files',
            'id',
            'CASCADE',
            'CASCADE'
        );

        // questions_has_files

        $this->createTable(
            'questions_has_files',
            [
                'question_id' => $this->integer()->notNull(),
                'file_id' => $this->integer()->notNull(),
                'created_at'=> $this->dateTime()->notNull()->defaultExpression("CURRENT_TIMESTAMP"),
                'updated_at'=> $this->dateTime()
                    ->notNull()
                    ->defaultExpression("CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"),
            ]
        );

        $this->addPrimaryKey(
            'pk_on_questions_has_files',
            'questions_has_files',
            [ 'question_id', 'file_id' ]
        );

        $this->addForeignKey(
            'fk_questions_has_files_questions1',
            'questions_has_files',
            'question_id',
            'questions',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_questions_has_files_files1',
            'questions_has_files',
            'file_id',
            'files',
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
        // questionnaires_has_files

        $this->dropForeignKey('fk_questionnaires_has_files_questionnaires1', 'questionnaires_has_files');
        $this->dropForeignKey('fk_questionnaires_has_files_files1', 'questionnaires_has_files');
        $this->dropTable('questionnaires_has_files');

        // questions_has_files

        $this->dropForeignKey('fk_questions_has_files_questions1', 'questions_has_files');
        $this->dropForeignKey('fk_questions_has_files_files1', 'questions_has_files');
        $this->dropTable('questions_has_files');

        // files

        $this->dropTable('files');

        return true;
    }
}
