<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%source_message_and_message}}`.
 */
class m220126_081642_create_source_message_and_message_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%source_message}}', [
            'id' => $this->primaryKey(),
            'category' => $this->string(),
            'message' => $this->text(),
        ]);
        $this->createTable('{{%message}}', [
            'id' => $this->integer(),
            'language' => $this->string(),
            'translation' => $this->text(),
           
        ]);
        $this->addPrimaryKey('primary_key_id_language', '{{%message}}' , 'id','language');
        $this->addForeignKey('fk_message_source_message', '{{%message}}', 'id', '{{%source_message}}', 'id', 'CASCADE', 'RESTRICT');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%source_message}}');
        $this->dropTable('{{%message}}');
    }
}
