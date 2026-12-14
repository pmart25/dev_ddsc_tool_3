<?php

use yii\db\Migration;

/**
 * Class m220113_151241_folder_drop_constraint_parent_id_with_name
 */
class m220113_151241_folder_drop_constraint_parent_id_with_name extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
       $this->dropIndex( 'folder_name-parent_id_index', 'ddsctool.folder');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220113_151241_folder_drop_constraint_parent_id_with_name cannot be reverted.\n";
        $this->createIndex( 'folder_name-parent_id_index', 'ddsctool_live_test.folder', 'name','parent_id', $unique= true);
        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220113_151241_folder_drop_constraint_parent_id_with_name cannot be reverted.\n";

        return false;
    }
    */
}
