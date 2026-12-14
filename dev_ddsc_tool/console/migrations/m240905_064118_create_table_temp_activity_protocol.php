<?php

use yii\db\Migration;

/**
 * Class m240905_064118_create_table_temp_activity_protocol
 */
class m240905_064118_create_table_temp_activity_protocol extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

 
        $this->createTable(
            'temp_activity_protocol',
            [
                'id' => $this->primaryKey(11),
                'questionnaire_id' => $this->string(), 
                'questionnaire_title' => $this->string(),
                'question_id' => $this->string(),
                'question_title' => $this->string(),
                'answer_id' => $this->string(),
                'answer_value' => 'LONGBLOB NOT NULL', 
                'user_first_name' => $this->string(),
                'user_last_name' => $this->string(),  
                'cryptographic_key_answer_value' => 'LONGBLOB NOT NULL',
                'cryptographic_key_user_first_name' => 'LONGBLOB NOT NULL',
                'cryptographic_key_user_last_name' => 'LONGBLOB NOT NULL',
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP')            

            ],
            $tableOptions
        ); 

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240905_064118_create_table_temp_activity_protocol cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240905_064118_create_table_temp_activity_protocol cannot be reverted.\n";

        return false;
    }
    */
}
