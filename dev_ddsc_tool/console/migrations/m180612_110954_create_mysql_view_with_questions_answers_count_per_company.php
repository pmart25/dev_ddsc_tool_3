<?php

use yii\db\Migration;

/**
 * Class m180529_064854_create_mysql_view_with_questions_answers_count_per_company
 */
class m180612_110954_create_mysql_view_with_questions_answers_count_per_company extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->execute('
            CREATE OR REPLACE VIEW view_questions_by_companies AS
            
            SELECT `cu`.`company_id`,
                `q`.`id` as `question_id`,
                `q`.`questionnaire_id`,
                `q`.`title`,
                COUNT(`a`.`id`) as `count_answers`
            
            FROM `questions` as `q`
            
            LEFT JOIN `answer_groups` as `ag`
                ON `ag`.`question_id` = `q`.`id`
                AND `ag`.`archived` = 0 
            
            LEFT JOIN `answer_fields` as `af`
                ON `af`.`answer_group_id` = `ag`.`id`
                AND `af`.`archived` = 0 
            
            CROSS JOIN `companies_has_users` as `cu`
            
            LEFT JOIN `answers` as `a`
                ON `a`.`answer_field_id` = `af`.`id`
                AND `a`.`user_id` = `cu`.`user_id`
                AND `a`.`is_answered` = 1 
            
            WHERE `q`.`archived` = 0
            
            GROUP BY `cu`.`company_id`,
                `q`.`id`;
        ');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->execute('DROP VIEW view_questions_by_companies');

        return true;
    }
}
