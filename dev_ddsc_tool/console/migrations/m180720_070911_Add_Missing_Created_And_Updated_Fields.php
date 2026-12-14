<?php

use yii\db\Migration;

/**
 * Class m180720_070911_Add_Missing_Created_And_Updated_Fields
 */
class m180720_070911_Add_Missing_Created_And_Updated_Fields extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            'question_visibility_rules',
            'created_at',
            $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP')
        );

        $this->addColumn(
            'question_visibility_rules',
            'updated_at',
            $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(
            'question_visibility_rules',
            'created_at'
        );

        $this->dropColumn(
            'question_visibility_rules',
            'updated_at'
        );

        return true;
    }
}
