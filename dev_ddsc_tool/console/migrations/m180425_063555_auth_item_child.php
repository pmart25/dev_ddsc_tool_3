<?php

use yii\db\Schema;
use yii\db\Migration;

class m180425_063555_auth_item_child extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%auth_item_child}}',
            [
                'parent'=> Schema::TYPE_STRING."(64) NOT NULL",
                'child'=> Schema::TYPE_STRING."(64) NOT NULL",
            ],$tableOptions
        );
        $this->createIndex('fk_auth_item_has_auth_item_auth_item2_idx','{{%auth_item_child}}',['child'],false);
        $this->createIndex('fk_auth_item_has_auth_item_auth_item1_idx','{{%auth_item_child}}',['parent'],false);
        $this->addPrimaryKey('pk_on_auth_item_child','{{%auth_item_child}}',['parent','child']);

    }

    public function safeDown()
    {
    $this->dropPrimaryKey('pk_on_auth_item_child','{{%auth_item_child}}');
        $this->dropIndex('fk_auth_item_has_auth_item_auth_item2_idx', '{{%auth_item_child}}');
        $this->dropIndex('fk_auth_item_has_auth_item_auth_item1_idx', '{{%auth_item_child}}');
        $this->dropTable('{{%auth_item_child}}');
    }
}
