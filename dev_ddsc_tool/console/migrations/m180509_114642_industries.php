<?php

use yii\db\Migration;
use yii\db\Schema;

/**
 * Class m180509_114642_industries
 */
class m180509_114642_industries extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = 'ENGINE=InnoDB';

        $this->createTable(
            '{{%industries}}',
            [
                'id'=> Schema::TYPE_PK,
                'name'=> Schema::TYPE_STRING."(255) NOT NULL",
                'created_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP",
                'updated_at'=> Schema::TYPE_DATETIME." NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
            ],$tableOptions
        );

        $this->addColumn('{{%companies}}', 'industry_id', $this->integer()->notNull());

        $this->createIndex(
            'fk_companies_industries1_idx',
            '{{%companies}}',
            'industry_id'
        );

        $this->addForeignKey(
            'fk_companies_industry_id',
            '{{%companies}}',
            'industry_id',
            '{{%industries}}',
            'id'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_companies_industry_id', '{{%companies}}');
        $this->dropIndex('fk_companies_industries1_idx', '{{%companies}}');

        $this->dropColumn('{{%companies}}', 'industry_id');

        $this->dropTable('{{%industries}}');
    }
}
