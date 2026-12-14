<?php

use yii\db\Migration;

/**
 * Class m180522_151145_questionnaire_assignment_due_date
 */
class m180522_151145_questionnaire_assignment_due_date extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            'questionnaires_has_users',
            'due_date',
            $this->dateTime()->after('relation_type')->null()
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('questionnaires_has_users', 'due_date');

        return true;
    }
}
