<?php

use yii\db\Schema;
use yii\db\Migration;

class m180522_154859_activity_protocol_fields extends Migration
{

    public function init()
    {
        parent::init();
    }

    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%activity_protocol_fields}}',
            [
                'id'=> $this->primaryKey(11),
                'activity_protocol_id'=> $this->integer(11)->notNull(),
                'field_name'=> $this->string(255)->null()->defaultValue(null),
                'field_value_new'=> $this->string(255)->null()->defaultValue(null),
                'created_at'=> $this->datetime()->notNull()->defaultExpression("CURRENT_TIMESTAMP"),
            ],$tableOptions
        );
        $this->createIndex('fk_user_meta_users1_idx','{{%activity_protocol_fields}}',['activity_protocol_id'],false);

    }

    public function safeDown()
    {
        $this->dropIndex('fk_user_meta_users1_idx', '{{%activity_protocol_fields}}');
        $this->dropTable('{{%activity_protocol_fields}}');
    }
}
