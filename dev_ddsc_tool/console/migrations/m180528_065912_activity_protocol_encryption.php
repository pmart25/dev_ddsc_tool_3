<?php

use yii\db\Migration;

/**
 * Class m180528_065912_activity_protocol_encryption
 */
class m180528_065912_activity_protocol_encryption extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->renameColumn('activity_protocol_fields', 'field_value_new', 'field_value');
        $this->alterColumn('activity_protocol_fields', 'field_value', $this->binary());
        $this->addColumn('activity_protocol_fields', 'cryptographic_key', $this->binary()->after('field_value'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('activity_protocol_fields', 'field_value', $this->string(255));
        $this->renameColumn('activity_protocol_fields', 'field_value', 'field_value_new');
        $this->dropColumn('activity_protocol_fields', 'cryptographic_key');
    }
}
