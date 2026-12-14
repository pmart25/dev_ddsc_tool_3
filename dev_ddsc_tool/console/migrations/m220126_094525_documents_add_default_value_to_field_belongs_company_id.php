<?php

use yii\db\Migration;

/**
 * Class m220126_094525_documents_add_default_value_to_field_belongs_company_id
 */
class m220126_094525_documents_add_default_value_to_field_belongs_company_id extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
       
        echo "m220126_094525_documents_add_default_value_to_field_belongs_company_id defatult value to 0.\n";
        $this->alterColumn(
            'document',
            'belongs_company_id',
            $this->integer()->notNull()->defaultValue('0')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220126_094525_documents_add_default_value_to_field_belongs_company_id will  be reverted.\n";
        $this->alterColumn(
            'document',
            'belongs_company_id',
            $this->integer()->notNull()->dropDefault('0')
        );

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220126_094525_documents_add_default_value_to_field_belongs_company_id cannot be reverted.\n";

        return false;
    }
    */
}
