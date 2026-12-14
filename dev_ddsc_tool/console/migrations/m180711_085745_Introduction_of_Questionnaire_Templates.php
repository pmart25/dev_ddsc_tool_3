<?php

use yii\db\Migration;

/**
 * Class m180711_085745_Introduction_of_Questionnaire_Templates
 */
class m180711_085745_Introduction_of_Questionnaire_Templates extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        // Questionnaires table

        $this->addColumn(
            'questionnaires',
            'company_id',
            $this->integer()->null()->after('questionnaire_category_id')
        );

        $this->addColumn(
            'questionnaires',
            'is_template',
            $this->boolean()->notNull()->defaultValue(false)->after('status')
        );

        $this->addColumn(
            'questionnaires',
            'template_id',
            $this->integer()->null()->after('source_id')
        );

        // Answers table

        $this->addColumn(
            'answers',
            'questionnaire_id',
            $this->integer()->null()->after('id')
        );

        // Relations

        $this->createIndex(
            'fk_questionnaires_companies1_idx',
            'questionnaires',
            'company_id'
        );

        $this->addForeignKey(
            'fk_questionnaires_companies1',
            'questionnaires',
            'company_id',
            'companies',
            'id',
            'CASCADE',
            'CASCADE'
        );


        $this->createIndex(
            'fk_questionnaires_questionnaires1_idx',
            'questionnaires',
            'template_id'
        );

        $this->addForeignKey(
            'fk_questionnaires_questionnaires1',
            'questionnaires',
            'template_id',
            'questionnaires',
            'id',
            'CASCADE',
            'CASCADE'
        );

        // Update view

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
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Relations

        $this->dropForeignKey('fk_questionnaires_companies1', 'questionnaires');
        $this->dropIndex('fk_questionnaires_companies1_idx', 'questionnaires');

        $this->dropForeignKey('fk_questionnaires_questionnaires1', 'questionnaires');
        $this->dropIndex('fk_questionnaires_questionnaires1_idx', 'questionnaires');

        // Answers table

        $this->dropColumn('answers', 'questionnaire_id');

        // Questionnaires table

        $this->dropColumn('questionnaires', 'company_id');
        $this->dropColumn('questionnaires', 'is_template');
        $this->dropColumn('questionnaires', 'template_id');

        // Update view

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
