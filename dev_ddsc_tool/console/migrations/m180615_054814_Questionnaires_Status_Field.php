<?php

use yii\db\Migration;

/**
 * Class m180615_054814_Questionnaires_Status_Field
 */
class m180615_054814_Questionnaires_Status_Field extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('questionnaires', 'archived');
        $this->addColumn('questionnaires', 'status', $this->integer()->notNull()->defaultValue(1));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('questionnaires', 'status');
        $this->addColumn('questionnaires', 'archived', $this->boolean()->notNull()->defaultValue(false));

        return true;
    }
}
