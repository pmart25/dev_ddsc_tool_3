<?php

use yii\db\Migration;

class m210422_101101_elearning_per_company extends Migration
{
    private const TABLE_OPTIONS = 'ENGINE=InnoDB';
    private const ELEARNING_COMPANY_TABLE = '{{%elearning_company}}';
    private const ELEARNING_TABLE = '{{%elearnings}}';
    private const COMPANY_TABLE = '{{%companies}}';
    private const COMPANY_ID_COLUMN = 'company_id';
    private const CREATED_AT_COLUMN = 'created_at';
    private const ELEARNING_ID_COLUMN = 'elearning_id';
    private const ID_COLUMN = 'id';
    private const UPDATED_AT_COLUMN = 'updated_at';
    private const FK_ELEARNING = 'fk_elearning';
    private const FK_COMPANY = 'fk_company';
    private const CASCADE_OPTION = 'CASCADE';

    public function safeUp()
    {
        $this->createTable(
            self::ELEARNING_COMPANY_TABLE,
            [
                self::ID_COLUMN => $this->primaryKey(11),
                self::ELEARNING_ID_COLUMN => $this->integer(11)->notNull(),
                self::COMPANY_ID_COLUMN => $this->integer(11)->notNull(),
                self::CREATED_AT_COLUMN => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
                self::UPDATED_AT_COLUMN => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            ],
            self::TABLE_OPTIONS,
        );

        $this->addForeignKey(
            self::FK_ELEARNING,
            self::ELEARNING_COMPANY_TABLE,
            self::ELEARNING_ID_COLUMN,
            self::ELEARNING_TABLE,
            self::ID_COLUMN,
            self::CASCADE_OPTION,
            self::CASCADE_OPTION,
        );

        $this->addForeignKey(
            self::FK_COMPANY,
            self::ELEARNING_COMPANY_TABLE,
            self::COMPANY_ID_COLUMN,
            self::COMPANY_TABLE,
            self::ID_COLUMN,
            self::CASCADE_OPTION,
            self::CASCADE_OPTION,
        );
    }

    public function safeDown()
    {
        $this->dropTable(self::ELEARNING_COMPANY_TABLE);

        return false;
    }
}
