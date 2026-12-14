<?php

use yii\db\Migration;

/**
 * Class m230726_061550_delete_column_sort_in_table_questions
 */
class m230726_061550_delete_column_sort_in_table_questions extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        echo "m230726_061550_delete_column_sort_in_table_questions cannot be reverted.\n";
        $this->dropColumn('questions', 'sort'); 
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230726_061550_delete_column_sort_in_table_questions cannot be reverted.\n";
        $this->addColumn('question', 'sort', $this->integer()); 

        return false;
    }

  
    // Use up()/down() to run migration code without a transaction.
    /*
    public function up()
    {

    }

    public function down()
    {
        echo "m230726_061550_delete_column_sort_in_table_questions cannot be reverted.\n";
        $this->addColumn('question', 'sort', $this->integer()); 
        return false;
    }
    */
   
}
