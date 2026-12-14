<?php

use yii\db\Migration;

/**
 * Class m180723_094112_Delete_old_Files_Tables
 */
class m180723_094112_Delete_old_Files_Tables extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropForeignKey('fk_questionnaire_files_questionnaires1', 'questionnaire_files');
        $this->dropTable('questionnaire_files');

        $this->dropForeignKey('fk_question_files_question_id', 'question_files');
        $this->dropTable('question_files');

        $this->execute('DROP VIEW view_files');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180723_094112_Delete_old_Files_Tables cannot be reverted.\n";

        return false;
    }
}
