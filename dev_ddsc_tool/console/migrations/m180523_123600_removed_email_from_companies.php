<?php

use yii\db\Migration;

/**
 * Class m180523_123600_removed_email_from_companies
 */
class m180523_123600_removed_email_from_companies extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('companies', 'email');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->addColumn('companies', 'email', $this->string(255)->null());

        return true;
    }
}
