<?php

use yii\db\Migration;

/**
 * Class m180823_112851_Add_Missing_Questionnaire_Field_To_Question_User_Files
 */
class m180823_112851_Add_Missing_Questionnaire_Field_To_Question_User_Files extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Remove foreign key

        $this->dropForeignKey('fk_questions_has_user_files_questions1', 'questions_has_user_files');
        $this->dropForeignKey('fk_questions_has_user_files_files1', 'questions_has_user_files');
        $this->dropForeignKey('fk_questions_has_user_files_companies1', 'questions_has_user_files');

        // Remove primary key

        $this->dropPrimaryKey('PRIMARY', 'questions_has_user_files');

        // Add questionnaires column

        $this->addColumn(
            'questions_has_user_files',
            'questionnaire_id',
            $this->integer()->notNull()->first()
        );

        // Re-add primary key

        $this->addPrimaryKey(
            'pk_on_questions_has_user_files',
            'questions_has_user_files',
            [ 'questionnaire_id', 'question_id', 'file_id', 'company_id' ]
        );

        // (Re-)add foreign keys

        $this->addForeignKey(
            'fk_questions_has_user_files_questionnaires1',
            'questions_has_user_files',
            'questionnaire_id',
            'questionnaires',
            'id',
            'CASCADE',
            'CASCADE'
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
        echo "m180823_112851_Add_Missing_Questionnaire_Field_To_Question_User_Files cannot be reverted.\n";

        return false;
    }
}
