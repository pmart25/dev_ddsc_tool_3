<?php

use yii\db\Migration;

/**
 * Class m180719_140000_Duplicate_Source_ID_For_Answers
 */
class m180719_140000_Duplicate_Source_ID_For_Answers extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            'answers',
            'source_id',
            $this->integer()->null()->after('cryptographic_key')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(
            'answers',
            'source_id'
        );

        return true;
    }
}
