<?php

use yii\db\Migration;

/**
 * Class m230705_074920_create_new_sort_field_table_questionnaires
 */
class m230705_074920_create_new_sort_field_table_questionnaires extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            'questionnaires',
            'sort',
            $this->integer()->defaultValue('0')
        );
        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230705_074920_create_new_sort_field_table_questionnaires cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230705_074920_create_new_sort_field_table_questionnaires cannot be reverted.\n";

        return false;
    }
    */
}
