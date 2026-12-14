<?php

use yii\db\Migration;

/**
 * Class m220126_081518_user_add_field_language
 */
class m220126_081518_users_add_field_language extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $this->addColumn(
            'users',
            'language',
            $this->string()
        );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220126_081518_users_add_field_language cannot be reverted.\n";
        $this->dropColumn(
            'users',
            'language'
        );
        return true;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220126_081518_user_add_field_language cannot be reverted.\n";

        return false;
    }
    */
}
