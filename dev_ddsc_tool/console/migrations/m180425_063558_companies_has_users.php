<?php

use yii\db\Schema;
use yii\db\Migration;

class m180425_063558_companies_has_users extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%companies_has_users}}',
            [
                'company_id'=> Schema::TYPE_INTEGER."(11) NOT NULL",
                'user_id'=> Schema::TYPE_INTEGER."(11) NOT NULL",
                'created_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP",
                'updated_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
            ],$tableOptions
        );
        $this->createIndex('fk_companies_has_users_users1_idx','{{%companies_has_users}}',['user_id'],false);
        $this->createIndex('fk_companies_has_users_companies1_idx','{{%companies_has_users}}',['company_id'],false);
        $this->addPrimaryKey('pk_on_companies_has_users','{{%companies_has_users}}',['company_id','user_id']);

    }

    public function safeDown()
    {
    $this->dropPrimaryKey('pk_on_companies_has_users','{{%companies_has_users}}');
        $this->dropIndex('fk_companies_has_users_users1_idx', '{{%companies_has_users}}');
        $this->dropIndex('fk_companies_has_users_companies1_idx', '{{%companies_has_users}}');
        $this->dropTable('{{%companies_has_users}}');
    }
}
