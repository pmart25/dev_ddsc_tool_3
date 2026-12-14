<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
/* @var \common\models\Elearning $elearning */
/* @var array $statistics */

$currentDate = '';
$counter = 1;
$numberOfEntries = count((array)$statistics);
$changedDates = 0;
?>

<p class="title-paragraph"><b class="title-text" style="font-weight:bold;"><?= Html::encode($elearning->title); ?></b></p>
<?php if (empty($statistics)) : ?>
    <p class="no-protocols"><?=
        Html::encode(Yii::t('app', 'Es wurden keine Statistik Einträge gefunden.'));
        ?></p>
<?php else : ?>

    <div class="text-right" style="margin:16px;">
    <?php 
    echo Html::a(
                '<strong>Download Statistik <span class="fas fa-download"></span></strong>',
				Url::to(['statistics/download', 'id' => $elearning->id]),
                [
                    'class' => 'row-action',
                    'role' => 'button',
                    'data' => [
                        'pjax' => '0'
                    ],
                ]
            );
    ?>
    </div>
    <div class="container">
        <table class="table">
            <thead>
              <tr>
                <th>User</th>
                <th>F&auml;llig bis</th>
                <th>Erfolg</th>
                <th>Teilnahme</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($statistics as $entry) : ?>
            <tr>
                <td><?= Html::encode($entry['name']); ?></td>
                <td><?= Html::encode($entry['due_date']); ?></td>
                <td><?= Html::decode($entry['result']); ?></td>
                <td><?= Html::encode($entry['participate']); ?></td>
            </tr>
            <?php endforeach; ?>
           </tbody>
        </table>
    
    </div>
<?php endif; ?>