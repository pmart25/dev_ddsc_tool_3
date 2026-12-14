<?php

use yii\db\Schema;
use yii\db\Migration;

class m180425_063600_questionnaires_has_users extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%questionnaires_has_users}}',
            [
                'questionnaires_id'=> Schema::TYPE_INTEGER."(11) NOT NULL",
                'users_id'=> Schema::TYPE_INTEGER."(11) NOT NULL",
                'relation_type'=> Schema::TYPE_STRING."(20) NOT NULL COMMENT 'Define if user is creator or responder'",
                'created_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP",
                'updated_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
            ],$tableOptions
        );
        $this->createIndex('fk_questionnaires_has_users_users1_idx','{{%questionnaires_has_users}}',['users_id'],false);
        $this->createIndex('fk_questionnaires_has_users_questionnaires1_idx','{{%questionnaires_has_users}}',['questionnaires_id'],false);
        $this->addPrimaryKey('pk_on_questionnaires_has_users','{{%questionnaires_has_users}}',['questionnaires_id','users_id']);

    }

    public function safeDown()
    {
    $this->dropPrimaryKey('pk_on_questionnaires_has_users','{{%questionnaires_has_users}}');
        $this->dropIndex('fk_questionnaires_has_users_users1_idx', '{{%questionnaires_has_users}}');
        $this->dropIndex('fk_questionnaires_has_users_questionnaires1_idx', '{{%questionnaires_has_users}}');
        $this->dropTable('{{%questionnaires_has_users}}');
    }
}
