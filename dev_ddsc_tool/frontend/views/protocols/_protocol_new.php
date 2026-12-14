<?php

use yii\helpers\Html;

/* @var \common\models\Questionnaire $questionnaire */
/* @var array $protocol */

$currentDate = '';
$counter = 1;
$numberOfEntries = count((array)$protocol);
$changedDates = 0;
?>

<h1>new protocol</h1>
<p class="title-paragraph"><b class="title-text"><?= Html::encode($questionnaire->title); ?></b></p>
<?php if (empty($protocol)) : ?>
    <p class="no-protocols"><?=
        Html::encode(Yii::t('app', 'Es wurden keine Einträge gefunden.'));
        ?></p>
<?php else : ?>
    <div class="history-container">
        <?php foreach ($protocol as $entry) : ?>
            <!-- Date -->
            <?php if ($currentDate !== $entry['date']) :
                $currentDate = $entry['date'];

                // close date-container from previous date
                if ($changedDates > 0) : ?>
                </div><!-- .date-container -->
                <?php
                endif; //if ($changedDates > 0)

                $changedDates++;
                ?>
                <div class="date-container">
                    <div class="inline-date">
                        <span><?= Html::encode($currentDate); ?></span>
                    </div><!-- .inline-date
            <?php endif; //if ($currentDate !== $entry['date']) ?>

            <!-- History Eintrag -->
            <div class="history-record">
                <div class="history-record-date">
                    <?= Html::encode($entry['time']); ?>
                    <?= Html::encode(Yii::t('app', 'Uhr')); ?>
                </div>

                <div class="history-content">
                    <?= $entry['content']; ?>
                </div>
            </div><!-- .history-record -->


            <?php
            // close last entry
            if ($counter === $numberOfEntries) : ?>
                </div><!-- .date-container -->
            <?php
            endif;

            $counter++;
            ?>

        <?php endforeach; ?>
    </div>
<?php endif; ?>