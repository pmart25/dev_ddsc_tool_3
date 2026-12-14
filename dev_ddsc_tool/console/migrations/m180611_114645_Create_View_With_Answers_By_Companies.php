<?php

use yii\db\Migration;

/**
 * Class m180611_114645_Create_View_With_Answers_By_Companies
 */
class m180611_114645_Create_View_With_Answers_By_Companies extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->execute('
            CREATE OR REPLACE VIEW view_answers_by_companies AS
            
            SELECT `cu`.`company_id`,
                `a`.*
            
            FROM `answers` as `a`
            
            INNER JOIN `companies_has_users` as `cu`
                ON `cu`.`user_id` = `a`.`user_id` 
                
            GROUP BY `cu`.`company_id`,
                `a`.`id`;
        ');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->execute('DROP VIEW view_answers_by_companies');

        return true;
    }
}
