<?php

use yii\db\Migration;

/**
 * Class m180718_082620_System_Assigned_Flag_For_Questionnaire_Assignment
 */
class m180718_082620_System_Assigned_Flag_For_Questionnaire_Assignment extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            'questionnaires_has_users',
            'system_assigned',
            $this->boolean()->notNull()->defaultValue(false)->after('due_date')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('questionnaires_has_users', 'system_assigned');

        return true;
    }
}
