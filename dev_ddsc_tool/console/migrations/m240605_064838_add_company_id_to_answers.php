<?php

use yii\db\Migration;

/**
 * Class m240605_064838_add_company_id_to_answers
 */
class m240605_064838_add_company_id_to_answers extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            'answers',
            'company_id',
            $this->integer()->defaultValue( null )->after('user_id')
        );
        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240605_064838_add_company_id_to_answers cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240605_064838_add_company_id_to_answers cannot be reverted.\n";

        return false;
    }
    */
}
