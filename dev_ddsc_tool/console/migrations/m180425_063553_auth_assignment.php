<?php

use yii\db\Schema;
use yii\db\Migration;

class m180425_063553_auth_assignment extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%auth_assignment}}',
            [
                'item_name'=> Schema::TYPE_STRING."(64) NOT NULL",
                'user_id'=> Schema::TYPE_INTEGER."(11) NOT NULL",
                'created_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP",
            ],$tableOptions
        );
        $this->createIndex('fk_auth_item_has_users_users1_idx','{{%auth_assignment}}',['user_id'],false);
        $this->createIndex('fk_auth_item_has_users_auth_item1_idx','{{%auth_assignment}}',['item_name'],false);
        $this->addPrimaryKey('pk_on_auth_assignment','{{%auth_assignment}}',['item_name','user_id']);

    }

    public function safeDown()
    {
    $this->dropPrimaryKey('pk_on_auth_assignment','{{%auth_assignment}}');
        $this->dropIndex('fk_auth_item_has_users_users1_idx', '{{%auth_assignment}}');
        $this->dropIndex('fk_auth_item_has_users_auth_item1_idx', '{{%auth_assignment}}');
        $this->dropTable('{{%auth_assignment}}');
    }
}
