<?php

use yii\db\Schema;
use yii\db\Migration;

class m180522_154744_activity_protocols extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%activity_protocols}}',
            [
                'id'=> $this->primaryKey(11),
                'user_id'=> $this->integer(11)->notNull(),
                'activity_type'=> $this->integer(11)->notNull(),
                'template_id'=> $this->integer(11)->notNull(),
                'created_at'=> $this->datetime()->notNull()->defaultExpression("CURRENT_TIMESTAMP"),
            ],$tableOptions
        );
        $this->createIndex('fk_user_activity_protocols1_idx','{{%activity_protocols}}',['user_id'],false);
        $this->createIndex('template_id','{{%activity_protocols}}',['template_id'],false);

    }

    public function safeDown()
    {
        $this->dropIndex('fk_user_activity_protocols1_idx', '{{%activity_protocols}}');
        $this->dropIndex('template_id', '{{%activity_protocols}}');
        $this->dropTable('{{%activity_protocols}}');
    }
}
