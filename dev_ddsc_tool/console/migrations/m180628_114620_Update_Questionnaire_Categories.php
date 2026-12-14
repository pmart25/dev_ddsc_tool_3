<?php

use yii\db\Migration;

/**
 * Class m180628_114620_Update_Questionnaire_Categories
 */
class m180628_114620_Update_Questionnaire_Categories extends Migration
{
    private $categoriesUpdate = [
        [ 2, 'Datenschutzerklärungen' ]
    ];

    private $categoriesCreate = [
        [ 9, 15, 'Schulungen' ],
        [ 10, 25, 'Dateninventur' ],
        [ 11, 90, 'Betroffenenrechte' ],
        [ 12, 100, 'Datenschutzverletzungen' ],
        [ 13, 110, 'Selbst-Auditierung' ]
    ];

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        foreach ($this->categoriesUpdate as $category) {
            $this->update(
                'questionnaire_categories',
                [ 'title' => $category[1] ],
                [ 'id' => $category[0] ]
            );
        }

        $this->batchInsert(
            'questionnaire_categories',
            ['id', 'sort', 'title'],
            $this->categoriesCreate
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180628_114620_Update_Questionnaire_Categories cannot be reverted.\n";

        return false;
    }
}
