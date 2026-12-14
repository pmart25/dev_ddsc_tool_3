<?php
// @codingStandardsIgnoreFile
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use frontend\assets\PdfAsset;

/* @var $this yii\web\View */
/* @var $user \common\models\User */
/* @var $company \common\models\Company */
/* @var $questionnaireModel common\models\Elearning */
/* @var $questions array */

$this->title = $elearning->title;

// Before every Question there has to be the questionnumber. This is the counter.
$statisticNumber  = 0;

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
                $pages = 0; 
                foreach ($statistics as $entry) : 
                
                    $pages++;
                
                    $test = array_chunk($statistics,19,true);
                
                    if ($pages == 1 || $pages == 20 || $pages == 40) :
                    
                    if ($pages == 1)
                        $abc=$test[0];
                    elseif ($pages == 20)
                        $abc=$test[1];
                    elseif ($pages == 40)
                        $abc=$test[2];
                ?>

				<tr>
                        <td> </td>
                        <td>
                            <table class="table">
                                <thead>
                                  <tr>
                                  	<th>#</th>
                                    <th>Benutzer</th>
                                    <th>F&auml;llig bis</th>
                                    <th>Erfolg</th>
                                    <th>Teilnahme</th>
                                  </tr>
                                </thead>
                                
                                <tr>
                                    <!--first row first cell -->
                                    <td class="hr-cell">
                                        <hr>
                                    </td>
                                    <!-- first row second cell -->
                                    <td class="hr-cell">
                                        <hr>
                                    </td>
                                    <!-- first row third cell -->
                                    <td class="hr-cell">
                                        <hr>
                                    </td>
                                    <td class="hr-cell">
                                        <hr>
                                    </td>
                                    <td class="hr-cell">
                                        <hr>
                                    </td>
                                </tr>
            
                                <tbody>
                                <?php foreach ($abc as $entry) : 
                                $statisticNumber++; 
                                if($entry['result'] == '<span class="status-statik-pass fas fa-check-circle"></span>')
                                    $result = 'ja';
                                elseif($entry['result'] == '<span class="status-statik-fail fas fa-times-circle"></span>')
                                    $result = 'nein';
                                else
                                    $result = '-';
                                ?>
                                
                                <tr>
                                	<td><?= $statisticNumber; ?>.</td>
                                    <td><?= Html::encode($entry['name']); ?></td>
                                    <td><?= Html::encode($entry['due_date']); ?></td>
                                    <td><?= Html::decode($result); ?></td>
                                    <td><?= Html::encode($entry['participate']); ?></td>
                                </tr>
                                <!-- spacing row -->
                                <tr class="row-spacing">
                                    <td>
                                        <div class="spacing">
                                        </div>
                                    </td>
                                    <!-- answer row spacing cell -->
                                    <td>
                                        <div class="spacing">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="spacing">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="spacing">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="spacing">
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                               </tbody>
                            </table>
    					</td>
    					<td> </td>
               </tr>
               
               <?php endif; ?>
                <?php endforeach; ?>
               
               
            </table>
        </section>
    </div>
</body>
