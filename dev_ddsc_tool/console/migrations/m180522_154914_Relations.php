<?php

use yii\db\Schema;
use yii\db\Migration;

class m180522_154914_Relations extends Migration
{

    public function init()
    {
       parent::init();
    }

    public function safeUp()
    {
        $this->addForeignKey('fk_activity_protocols_user_id',
            '{{%activity_protocols}}','user_id',
            '{{%users}}','id',
            'CASCADE','CASCADE'
         );
        $this->addForeignKey('fk_activity_protocols_template_id',
            '{{%activity_protocols}}','template_id',
            '{{%activity_templates}}','id',
            'CASCADE','CASCADE'
         );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_activity_protocols_user_id', '{{%activity_protocols}}');
        $this->dropForeignKey('fk_activity_protocols_template_id', '{{%activity_protocols}}');
    }
}
