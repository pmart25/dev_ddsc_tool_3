<?php

use yii\db\Migration;
use yii\db\Schema;

/**
 * Class m180613_140810_departments
 */
class m180613_140810_departments extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%departments}}',
            [
                'id'=> Schema::TYPE_PK,
                'name'=> Schema::TYPE_STRING."(255) NOT NULL",
                'created_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP",
                'updated_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
            ], $tableOptions
        );

        $this->addColumn('{{%users}}', 'department_id', $this->integer()->null()->after('department'));

        $this->createIndex(
            'fk_users_departments1_idx',
            '{{%users}}',
            'department_id'
        );

        $this->addForeignKey(
            'fk_users_department_id',
            '{{%users}}',
            'department_id',
            '{{%departments}}',
            'id'
        );

        $this->dropColumn('{{%users}}', 'department');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->addColumn('{{%users}}', 'department', $this->integer(11)->after('department_id'));

        $this->dropForeignKey('fk_users_department_id', '{{%users}}');
        $this->dropIndex('fk_users_departments1_idx', '{{%users}}');

        $this->dropColumn('{{%users}}', 'department_id');

        $this->dropTable('{{%departments}}');
    }
}
