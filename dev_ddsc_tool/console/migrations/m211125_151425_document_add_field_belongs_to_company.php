<?php

use yii\db\Expression;
use yii\db\Migration;

/**
 * Class m211125_151425_document_add_field_belongs_to_company
 */
class m211125_151425_document_add_field_belongs_to_company extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
 
        $this->addColumn(
            'document',
            'belongs_company_id',
            $this->integer()->notNull()
        );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211125_151425_document_add_field_belongs_to_company will be reverted.\n";
        $this->dropColumn(
            'document',
            'belongs_company_id'
        );
        return false;
    }


    

}
