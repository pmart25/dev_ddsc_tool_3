<?php

use yii\db\Migration;
use common\models\Questionnaire;

/**
 * Class m230329_094344_questionnaires_table_add_new_colum_is_edited
 */
class m230329_094344_questionnaires_table_add_new_colum_is_edited extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        echo "m230329_094344_questionnaires_table_add_new_colum_is_edited defatult value to 0.\n";
        $this->addColumn(
            'questionnaires',
            'is_edited',
            $this->integer()->notNull()->defaultValue('0')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230329_094344_questionnaires_table_add_new_colum_is_edited will  be reverted.\n";
        $this->removeColumn(
            'questionnaire',
            'is_edited',
            $this->integer()->notNull()->dropDefault('0')
        );
        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230329_094344_questionnaires_table_add_new_colum_is_edited cannot be reverted.\n";

        return false;
    }
    */
}
