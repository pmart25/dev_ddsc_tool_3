<?php

use yii\db\Schema;
use yii\db\Migration;

class m180425_063554_auth_item extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%auth_item}}',
            [
                'name'=> Schema::TYPE_STRING."(64) NOT NULL",
                'type'=> Schema::TYPE_SMALLINT."(6) NOT NULL",
                'description'=> Schema::TYPE_TEXT." NULL DEFAULT NULL",
                'rule_name'=> Schema::TYPE_STRING."(255) NULL DEFAULT NULL",
                'data'=> Schema::TYPE_BINARY." NULL DEFAULT NULL",
                'created_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP",
                'updated_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
            ],$tableOptions
        );
        $this->addPrimaryKey('pk_on_auth_item','{{%auth_item}}',['name']);

    }

    public function safeDown()
    {
    $this->dropPrimaryKey('pk_on_auth_item','{{%auth_item}}');
        $this->dropTable('{{%auth_item}}');
    }
}
