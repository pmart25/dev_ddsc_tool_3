<?php

use common\models\gii\Users;
use yii\db\Migration;

/**
 * Class m180509_131150_additional_user_fields
 */
class m180509_131150_additional_user_fields extends Migration
{

    /**
     * {@inheritdoc}
     * @throws \yii\db\Exception
     */
    public function safeUp()
    {
        $this->addColumn(Users::tableName(), 'department', $this->integer(11)->after('phone'));

        $this->addColumn(Users::tableName(), 'executive', $this->tinyInteger(1)->after('department'));

        $this->addColumn(Users::tableName(), 'position', $this->string(255)->after('executive'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180509_131150_additional_user_fields cannot be reverted.\n";

        $this->dropColumn(Users::tableName(), 'department');

        $this->dropColumn(Users::tableName(), 'executive');

        $this->dropColumn(Users::tableName(), 'position');

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180509_131150_additional_user_fields cannot be reverted.\n";

        return false;
    }
    */
}
