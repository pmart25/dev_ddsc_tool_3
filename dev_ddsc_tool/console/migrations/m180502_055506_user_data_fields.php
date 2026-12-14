<?php

use common\models\gii\Users;
use yii\db\Migration;

/**
 * Class m180502_055506_user_data_fields
 */
class m180502_055506_user_data_fields extends Migration
{

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //user_meta table wont be used anymore so drop it

        $this->dropTable('user_meta');

        $this->addColumn(Users::tableName(), 'salutation', $this->tinyInteger(3));

        $this->addColumn(Users::tableName(), 'firstname', $this->string(100));

        $this->addColumn(Users::tableName(), 'lastname', $this->string(255));

        $this->addColumn(Users::tableName(), 'phone', $this->string(60));

        $this->addColumn(Users::tableName(), 'invitation_time', $this->dateTime());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180502_055506_user_data_fields cannot be reverted.\n";


        $this->dropColumn(Users::tableName(), 'salutation');

        $this->dropColumn(Users::tableName(), 'firstname');

        $this->dropColumn(Users::tableName(), 'lastname');

        $this->dropColumn(Users::tableName(), 'phone');

        $this->dropColumn(Users::tableName(), 'invitation_time');

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180502_055506_user_data_fields cannot be reverted.\n";

        return false;
    }
    */
}
