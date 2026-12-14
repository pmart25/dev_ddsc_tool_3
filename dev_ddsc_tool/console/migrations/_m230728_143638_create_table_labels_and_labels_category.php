<?php

use yii\db\Migration;

/**
 * Class m230728_143638_create_table_labels_and_labels_category
 */
class m230728_143638_create_table_labels_and_labels_category extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

 
        $this->createTable(
            'labels',
            [
                'id' => $this->primaryKey(11),
                'title' => $this->string(), 
                'category' => $this->integer(11),
                'belongs_company' => $this->integer(11),             
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
                'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            ],
            $tableOptions
        ); 

        $this->createTable(
            'labels_categories',
            [
                'id' => $this->primaryKey(11),
                'title' => $this->string(), 
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
                'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            ],
            $tableOptions
        ); 

        return true;

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230728_143638_create_table_labels_and_labels_category cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230728_143638_create_table_labels_and_labels_category cannot be reverted.\n";

        return false;
    }
    */
}
