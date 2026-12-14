<?php

use yii\db\Migration;
use yii\db\Schema;

/**
 * Class m180509_114642_industriesDataInsert
 */
class m180509_114642_industriesDataInsert extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->batchInsert('{{%industries}}',
            ["id", "name"],
            [
                [
                    'id' => '1',
                    'name' => 'Banken',
                ],
                [
                    'id' => '2',
                    'name' => 'Baugewerbe',
                ],
                [
                    'id' => '3',
                    'name' => 'Dienstleistung',
                ],
                [
                    'id' => '4',
                    'name' => 'Forschung',
                ],
                [
                    'id' => '5',
                    'name' => 'Elektronik',
                ],
                [
                    'id' => '6',
                    'name' => 'Handwerk',
                ],
                [
                    'id' => '7',
                    'name' => 'Immobilien',
                ],
                [
                    'id' => '8',
                    'name' => 'IT',
                ],
            ]
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
    }
}
