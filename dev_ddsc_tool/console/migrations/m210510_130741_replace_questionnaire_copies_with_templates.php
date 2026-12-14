<?php

use common\models\AnswerField;
use common\models\AnswerFieldHasQuestionnaire;
use common\models\AnswerGroup;
use common\models\gii\QuestionnairesHasIndustries;
use common\models\Question;
use common\models\Questionnaire;
use common\models\QuestionVisibilityRule;
use yii\db\Migration;

class m210510_130741_replace_questionnaire_copies_with_templates extends Migration
{
    private const TEMPLATE_ID = 149;

    private const COPY_IDS = [
        194,
        195,
        196,
        197,
        198,
        199,
        200,
        201,
        202,
        203,
        204,
        205,
        206,
        207,
        208,
        209,
        211,
        212,
        213,
        214,
        215,
        217,
        218,
        219,
        220,
        221,
        222,
        223,
        224,
        225,
        226,
        228,
        229,
        233,
        138,
        423,
    ];

    public function safeUp(): bool
    {
        ini_set('memory_limit', '1G');

        $hasProblems = false;

        $template = Questionnaire::findOne(self::TEMPLATE_ID);

        $questionnaires = Questionnaire::findAll(['id' => self::COPY_IDS]);

        foreach ($questionnaires as $questionnaire)
        {
            /** @var Question $question */
            foreach ($questionnaire->getQuestions()->where(['archived' => false])->all() as $question)
            {
                /** @var Question $templateQuestion */
                $templateQuestion = $template->getQuestions()->where(['title' => $question->title])->one();

                if ($templateQuestion === null)
                {
                    echo 'Questionnaire ' . $questionnaire->id . ' | Question ' . $question->id . ' | NO QUESTION WITH TITLE "' . $question->title . '" FOUND IN TEMPLATE!' . PHP_EOL;
                    $hasProblems = true;
                    continue;
                }

                /** @var AnswerGroup $answerGroup */
                foreach ($question->getAnswerGroups()->where(['archived' => false])->all() as $answerGroup)
                {
                    /** @var AnswerGroup $templateAnswerGroup */
                    $templateAnswerGroup = $templateQuestion->getAnswerGroups()->where(['answer_type' => $answerGroup->answer_type])->one();

                    if ($templateAnswerGroup === null)
                    {
                        echo 'Questionnaire ' . $questionnaire->id . ' | Question ' . $question->id . ' | Answer Group ' . $answerGroup->id . ' | NO MATCHING ANSWER TYPE FOUND IN TEMPLATE!' . PHP_EOL;
                        $hasProblems = true;
                        continue;
                    }

                    /** @var AnswerField $answerField */
                    foreach ($answerGroup->getAnswerFields()->where(['archived' => false])->all() as $answerField)
                    {
                        /** @var AnswerField $templateAnswerField */
                        $templateAnswerField = $templateAnswerGroup->getAnswerFields()->where(['title' => $answerField->title])->one();

                        if ($templateAnswerField === null)
                        {
                            echo 'Questionnaire ' . $questionnaire->id . ' | Question ' . $question->id . ' | Answer Group ' . $answerGroup->id . ' | Answer Field ' . $answerField->id . ' | NO ANSWER WITH TITLE "' . $answerField->title . '" FOUND IN TEMPLATE!' . PHP_EOL;
                            $hasProblems = true;
                            continue;
                        }

                        foreach ($answerField->answers as $answer)
                        {
                            $answer->answer_field_id = $templateAnswerField->id;
                            $answer->save();
                        }

                        AnswerFieldHasQuestionnaire::deleteAll(['answer_field_id' => $answerField->id]);
                        QuestionVisibilityRule::deleteAll(['answer_field_id' => $answerField->id]);

                        $answerField->delete();
                    }

                    $answerGroup->delete();
                }

                $question->delete();
            }

            $questionnaire->template_id = self::TEMPLATE_ID;
            $questionnaire->questionnaire_category_id = null;
            $questionnaire->source_id = null;
            $questionnaire->save();

            foreach ($template->industries as $industry)
            {
                $industryModel = new QuestionnairesHasIndustries();
                $industryModel->questionnaire_id = $questionnaire->id;
                $industryModel->industry_id = $industry->id;
                $industryModel->save();
            }
        }

        if ($hasProblems)
        {
            echo 'Please fix all problems and run migration again!' . PHP_EOL;
            return false;
        }

        return true;
    }

    public function safeDown(): bool
    {
        return false;
    }
}
