<?php

use yii\db\Migration;

/**
 * Class m180528_140832_activity_template_answer_update
 */
class m180528_140832_activity_template_answer_update extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->insert(
            'activity_templates',
            [
                'id' => 1,
                'template' => '{{userFirstname}} {{userLastname}} hat {{questionTitle}} beantwortet mit: <span class="history-record-answer">{{answerValue}}</span>'
            ]
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete(
            'activity_templates',
            [ 'id' => 1 ]
        );

        return true;
    }
}
