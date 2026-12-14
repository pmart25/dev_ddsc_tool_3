<?php

use yii\db\Migration;

/**
 * Class m180711_085745_Introduction_of_Questionnaire_Templates
 */
class m180719_160120_Refresh_view_answers_by_companies extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->execute('
            CREATE OR REPLACE VIEW view_answers_by_companies AS
            
            SELECT `cu`.`company_id`,
                `a`.*,
                `af`.`answer_group_id` AS `answer_group_id`,
                (
                    SELECT count(*) > 0
                    
                    FROM `answers` AS `i_a`
                    
                    INNER JOIN `answer_fields` AS `i_af`
                        ON `i_af`.`id` = `i_a`.`answer_field_id`
                        
                    WHERE `i_af`.`answer_group_id` = `af`.`answer_group_id`
                        AND `i_a`.`is_answered` = 1
                        AND `i_af`.`archived` = 0
                ) AS `answer_group_has_answers`
            
            FROM `answers` AS `a`
            
            INNER JOIN `answer_fields` AS `af`
                ON `af`.`id` = `a`.`answer_field_id`
            
            LEFT JOIN `companies_has_users` AS `cu`
                ON `cu`.`user_id` = `a`.`user_id` 
                
            WHERE `af`.`archived` = 0
            
            GROUP BY `cu`.`company_id`,
                `a`.`id`;
        ');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->execute('
            CREATE OR REPLACE VIEW view_answers_by_companies AS
            
            SELECT `cu`.`company_id`,
                `a`.*,
                `af`.`answer_group_id` AS `answer_group_id`,
                (
                    SELECT count(*) > 0
                    
                    FROM `answers` AS `i_a`
                    
                    INNER JOIN `answer_fields` AS `i_af`
                        ON `i_af`.`id` = `i_a`.`answer_field_id`
                        
                    WHERE `i_af`.`answer_group_id` = `af`.`answer_group_id`
                        AND `i_a`.`is_answered` = 1
                ) AS `answer_group_has_answers`
            
            FROM `answers` AS `a`
            
            INNER JOIN `answer_fields` AS `af`
                ON `af`.`id` = `a`.`answer_field_id`
            
            LEFT JOIN `companies_has_users` AS `cu`
                ON `cu`.`user_id` = `a`.`user_id` 
                
            GROUP BY `cu`.`company_id`,
                `a`.`id`;
        ');

        return true;
    }
}
