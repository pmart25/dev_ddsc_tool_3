<?php

use yii\db\Migration;

/**
 * Class m180523_075616_fix_questionnaire_user_relation_type_field
 */
class m180523_075616_fix_questionnaire_user_relation_type_field extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('questionnaires_has_users', 'relation_type', $this->smallInteger());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return true;
    }
}
