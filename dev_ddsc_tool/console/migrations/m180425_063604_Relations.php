<?php

use yii\db\Schema;
use yii\db\Migration;

class m180425_063604_Relations extends Migration
{

    public function init()
    {
       parent::init();
    }

    public function safeUp()
    {
        $this->addForeignKey('fk_answer_fields_answer_group_id',
            '{{%answer_fields}}','answer_group_id',
            '{{%answer_groups}}','id',
            'CASCADE','CASCADE'
         );
        $this->addForeignKey('fk_answer_groups_question_id',
            '{{%answer_groups}}','question_id',
            '{{%questions}}','id',
            'CASCADE','CASCADE'
         );
        $this->addForeignKey('fk_answers_answer_field_id',
            '{{%answers}}','answer_field_id',
            '{{%answer_fields}}','id',
            'CASCADE','CASCADE'
         );
        $this->addForeignKey('fk_answers_user_id',
            '{{%answers}}','user_id',
            '{{%users}}','id',
            'CASCADE','CASCADE'
         );
        $this->addForeignKey('fk_auth_assignment_item_name',
            '{{%auth_assignment}}','item_name',
            '{{%auth_item}}','name',
            'CASCADE','CASCADE'
         );
        $this->addForeignKey('fk_auth_assignment_user_id',
            '{{%auth_assignment}}','user_id',
            '{{%users}}','id',
            'CASCADE','CASCADE'
         );
        $this->addForeignKey('fk_auth_item_child_parent',
            '{{%auth_item_child}}','parent',
            '{{%auth_item}}','name',
            'CASCADE','CASCADE'
         );
        $this->addForeignKey('fk_auth_item_child_child',
            '{{%auth_item_child}}','child',
            '{{%auth_item}}','name',
            'CASCADE','CASCADE'
         );
        $this->addForeignKey('fk_companies_has_users_company_id',
            '{{%companies_has_users}}','company_id',
            '{{%companies}}','id',
            'CASCADE','CASCADE'
         );
        $this->addForeignKey('fk_companies_has_users_user_id',
            '{{%companies_has_users}}','user_id',
            '{{%users}}','id',
            'CASCADE','CASCADE'
         );
        $this->addForeignKey('fk_questionnaires_has_users_questionnaires_id',
            '{{%questionnaires_has_users}}','questionnaires_id',
            '{{%questionnaires}}','id',
            'CASCADE','CASCADE'
         );
        $this->addForeignKey('fk_questionnaires_has_users_users_id',
            '{{%questionnaires_has_users}}','users_id',
            '{{%users}}','id',
            'CASCADE','CASCADE'
         );
        $this->addForeignKey('fk_questions_questionnaire_id',
            '{{%questions}}','questionnaire_id',
            '{{%questionnaires}}','id',
            'CASCADE','CASCADE'
         );
        $this->addForeignKey('fk_user_meta_user_id',
            '{{%user_meta}}','user_id',
            '{{%users}}','id',
            'CASCADE','CASCADE'
         );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_answer_fields_answer_group_id', '{{%answer_fields}}');
        $this->dropForeignKey('fk_answer_groups_question_id', '{{%answer_groups}}');
        $this->dropForeignKey('fk_answers_answer_field_id', '{{%answers}}');
        $this->dropForeignKey('fk_answers_user_id', '{{%answers}}');
        $this->dropForeignKey('fk_auth_assignment_item_name', '{{%auth_assignment}}');
        $this->dropForeignKey('fk_auth_assignment_user_id', '{{%auth_assignment}}');
        $this->dropForeignKey('fk_auth_item_child_parent', '{{%auth_item_child}}');
        $this->dropForeignKey('fk_auth_item_child_child', '{{%auth_item_child}}');
        $this->dropForeignKey('fk_companies_has_users_company_id', '{{%companies_has_users}}');
        $this->dropForeignKey('fk_companies_has_users_user_id', '{{%companies_has_users}}');
        $this->dropForeignKey('fk_questionnaires_has_users_questionnaires_id', '{{%questionnaires_has_users}}');
        $this->dropForeignKey('fk_questionnaires_has_users_users_id', '{{%questionnaires_has_users}}');
        $this->dropForeignKey('fk_questions_questionnaire_id', '{{%questions}}');
        $this->dropForeignKey('fk_user_meta_user_id', '{{%user_meta}}');
    }
}
