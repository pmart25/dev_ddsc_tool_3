<?php

use yii\db\Migration;

/**
 * Class m180619_070444_Questionnaire_Files
 */
class m180619_070444_Questionnaire_Files extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(
            'questionnaire_files',
            [
                'id' => $this->primaryKey(),
                'questionnaire_id' => $this->integer()->notNull(),
                'filename' => $this->text()->notNull(),
                'filesize' => $this->integer(9)->notNull(),
                'path' => $this->text()->notNull(),
                'created_at'=> $this->dateTime()->notNull()->defaultExpression("CURRENT_TIMESTAMP"),
                'updated_at'=> $this->dateTime()->notNull()
                    ->defaultExpression("CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"),
            ]
        );

        $this->createIndex(
            'fk_questionnaire_files_questionnaires1_idx',
            'questionnaire_files',
            ['questionnaire_id'],
            false
        );

        $this->addForeignKey(
            'fk_questionnaire_files_questionnaires1',
            'questionnaire_files',
            'questionnaire_id',
            'questionnaires',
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
        $this->dropForeignKey('fk_questionnaire_files_questionnaires1', 'questionnaire_files');
        $this->dropIndex('fk_questionnaire_files_questionnaires1_idx', 'questionnaire_files');
        $this->dropTable('questionnaire_files');

        return true;
    }
}
