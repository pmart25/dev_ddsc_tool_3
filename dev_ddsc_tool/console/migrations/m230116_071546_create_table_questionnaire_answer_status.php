<?php

use yii\db\Migration;

/**
 * Class m230116_071546_create_table_questionnaire_answer_status
 */
class m230116_071546_create_table_questionnaire_answer_status extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            'questionnaires_has_status',
            [
                'id' => $this->primaryKey(11),
                'questionnaire_id' => $this->integer(11)->notNull(),
                'company_id' => $this->integer(11)->notNull(),
                'status' => $this->integer(11)->notNull(),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
                'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            ],
            $tableOptions
        );

    }

  
    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230116_071546_create_table_questionnaire_answer_status will be reverted.\n";
        $this->dropTable('questionnaires_has_status');
        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230116_071546_create_table_questionnaire_answer_status cannot be reverted.\n";

        return false;
    }
    */
}
