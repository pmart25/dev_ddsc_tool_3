<?php

use yii\db\Migration;

/**
 * Class m180619_070508_Questionnaire_Video
 */
class m180619_070508_Questionnaire_Video extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(
            'questionnaire_videos',
            [
                'id' => $this->primaryKey(),
                'questionnaire_id' => $this->integer()->notNull(),
                'video_url' => $this->text()->notNull(),
                'video_provider' => $this->string(50)->notNull(),
                'created_at'=> $this->dateTime()->notNull()->defaultExpression("CURRENT_TIMESTAMP"),
                'updated_at'=> $this->dateTime()->notNull()
                    ->defaultExpression("CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"),
            ]
        );

        $this->createIndex(
            'fk_questionnaire_videos_questionnaires1_idx',
            'questionnaire_videos',
            ['questionnaire_id'],
            false
        );

        $this->addForeignKey(
            'fk_questionnaire_videos_questionnaires1',
            'questionnaire_videos',
            'questionnaire_id',
            'questionnaires',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_questionnaire_videos_questionnaires1', 'questionnaire_videos');
        $this->dropIndex('fk_questionnaire_videos_questionnaires1_idx', 'questionnaire_videos');
        $this->dropTable('questionnaire_videos');

        return true;
    }
}
