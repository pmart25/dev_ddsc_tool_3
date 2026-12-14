<?php

use yii\db\Migration;

/**
 * Class m211014_141732_elearnig_users_statistics_add_columns_status
 */
class m211014_141732_elearnig_users_statistics_add_columns_status extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            'elearning_users_statistics',
            'status_elearning_units',
            $this->string()->notNull()
        );

        $this->addColumn(
            'elearning_users_statistics',
            'total_elearning_units',
            $this->string()->notNull()
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211014_141732_elearnig_users_statistics_add_columns_status cannot be reverted.\n";
        $this->dropColumn(
            'elearning_users_statistics',
            'status_elearning_units'
        );
        $this->dropColumn(
            'elearning_users_statistics',
            'total_elearning_units'
        );
      
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211014_141732_elearnig_users_statistics_add_columns_status cannot be reverted.\n";

        return false;
    }
    */
}
