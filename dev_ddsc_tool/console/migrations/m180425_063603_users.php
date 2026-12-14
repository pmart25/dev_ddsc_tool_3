<?php

use yii\db\Schema;
use yii\db\Migration;

class m180425_063603_users extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%users}}',
            [
                'id'=> Schema::TYPE_PK,
                'username'=> Schema::TYPE_STRING."(255) NOT NULL",
                'auth_key'=> Schema::TYPE_STRING."(32) NULL DEFAULT NULL",
                'password_hash'=> Schema::TYPE_STRING."(255) NULL DEFAULT NULL",
                'password_reset_token'=> Schema::TYPE_STRING."(255) NULL DEFAULT NULL",
                'email'=> Schema::TYPE_BINARY." NOT NULL",
                'status'=> Schema::TYPE_INTEGER."(11) NOT NULL DEFAULT 10",
                'created_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP",
                'updated_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
                'cryptographic_key'=> Schema::TYPE_BINARY." NOT NULL",
            ],$tableOptions
        );
        $this->createIndex('username_UNIQUE','{{%users}}',['username'],true);
        $this->createIndex('password_reset_token_UNIQUE','{{%users}}',['password_reset_token'],true);

    }

    public function safeDown()
    {
        $this->dropIndex('username_UNIQUE', '{{%users}}');
        $this->dropIndex('password_reset_token_UNIQUE', '{{%users}}');
        $this->dropTable('{{%users}}');
    }
}
