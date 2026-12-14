<?php

use yii\db\Migration;

/**
 * Class m230512_070611_mindmap_short_text_tables
 */
class m230512_070611_create_mindmap_shorttext_tables extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

 
        $this->createTable(
            'mindmap_question_short_text',
            [
                'id' => $this->primaryKey(11),
                'question_id' => $this->integer(11)->notNull(),
                'short_text' => $this->string(), 
                'info_text' => $this->string(),             
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
                'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            ],
            $tableOptions
        ); 

        $this->createTable(
            'mindmap_answer_short_text',
            [
                'id' => $this->primaryKey(11),
                'question_id' => $this->integer(11)->notNull(),
                'answer_field_id' => $this->integer(11)->notNull(),
                'short_text' => $this->string(),      
                'icon' => $this->string(),        
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
                'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            ],
            $tableOptions
        ); 
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230512_070611_create_question_has_mindmap_short_text cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    */

    public function down()
    {

        echo "m230512_070611_create_mindmap_short_text_tables will be deleted.\n";
        $this->dropTable('mindmap_short_text');
        $this->dropTable('question_has_mindmap_short_text');
        return false;
    }
    
}
