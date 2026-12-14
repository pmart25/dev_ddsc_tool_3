<?php

use yii\db\Migration;

/**
 * Class m180517_113006_user_data_encryption
 */
class m180517_113006_user_data_encryption extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('users', 'firstname', $this->binary()->after('email'));
        $this->alterColumn('users', 'lastname', $this->binary()->after('firstname'));
        $this->alterColumn('users', 'phone', $this->binary()->after('lastname'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('users', 'firstname', $this->string(100));
        $this->alterColumn('users', 'lastname', $this->string(255));
        $this->alterColumn('users', 'phone', $this->string(60));

        return true;
    }
}
