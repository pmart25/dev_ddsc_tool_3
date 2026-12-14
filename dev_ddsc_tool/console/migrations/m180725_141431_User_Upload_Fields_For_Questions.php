<?php

use yii\db\Migration;

/**
 * Class m180725_141431_User_Upload_Fields_For_Questions
 */
class m180725_141431_User_Upload_Fields_For_Questions extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Additional settings for answer fields

        $this->addColumn(
            'answer_fields',
            'user_upload_enabled',
            $this->tinyInteger()->notNull()->defaultValue(0)
        );

        $this->addColumn(
            'answer_fields',
            'user_upload_info',
            $this->string(255)->null()
        );

        // User upload connection to questions

        $this->createTable(
            'questions_has_user_files',
            [
                'question_id' => $this->integer()->notNull(),
                'file_id' => $this->integer()->notNull(),
                'company_id' => $this->integer()->notNull(),
                'created_at'=> $this->dateTime()->notNull()->defaultExpression("CURRENT_TIMESTAMP"),
                'updated_at'=> $this->dateTime()
                    ->notNull()
                    ->defaultExpression("CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"),
            ]
        );

        $this->addPrimaryKey(
            'pk_on_questions_has_user_files',
            'questions_has_user_files',
            [ 'question_id', 'file_id', 'company_id' ]
        );

        $this->addForeignKey(
            'fk_questions_has_user_files_questions1',
            'questions_has_user_files',
            'question_id',
            'questions',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_questions_has_user_files_files1',
            'questions_has_user_files',
            'file_id',
            'files',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_questions_has_user_files_companies1',
            'questions_has_user_files',
            'company_id',
            'companies',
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
        $this->dropColumn('answer_fields', 'user_upload_enabled');
        $this->dropColumn('answer_fields', 'user_upload_info');

        // User upload connection to questions

        $this->dropForeignKey('fk_questions_has_user_files_questions1', 'questions_has_user_files');
        $this->dropForeignKey('fk_questions_has_user_files_files1', 'questions_has_user_files');
        $this->dropForeignKey('fk_questions_has_user_files_companies1', 'questions_has_user_files');

        $this->dropTable('questions_has_user_files');



        return true;
    }
}
