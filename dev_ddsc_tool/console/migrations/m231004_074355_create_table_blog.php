<?php

use yii\db\Migration;

/**
 * Class m231004_074355_create_table_blog
 */
class m231004_074355_create_table_blog extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

 
        $this->createTable(
            'blog',
            [
                'id' => $this->primaryKey(11),
                'title' => $this->string(), 
                'article' => $this->string(),
                'status' => $this->integer(11),             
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
        echo "m231004_074355_create_table_blog cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231004_074355_create_table_blog cannot be reverted.\n";

        return false;
    }
    */
}
