<?php

use yii\db\Migration;

/**
 * Class m180618_143608_Added_Hide_Flag_To_Categories
 */
class m180618_143608_Added_Hide_Flag_To_Categories extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            'questionnaire_categories',
            'hide_in_menu',
            $this->boolean()->notNull()->defaultValue(false)
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('questionnaire_categories', 'hide_in_menu');

        return true;
    }
}
