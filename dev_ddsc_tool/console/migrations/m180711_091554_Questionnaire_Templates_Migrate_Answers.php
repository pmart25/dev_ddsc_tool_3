<?php

use yii\db\Migration;

/**
 * Class m180711_091554_Questionnaire_Templates_Migrate_Answers
 */
class m180711_091554_Questionnaire_Templates_Migrate_Answers extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        // Update answers questionnaire id

        $answers = \common\models\Answer::find()
            ->alias('a')
            ->select([ 'a.id answer_id', 'q.questionnaire_id' ])
            ->innerJoin(
                'answer_fields af',
                'af.id = a.answer_field_id'
            )
            ->innerJoin(
                'answer_groups ag',
                'ag.id = af.answer_group_id'
            )
            ->innerJoin(
                'questions q',
                'q.id = ag.question_id'
            )
            ->asArray()
            ->all();


        // Map questionnaire ids as keys with all answer ids per questionnaire
        $questionnaires = [];
        foreach ($answers as $answer) {
            $questionnaires[$answer['questionnaire_id']][] = $answer['answer_id'];
        }

        // Update all answers per questionnaire
        foreach ($questionnaires as $questionnaireId => $answerIds) {
            $this->update(
                'answers',
                [ 'questionnaire_id' => $questionnaireId ],
                [ 'id' => $answerIds ]
            );
        }

        // Make questionnaire id in answers table not null
        $this->alterColumn(
            'answers',
            'questionnaire_id',
            $this->integer()->notNull()->after('id')
        );

        $this->createIndex(
            'fk_answers_questionnaires1_idx',
            'answers',
            'questionnaire_id'
        );

        $this->addForeignKey(
            'fk_answers_questionnaires1',
            'answers',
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
        echo "m180711_091554_Questionnaire_Templates_Migrate_Answers noting happened.\n";

        return true;
    }
}
