<?php

use yii\db\Migration;

/**
 * Class m180515_085225_vimeo_link_field_in_question
 */
class m180515_085225_vimeo_link_field_in_question extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('questions', 'vimeo_video_url', $this->text()->after('title')->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('questions', 'vimeo_video_url');

        return true;
    }
}
