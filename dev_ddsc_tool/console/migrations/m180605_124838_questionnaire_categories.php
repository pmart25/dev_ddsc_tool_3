<?php

use yii\db\Migration;

/**
 * Class m180605_124838_questionnaire_categories
 */
class m180605_124838_questionnaire_categories extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(
            'questionnaire_categories',
            [
                'id' => $this->primaryKey(),
                'title' => $this->string()->notNull(),
                'sort' => $this->smallInteger(),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
                'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')
            ]
        );

        $this->addColumn(
            'questionnaires',
            'questionnaire_category_id',
            $this->integer()->null()->after('id')
        );

        $this->createIndex(
            'fk_questionnaires_questionnaire_categories_idx',
            'questionnaires',
            ['questionnaire_category_id'],
            false
        );

        $this->addForeignKey(
            'fk_questionnaires_questionnaire_categories',
            'questionnaires',
            'questionnaire_category_id',
            'questionnaire_categories',
            'id',
            'SET NULL',
            'SET NULL'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_questionnaires_questionnaire_categories', 'questionnaires');
        $this->dropIndex('fk_questionnaires_questionnaire_categories_idx', 'questionnaires');
        $this->dropColumn('questionnaires', 'questionnaire_category_id');

        $this->dropTable('questionnaire_categories');

        return true;
    }
}
