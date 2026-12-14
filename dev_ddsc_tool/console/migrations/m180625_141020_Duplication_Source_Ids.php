<?php

use yii\db\Migration;

/**
 * Class m180625_141020_Duplication_Source_Ids
 */
class m180625_141020_Duplication_Source_Ids extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->renameColumn('questionnaires', 'duplication_source_questionnaire_id', 'source_id');

        $this->addColumn('questionnaire_videos', 'source_id', $this->integer()->null()->after('video_provider'));

        $this->addColumn('questions', 'source_id', $this->integer()->null()->after('vimeo_video_url'));

        $this->addColumn('answer_groups', 'source_id', $this->integer()->null()->after('answer_type'));

        $this->addColumn('answer_fields', 'source_id', $this->integer()->null()->after('title'));

        $this->addColumn('question_visibility_rules', 'source_id', $this->integer()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->renameColumn('questionnaires', 'source_id', 'duplication_source_questionnaire_id');

        $this->dropColumn('questionnaire_videos', 'source_id');

        $this->dropColumn('questions', 'source_id');

        $this->dropColumn('answer_groups', 'source_id');

        $this->dropColumn('answer_fields', 'source_id');

        $this->dropColumn('question_visibility_rules', 'source_id');

        return true;
    }
}
