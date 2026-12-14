<?php

use yii\db\Migration;
use yii\helpers\ArrayHelper;

/**
 * Class m180605_133632_questionnaire_categories_insert
 */
class m180605_133632_questionnaire_categories_insert extends Migration
{
    private $categories = [
        [1, 10,  'Organisatorisches'],
        [2, 20, 'Datenschutzerklärung'],
        [3, 30, 'Verarbeitungsverzeichnis'],
        [4, 40, 'Interne Richtlinien'],
        [5, 50, 'IT Sicherheit'],
        [6, 60, 'Einbindung Dritter']
    ];

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->batchInsert(
            'questionnaire_categories',
            ['id', 'sort', 'title'],
            $this->categories
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('questionnaire_categories', [
            'id' => ArrayHelper::getColumn($this->categories, 0)
        ]);

        return true;
    }
}
