<?php

use yii\db\Migration;

/**
 * Class m180629_120133_Update_Questionnaire_Categories
 */
class m180629_120133_Update_Questionnaire_Categories extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->delete(
            'questionnaire_categories',
            [ 'id' => [4,13] ]
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180629_120133_Update_Questionnaire_Categories cannot be reverted.\n";

        return false;
    }
}
