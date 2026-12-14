<?php

use yii\db\Schema;
use yii\db\Migration;

class m180425_063557_companies extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%companies}}',
            [
                'id'=> Schema::TYPE_PK,
                'name'=> Schema::TYPE_STRING."(255) NOT NULL",
                'street'=> Schema::TYPE_STRING."(255)",
                'street_number'=> Schema::TYPE_STRING."(10)",
                'city'=> Schema::TYPE_STRING."(255)",
                'zip_code'=> Schema::TYPE_STRING."(10)",
                'country'=> Schema::TYPE_STRING."(5)",
                'phone'=> Schema::TYPE_STRING."(50)",
                'fax'=> Schema::TYPE_STRING."(50)",
                'email'=> Schema::TYPE_STRING."(255)",
                'url'=> Schema::TYPE_STRING."(255)",
                'created_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP",
                'updated_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
            ],$tableOptions
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%companies}}');
    }
}
