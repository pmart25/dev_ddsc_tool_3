<?php

declare(strict_types=1);

use common\models\Company;
use common\models\Document;
use common\models\DocumentIndustry;
use common\models\gii\Industries;
use console\helpers\MigrationHelper;
use yii\db\Migration;

class m210701_051145_private_documents extends Migration
{
    public function safeUp(): bool
    {



        $this->addColumn(Document::RELATION_NAME, Document::FIELD_COMPANY_ID, $this->integer()->null());
        MigrationHelper::addForeignKey($this, Document::RELATION_NAME, Document::FIELD_COMPANY_ID, Company::RELATION_NAME, Company::FIELD_ID);

        $this->createTable(
            DocumentIndustry::RELATION_NAME,
            [
                DocumentIndustry::FIELD_ID => $this->primaryKey(),
                DocumentIndustry::FIELD_DOCUMENT_ID => $this->integer()->notNull(),
                DocumentIndustry::FIELD_INDUSTRY_ID => $this->integer()->notNull(),
            ],
        );

        MigrationHelper::createIndex($this, DocumentIndustry::RELATION_NAME, [DocumentIndustry::FIELD_DOCUMENT_ID]);
        MigrationHelper::addForeignKey($this, DocumentIndustry::RELATION_NAME, DocumentIndustry::FIELD_DOCUMENT_ID, Document::RELATION_NAME, Document::FIELD_ID);

        MigrationHelper::createIndex($this, DocumentIndustry::RELATION_NAME, [DocumentIndustry::FIELD_INDUSTRY_ID]);
        MigrationHelper::addForeignKey($this, DocumentIndustry::RELATION_NAME, DocumentIndustry::FIELD_INDUSTRY_ID, Industries::RELATION_NAME, Industries::FIELD_ID);

        return true;
    }

    public function safeDown(): bool
    {
        $this->dropTable(DocumentIndustry::RELATION_NAME);

        MigrationHelper::dropForeignKey($this, Document::RELATION_NAME, Document::FIELD_COMPANY_ID);
        $this->dropColumn(Document::RELATION_NAME, Document::FIELD_COMPANY_ID);

        return true;
    }
}
