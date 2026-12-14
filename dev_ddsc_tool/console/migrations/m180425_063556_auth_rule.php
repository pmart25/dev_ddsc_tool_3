<?php

use yii\db\Schema;
use yii\db\Migration;

class m180425_063556_auth_rule extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%auth_rule}}',
            [
                'name'=> Schema::TYPE_STRING."(64) NOT NULL",
                'data'=> Schema::TYPE_BINARY." NULL DEFAULT NULL",
                'created_at'=> Schema::TYPE_DATETIME." NULL DEFAULT CURRENT_TIMESTAMP",
                'updated_at'=> Schema::TYPE_DATETIME." NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
            ],$tableOptions
        );
        $this->addPrimaryKey('pk_on_auth_rule','{{%auth_rule}}',['name']);

    }

    public function safeDown()
    {
    $this->dropPrimaryKey('pk_on_auth_rule','{{%auth_rule}}');
        $this->dropTable('{{%auth_rule}}');
    }
}
