<?php
// @codingStandardsIgnoreFile
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use common\models\AnswerGroup;
use frontend\assets\PdfAsset;
use frontend\models\SourceMessage;
use frontend\models\Message;
use common\models\User;

use frontend\controllers\QuestionnairesController;

/* @var $this yii\web\View */
/* @var $user \common\models\User */
/* @var $company \common\models\Company */
/* @var $questionnaireModel common\models\Questionnaire */
/* @var $questions array */

$this->title = $questionnaireModel->title;

// Before every Question there has to be the questionnumber. This is the counter.
$questionNumber  = 0;

// Load pdf assets
$pdfAsset = PdfAsset::register($this);

// Set base url for assets
$baseUrl = substr($pdfAsset->baseUrl, 1);

// Get css content
$cssCode = '';
foreach ($pdfAsset->css as $cssFile) {
    try {
        $cssCode .= file_get_contents($pdfAsset->basePath.'/'.$cssFile);
    } catch (\Exception $e) {
        Yii::error($e->getMessage());
    }
}
?>
<head>
    <style>
        @font-face {
            font-family: 'Ubuntu-Light';
            font-style: normal;
            font-weight: normal;
            src: local('Ubuntu'),
            url('<?= $baseUrl; ?>/fonts/Ubuntu-Regular.ttf') format('truetype');
        }

        @font-face {
            font-family: 'Ubuntu-Medium';
            font-style: normal;
            font-weight: normal;
            src: local('Ubuntu Medium'),
            url('<?= $baseUrl; ?>/fonts/Ubuntu-Medium.ttf') format('truetype');
        }

        @font-face {
            font-family: 'Ubuntu-Bold';
            font-style: normal;
            font-weight: normal;
            src: local('Ubuntu Bold'),
            url('<?= $baseUrl; ?>/fonts/Ubuntu-Bold.ttf') format('truetype');
        }

        <?= $cssCode; ?>
    </style>
</head>
<body>
    <div id="header">
        <table id="header-table">
            <thead>
                <tr>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <!-- first row -->
                <tr>
                    <!--first row first cell -->
                    <td>
                    </td>
                    <!-- first row second cell -->
                    <td rowspan="3" class="ddc-logo-cell">
                        <?= Html::img(
                            $baseUrl.'/images/logo-pdf.jpg',
                            [ 'class' => 'ddc-logo', 'alt' => Yii::t('app', 'Deutsche Datenschutz Consult') ]
                        ); ?>
                    </td>
                    <!-- first row third cell -->
                    <td class="user-data">
                        <?= Html::encode($user->getDecryptedFirstname()); ?>
                        <?= Html::encode($user->getDecryptedLastname()); ?>
                    </td>
                    <!-- first row fourth cell -->
                    <td>

                    </td>
                </tr>
                <!-- second row -->
                <tr>
                    <!-- second row first cell -->
                    <td>
                    </td>
                    <!-- second row second cell (row span from first row second cell)
                    <td>

                    </td> -->
                    <!-- second row third cell -->
                    <td class="user-data">
                        <?= Html::encode($company->name); ?>
                    </td>
                    <!-- second row fourth cell -->
                    <td>

                    </td>
                </tr>
                <!-- third row -->
                <tr>
                    <!--third row first cell -->
                    <td>

                    </td>
                    <!-- third row second cell (row span from first row second cell)
                    <td>

                    </td> -->
                    <!-- third row third cell -->
                    <td class="user-data">
                        <?php if ($company->city) : ?>
                            <?= Html::encode($company->city); ?>, den
                        <?php endif; ?>

                        <?= Yii::$app->formatter->asDate("now"); ?>
                    </td>
                    <!-- third row fourth cell -->
                    <td>

                    </td>
                </tr>
                <!-- fourth row -->
                <tr>
                    <!-- fourth row first cell -->
                    <td class="spacing-row">
                    </td>
                    <!-- fourth row second cell -->
                    <td class="spacing-row">
                    </td>
                    <!-- fourth row third cell -->
                    <td class="spacing-row">
                    </td>
                    <!-- fourth row fourth cell -->
                    <td class="spacing-row">

                    </td>
                </tr>
                <!-- fifth row -->
                <tr>
                    <!-- fifth row first cell -->
                    <td>
                    </td>
                    <!-- fifth row second cell -->
                    <td class="hr-cell">
                        <hr>
                    </td>
                    <!-- fifth row third cell -->
                    <td class="hr-cell">
                        <hr>
                    </td>
                    <!-- fifth row fourth cell -->
                    <td>

                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <footer>
        <table id="table-footer">
            <thead>
            <tr>
                <th></th>
                <th></th>
                <th></th>
            </tr>
            </thead>
            <!-- first row -->
            <tr>
                <!--first row first cell -->
                <td>

                </td>
                <!-- first row second cell -->
                <td class="hr-cell">
                    <hr>
                </td>
                <!-- first row third cell -->
                <td>

                </td>
            </tr>
            <!-- second row -->
            <tr>
                <!--second row first cell -->
                <td class="spacing-row">

                </td>
                <!-- second row second cell -->
                <td class="spacing-row">
                </td>
                <!-- second row third cell -->
                <td class="spacing-row">

                </td>
            </tr>
            <!-- third row -->
            <tr>
                <!--third row first cell -->
                <td>

                </td>
                <!-- third row second cell -->
                <td class="company-data">
                    <span>
                        <?= Html::encode(ArrayHelper::getValue(Yii::$app->params, 'provider.company')); ?>
                    </span>
                    <span>&#42;</span>
                    <span>
                        <?= Html::encode(ArrayHelper::getValue(Yii::$app->params, 'provider.street')); ?>
                    </span>
                    <span>&#42;</span>
                    <span>
                        <?= Html::encode(ArrayHelper::getValue(Yii::$app->params, 'provider.zip')); ?>
                        <?= Html::encode(ArrayHelper::getValue(Yii::$app->params, 'provider.city')); ?>
                    </span>
                    <span>&#42;</span>
                    <span>
                        <?= Html::encode(ArrayHelper::getValue(Yii::$app->params, 'provider.country')); ?>
                    </span>
                    <span class="pagenumber">
                    </span>
                </td>
                <!-- third row third cell -->
                <td>

                </td>
            </tr>
            <!-- fourth row -->
            <tr>
                <!--fourth row first cell -->
                <td class="bottom-spacing-row">

                </td>
                <!-- fourth row second cell -->
                <td class="bottom-spacing-row">

                </td>
                <!-- fourth row third cell -->
                <td class="bottom-spacing-row">

                </td>
            </tr>
        </table>
    </footer>

    <div id="pdfWrapper">
        <section id="table-questions">
            <table>
                <thead>
                <tr>
                    <th></th>
                    <th></th>
                    <th></th>
                </tr>
                </thead>
                <!-- first row -->
                <tr>
                    <!--first row first cell -->
                    <td>

                    </td>
                    <!-- first row second cell -->
                    <td>
                        <h1 class="questionnaire-title">
                            <?= Html::encode($this->title) ?>
                        </h1>

                         
                    </td>
                    <!-- first row third cell -->
                    <td>

                    </td>
                </tr>
                <?php 
                
                                 
                    foreach ($questions as $question) :
                    /** @var \common\models\Question $question */
                    if ($question->isVisibleByRule($questionnaireModel)) :

                        $questionNumber++; 
                        ?>
                        <!-- question row -->
                        <tr>
                            <td></td>
                            <!-- question row question cell -->
                            <td>
                                <table class="question">
                                    <tr>
                                        <td class="question-number">
                                            <?= $questionNumber; ?>.
                                        </td>
                                        <td class="question-title">
                                            <?= Html::encode($question->title); ?>
                                        </td>
                                    </tr>
                                </table>
                                <table>
                                    <?php foreach ($question->answerGroups as $answerGroup) :
                                        /** @var \common\models\AnswerGroup $answerGroup */
                                        $showDefaults = true;
                                        $answerValues = [];
                                        $defaultValues = [];
                                        /*
                                        foreach ($answerGroup->answerFields as $answerField) :
                                            // @var \common\models\AnswerField $answerField 

                                            foreach ($answerField->answers as $answerIndex => $answer) :
                                               // /** @var \common\models\Answer $answer 
                                               //  /** @var int $answerIndex 

                                                if ($answer->is_default) {
                                                    if ($answerGroup->answer_type == AnswerGroup::ANSWER_TYPE_TEXT) {
                                                        $defaultValues[] = $answer->value;
                                                    } else {
                                                        $defaultValues[] = $answerField->title;
                                                    }
                                                } elseif ($answer->is_answered) {
                                                    if ($answerGroup->answer_type == AnswerGroup::ANSWER_TYPE_TEXT) {
                                                        $answerValues[] = $answer->value;
                                                    } else {
                                                        $answerValues[] = $answerField->title;
                                                    }
                                                }
                                            endforeach;
                                        endforeach;

                                        $values = (count((array)$answerValues)) ? $answerValues : $defaultValues;
                                        */
                                        $values = QuestionnairesController::getAnswersByQuestionnaireId ( $answerGroup, $questionnaireModel->id);
                                        
                                        var_dump($values);

                                        foreach ($values['answers'] as $value) : ?>
                                            <!-- answer row -->
                                            <tr class="row-answer">
                                                <td></td>
                                                <!-- answer row answer cell -->
                                                <td>
                                                    <div class="answer">
                                                        <?= Html::encode($value)
                                                              ; ?> 
                                                    </div>
                                                </td>
                                                <td></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endforeach; ?>
                                </table>
                            </td>
                            <td></td>
                        </tr>

                        <!-- spacing row -->
                        <tr class="row-spacing">
                            <td></td>
                            <!-- answer row spacing cell -->
                            <td>
                                <div class="spacing">
                                </div>
                            </td>
                            <td></td>
                        </tr>
                    <?php
                    endif;
                endforeach;
                ?>
            </table>
        </section>
    </div>
</body>
