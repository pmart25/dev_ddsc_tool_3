<?php

use yii\db\Migration;
use yii\helpers\ArrayHelper;

/**
 * Class m180613_122855_New_Questionnaire_Categories_Tasks_Knowledge_Base
 */
class m180613_122855_New_Questionnaire_Categories_Tasks_Knowledge_Base extends Migration
{
    private $categories = [
        [7, 70, 'Aufgaben'],
        [8, 80, 'Wissensdatenbank']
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
