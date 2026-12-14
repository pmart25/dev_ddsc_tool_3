<?php

declare(strict_types=1);

use common\models\Document;
use common\models\Folder;
use common\models\gii\QuestionsHasFiles;
use common\models\Question;
use common\models\QuestionDocument;
use console\helpers\MigrationHelper;
use yii\db\Migration;

class m210526_205822_add_document_center extends Migration
{
    public function safeUp(): bool
    {
        $this->createTable(
            Folder::RELATION_NAME,
            [
                Folder::FIELD_ID => $this->primaryKey(),
                Folder::FIELD_NAME => $this->string()->notNull(),
                Folder::FIELD_PARENT_ID => $this->integer(),
            ],
        );
        MigrationHelper::createIndex($this, Folder::RELATION_NAME, [Folder::FIELD_NAME]);
        MigrationHelper::createIndex($this, Folder::RELATION_NAME, [Folder::FIELD_NAME, Folder::FIELD_PARENT_ID], true);
        MigrationHelper::addForeignKey($this, Folder::RELATION_NAME, Folder::FIELD_PARENT_ID, Folder::RELATION_NAME, Folder::FIELD_ID);

        $rootFolder = new Folder();
        $rootFolder->id = 1;
        $rootFolder->name = 'Stammverzeichnis';

        if (!$rootFolder->save(false))
        {
            throw new Error('Could not create root folder!');
        }

        $this->createTable(
            Document::RELATION_NAME,
            [
                Document::FIELD_ID => $this->primaryKey(),
                Document::FIELD_NAME => $this->string()->notNull(),
                Document::FIELD_FOLDER_ID => $this->integer()->notNull(),
                Document::FIELD_IS_PUBLISHED => $this->boolean()->notNull(),
                Document::FIELD_CONTENT => 'LONGBLOB NOT NULL',
                Document::FIELD_MODIFIED_AT => $this->timestamp()->notNull()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
            ],
        );

        MigrationHelper::createIndex($this, Document::RELATION_NAME, [Document::FIELD_NAME]);
        MigrationHelper::createIndex($this, Document::RELATION_NAME, [Document::FIELD_FOLDER_ID, Document::FIELD_IS_PUBLISHED]);
        MigrationHelper::createIndex($this, Document::RELATION_NAME, [Document::FIELD_NAME, Document::FIELD_FOLDER_ID], true);
        MigrationHelper::addForeignKey($this, Document::RELATION_NAME, Document::FIELD_FOLDER_ID, Folder::RELATION_NAME, Folder::FIELD_ID);

        $this->createTable(
            QuestionDocument::RELATION_NAME,
            [
                QuestionDocument::FIELD_ID => $this->primaryKey(),
                QuestionDocument::FIELD_QUESTION_ID => $this->integer()->notNull(),
                QuestionDocument::FIELD_DOCUMENT_ID => $this->integer()->notNull(),
            ],
        );

        MigrationHelper::addForeignKey($this, QuestionDocument::RELATION_NAME, QuestionDocument::FIELD_QUESTION_ID, Question::RELATION_NAME, Question::FIELD_ID);
        MigrationHelper::addForeignKey($this, QuestionDocument::RELATION_NAME, QuestionDocument::FIELD_DOCUMENT_ID, Document::RELATION_NAME, Document::FIELD_ID);

        $questionsFolder = new Folder();
        $questionsFolder->name = 'Anhänge zu Fragen';
        $questionsFolder->parent_id = $rootFolder->id;

        if (!$questionsFolder->save())
        {
            throw new Error('Could not create questions folder!');
        }

        /** @var QuestionsHasFiles $questionFile */
        foreach (QuestionsHasFiles::find()->all() as $questionFile)
        {
            $documentName = "{$questionFile->file->file_alias}.{$questionFile->file->file_extension}";

            $document = Document::findOne([Document::FIELD_NAME => $documentName]);

            if (!$document)
            {
                $document = new Document();
                $document->name = $documentName;
                $document->is_published = true;
                $document->folder_id = $questionsFolder->id;
                $document->content = file_get_contents(Yii::getAlias('@uploads') . "/{$questionFile->file->store_path}/{$questionFile->file->file_name}.{$questionFile->file->file_extension}");

                if (!$document->validate() || !$document->save())
                {
                    throw new Error(implode('\n', $document->getErrorSummary(true)));
                }
            }

            $document->link(Document::QUESTION_RELATION_NAME, $questionFile->question);
        }

        return true;
    }

    public function safeDown(): bool
    {
        $this->dropTable(QuestionDocument::RELATION_NAME);

        $this->dropTable(Document::RELATION_NAME);

        $this->dropTable(Folder::RELATION_NAME);

        return true;
    }
}
