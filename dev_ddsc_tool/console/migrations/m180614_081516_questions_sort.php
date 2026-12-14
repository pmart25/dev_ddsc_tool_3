<?php

use yii\db\Migration;

/**
 * Class m180614_081516_questions_sort
 */
class m180614_081516_questions_sort extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%questions}}', 'sort', $this->integer()->notNull()->defaultValue(0)->after('archived'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%questions}}', 'sort');

        return true;
    }
}
