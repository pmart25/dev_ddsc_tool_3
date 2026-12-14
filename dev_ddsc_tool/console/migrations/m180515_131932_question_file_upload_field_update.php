<?php

use yii\db\Migration;

/**
 * Class m180515_131932_question_file_upload_field_update
 */
class m180515_131932_question_file_upload_field_update extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('question_files', 'filename', $this->text()->notNull());
        $this->alterColumn('question_files', 'path', $this->text()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('question_files', 'filename', $this->string(255)->notNull());
        $this->alterColumn('question_files', 'path', $this->string(255)->notNull());

        return true;
    }
}
