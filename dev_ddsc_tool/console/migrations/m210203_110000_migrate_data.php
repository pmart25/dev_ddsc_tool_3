<?php

use yii\db\Expression;
use yii\db\Migration;

class m210203_110000_migrate_data extends Migration
{
    private const ANSWER_FIELDS_TABLE = '{{%answer_fields}}';
    private const FK_QUESTIONNAIRES_HAS_QUESTIONS_QUESTIONNAIRE_ID = 'fk_questionnaires_has_questions_questionnaire_id';
    private const FK_QUESTIONNAIRES_HAS_QUESTIONS_QUESTION_ID = 'fk_questionnaires_has_questions_question_id';
    private const FK_QUESTIONS_QUESTIONNAIRE_ID = 'fk_questions_questionnaire_id';
    private const INDEX_ANSWER_FIELDS_ARCHIVED = 'idx_answer_fields_archived_index';
    private const INDEX_QUESTIONNAIRES_IS_TEMPLATE_TITLE = 'idx_questionnaires_is_template_title_index';
    private const INDEX_QUESTIONNAIRES_STATUS = 'idx_questionnaires_status_index';
    private const QUESTIONNAIRES_HAS_QUESTIONS_TABLE = '{{%questionnaires_has_questions}}';
    private const QUESTIONNAIRES_TABLE = '{{%questionnaires}}';
    private const QUESTIONS_CATEGORIES_TABLE = '{{%questions_categories}}';
    private const QUESTIONS_TABLE = '{{%questions}}';

    public function safeUp(): bool
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            self::QUESTIONNAIRES_HAS_QUESTIONS_TABLE,
            [
                'id' => $this->primaryKey(11),
                'questionnaire_id' => $this->integer(11)->notNull(),
                'question_id' => $this->integer(11)->notNull(),
                'sort' => $this->integer(11)->notNull(),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
                'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            ],
            $tableOptions
        );

        $this->execute('
            INSERT INTO questionnaires_has_questions (questionnaire_id, question_id, sort, created_at, updated_at) 
            SELECT questionnaire_id, id, sort, created_at, updated_at 
            FROM questions
        ');

        $this->createTable(
            self::QUESTIONS_CATEGORIES_TABLE,
            [
                'id' => $this->primaryKey(11),
                'name' => $this->string(255)->notNull(),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
                'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            ],
            $tableOptions
        );

        $this->execute('
            INSERT INTO questions_categories (name, created_at, updated_at) 
            SELECT title, created_at, updated_at 
            FROM questionnaire_categories
        ');

        $this->addColumn(self::QUESTIONS_TABLE, 'category_id', $this->integer(11)->notNull());

        $this->execute('
            UPDATE questions
                INNER JOIN questionnaires ON questions.questionnaire_id = questionnaires.id
                INNER JOIN questionnaire_categories ON questionnaire_categories.id = questionnaires.questionnaire_category_id
                INNER JOIN questions_categories ON questionnaire_categories.title = questions_categories.name
            SET questions.category_id = questions_categories.id
        ');

        $this->dropForeignKey(self::FK_QUESTIONS_QUESTIONNAIRE_ID, self::QUESTIONS_TABLE);

        $this->dropColumn(self::QUESTIONS_TABLE, 'questionnaire_id');

        $this->execute('drop view view_questions_by_companies;');

        $this->execute('
            create or replace view view_answers_by_companies as
            select `cu`.`company_id`       AS `company_id`,
                   `a`.`id`                AS `id`,
                   `a`.`questionnaire_id`  AS `questionnaire_id`,
                   `a`.`answer_field_id`   AS `answer_field_id`,
                   `a`.`user_id`           AS `user_id`,
                   `a`.`is_default`        AS `is_default`,
                   `a`.`is_answered`       AS `is_answered`,
                   `a`.`value`             AS `value`,
                   `a`.`cryptographic_key` AS `cryptographic_key`,
                   `a`.`source_id`         AS `source_id`,
                   `a`.`created_at`        AS `created_at`,
                   `a`.`updated_at`        AS `updated_at`,
                   `af`.`answer_group_id`  AS `answer_group_id`,
                   (
                       select (count(0) > 0)
                       from (`ddsctool`.`answers` `i_a`
                       join `ddsctool`.`answer_fields` `i_af` on ((`i_af`.`id` = `i_a`.`answer_field_id`)))
                       where ((`i_af`.`answer_group_id` = `af`.`answer_group_id`) and (`i_a`.`is_answered` = 1) and (`i_af`.`archived` = 0))
                   )                       AS `answer_group_has_answers`
            from ((`ddsctool`.`answers` `a` join `ddsctool`.`answer_fields` `af` on ((`af`.`id` = `a`.`answer_field_id`)))
            left join `ddsctool`.`companies_has_users` `cu` on ((`cu`.`user_id` = `a`.`user_id`)))
            where (`af`.`archived` = 0)
            group by `cu`.`company_id`, `a`.`id`;
        ');

        $this->createIndex(self::INDEX_ANSWER_FIELDS_ARCHIVED, self::ANSWER_FIELDS_TABLE, 'archived');

        $this->createIndex(self::INDEX_QUESTIONNAIRES_STATUS, self::QUESTIONNAIRES_TABLE, 'status');

        $this->createIndex(self::INDEX_QUESTIONNAIRES_IS_TEMPLATE_TITLE, self::QUESTIONNAIRES_TABLE, [new Expression('is_template'), new Expression('title(255)')]);

        $this->addForeignKey(self::FK_QUESTIONNAIRES_HAS_QUESTIONS_QUESTIONNAIRE_ID, self::QUESTIONNAIRES_HAS_QUESTIONS_TABLE, 'questionnaire_id', self::QUESTIONNAIRES_TABLE, 'id', 'CASCADE', 'CASCADE');

        $this->addForeignKey(self::FK_QUESTIONNAIRES_HAS_QUESTIONS_QUESTION_ID, self::QUESTIONNAIRES_HAS_QUESTIONS_TABLE, 'question_id', self::QUESTIONS_TABLE, 'id', 'CASCADE', 'CASCADE');

        return true;
    }

    public function safeDown(): bool
    {
        $this->dropIndex(self::INDEX_ANSWER_FIELDS_ARCHIVED, self::ANSWER_FIELDS_TABLE);

        $this->dropIndex(self::INDEX_QUESTIONNAIRES_STATUS, self::QUESTIONNAIRES_TABLE);

        $this->dropIndex(self::INDEX_QUESTIONNAIRES_IS_TEMPLATE_TITLE, self::QUESTIONNAIRES_TABLE);

        $this->dropForeignKey(self::FK_QUESTIONNAIRES_HAS_QUESTIONS_QUESTIONNAIRE_ID, self::QUESTIONNAIRES_HAS_QUESTIONS_TABLE);

        $this->dropForeignKey(self::FK_QUESTIONNAIRES_HAS_QUESTIONS_QUESTION_ID, self::QUESTIONNAIRES_HAS_QUESTIONS_TABLE);

        $this->execute('drop view view_answers_by_companies;');

        $this->execute('
            create or replace view view_answers_by_companies as
            select `cu`.`company_id`      AS `company_id`,
                   `q`.`id`               AS `question_id`,
                   `q`.`questionnaire_id` AS `questionnaire_id`,
                   `q`.`title`            AS `title`,
                   count(`a`.`id`)        AS `count_answers`,
                   count(`a_def`.`id`)    AS `count_default_answers`
            from (((((`questions` `q` left join `answer_groups` `ag` on (((`ag`.`question_id` = `q`.`id`) and (`ag`.`archived` = 0)))) left join `answer_fields` `af` on (((`af`.`answer_group_id` = `ag`.`id`) and (`af`.`archived` = 0)))) join `companies_has_users` `cu`) left join `answers` `a` on (((`a`.`answer_field_id` = `af`.`id`) and (`a`.`user_id` = `cu`.`user_id`) and (`a`.`is_answered` = 1))))
            left join `answers` `a_def` on (((`a_def`.`answer_field_id` = `af`.`id`) and ((`a_def`.`is_default` = 1) or (`a_def`.`is_answered` = 1)))))
            where (`q`.`archived` = 0)
            group by `cu`.`company_id`, `q`.`id`;
        ');

        $this->addColumn(self::QUESTIONS_TABLE, 'questionnaire_id', $this->integer(11)->notNull());

        $this->dropColumn(self::QUESTIONS_TABLE, 'category_id');

        $this->addForeignKey(
            self::FK_QUESTIONS_QUESTIONNAIRE_ID,
            self::QUESTIONS_TABLE,
            'questionnaire_id',
            self::QUESTIONNAIRES_TABLE,
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->dropTable(self::QUESTIONS_CATEGORIES_TABLE);

        $this->dropTable(self::QUESTIONNAIRES_HAS_QUESTIONS_TABLE);

        return true;
    }
}
