<?php

use yii\db\Schema;
use yii\db\Migration;

class m180425_063602_user_meta extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%user_meta}}',
            [
                'id'=> Schema::TYPE_PK,
                'user_id'=> Schema::TYPE_INTEGER."(11) NOT NULL",
                'meta_key'=> Schema::TYPE_STRING."(50) NOT NULL",
                'meta_value'=> Schema::TYPE_BINARY." NULL DEFAULT NULL",
                'created_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP",
                'updated_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
            ],$tableOptions
        );
        $this->createIndex('fk_user_meta_users1_idx','{{%user_meta}}',['user_id'],false);

    }

    public function safeDown()
    {
        $this->dropIndex('fk_user_meta_users1_idx', '{{%user_meta}}');
        $this->dropTable('{{%user_meta}}');
    }
}
