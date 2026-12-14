<?php

use yii\db\Migration;

/**
 * Class m180619_121751_View_All_Uploaded_Files
 */
class m180619_121751_View_All_Uploaded_Files extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->execute("
            CREATE OR REPLACE VIEW view_files AS
            
            SELECT 'question' as `linked_to`,
                CONCAT('question-', `question_files`.`id`) as `id`,
                `question_files`.`id` as `orig_id`,
                `question_files`.`question_id` as `ref_id`,
                `question_files`.`filename`,
                `question_files`.`filesize`,
                `question_files`.`path` 
            FROM `question_files`
            
            UNION
            
            SELECT 'questionnaire' as `linked_to`,
                CONCAT('questionnaire-', `questionnaire_files`.`id`) as `id`,
                `questionnaire_files`.`id` as `orig_id`,
                `questionnaire_files`.`questionnaire_id` as `ref_id`,
                `questionnaire_files`.`filename`,
                `questionnaire_files`.`filesize`,
                `questionnaire_files`.`path`
            FROM `questionnaire_files`
        ;");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->execute('DROP VIEW view_files');

        return true;
    }
}
