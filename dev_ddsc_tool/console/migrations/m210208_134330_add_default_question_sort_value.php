<?php

use common\models\gii\QuestionnairesHasQuestions;
use yii\db\Migration;

/**
 * Class m210208_134330_add_default_question_sort_value
 */
class m210208_134330_add_default_question_sort_value extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp() : bool
    {
        $this->alterColumn(QuestionnairesHasQuestions::tableName(), 'sort', $this->integer(11)->notNull()->defaultValue(0));

        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): bool
    {
        $this->alterColumn(QuestionnairesHasQuestions::tableName(), 'sort', $this->integer(11)->notNull());

        return true;
    }
}
