<?php

use yii\db\Migration;

/**
 * Class m180425_132531_AdditionalQuestionnaireFields
 */
class m180425_132531_AdditionalQuestionnaireFields extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Add introducton and archived columns to questionnaires
        $this->addColumn('questionnaires', 'introduction', $this->text()->defaultValue(null));
        $this->addColumn('questionnaires', 'archived', $this->boolean()->notNull()->defaultValue(false));

        // Add video url and archived columns to questions
        $this->addColumn('questions', 'archived', $this->boolean()->notNull()->defaultValue(false));

        // Add archived column to answer groups
        $this->addColumn('answer_groups', 'archived', $this->boolean()->notNull()->defaultValue(false));

        // Make title in answer fields nullable and add archived column
        $this->alterColumn('answer_fields', 'title', $this->text()->null());
        $this->addColumn('answer_fields', 'archived', $this->boolean()->notNull()->defaultValue(false));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('questionnaires', 'introduction');
        $this->dropColumn('questionnaires', 'archived');

        $this->dropColumn('questions', 'archived');

        $this->dropColumn('answer_groups', 'archived');

        $this->dropColumn('answer_fields', 'archived');

        return true;
    }
}
