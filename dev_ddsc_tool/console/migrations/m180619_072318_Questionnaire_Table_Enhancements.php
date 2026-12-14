<?php

use yii\db\Migration;

/**
 * Class m180619_072318_Questionnaire_Table_Enhancements
 */
class m180619_072318_Questionnaire_Table_Enhancements extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn(
            'questionnaires',
            'introduction',
            $this->text()->null()->after('title')
        );

        $this->alterColumn(
            'questionnaires',
            'status',
            $this->tinyInteger()->notNull()->defaultValue(1)->after('introduction')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180619_072318_Questionnaire_Table_Enhancements cannot be reverted.\n";

        return true;
    }
}
