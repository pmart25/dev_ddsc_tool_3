<?php

use yii\db\Schema;
use yii\db\Migration;

class m180522_154915_Relations extends Migration
{

    public function init()
    {
       parent::init();
    }

    public function safeUp()
    {
        $this->addForeignKey('fk_activity_protocol_fields_activity_protocol_id',
            '{{%activity_protocol_fields}}','activity_protocol_id',
            '{{%activity_protocols}}','id',
            'CASCADE','CASCADE'
         );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_activity_protocol_fields_activity_protocol_id', '{{%activity_protocol_fields}}');
    }
}
