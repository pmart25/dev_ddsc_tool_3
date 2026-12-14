<?php

use yii\db\Migration;

/**
 * Class m180607_064900_save_source_questionnaire_on_duplication
 */
class m180607_064900_save_source_questionnaire_on_duplication extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            'questionnaires',
            'duplication_source_questionnaire_id',
            $this->integer()->null()->after('title')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(
            'questionnaires',
            'duplication_source_questionnaire_id'
        );

        return true;
    }
}
