<?php

use yii\db\Expression;
use yii\db\Migration;

/**
 * Class m211111_215755_folder_add_field_belongs_company
 */
class m211111_215755_folder_add_field_belongs_company extends Migration
{
   
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {


 
        $this->addColumn(
            'folder',
            'belongs_company_id',
            $this->integer()->notNull()
        );


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211111_215755_folder_add_field_belongs_company will be reverted.\n";
       
        $this->dropColumn(
            'folder',
            'belongs_company_id',
        );
        return false;
    }

    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211111_215755_folder_add_field_belongs_company cannot be reverted.\n";

        return false;
    }
    
}