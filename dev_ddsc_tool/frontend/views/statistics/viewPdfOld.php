<?php
// @codingStandardsIgnoreFile
use common\models\Elearning;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $elearning Elearning */
/* @var $statistics array */

?>
<style>
    * {
        line-height: 1.5;
    }
    h1 {
        margin-bottom: 0;
    }
    th {
        border-bottom: 1px solid black;
    }
</style>
<h1><?= $elearning->title ?></h1>
<table>
    <thead>
        <tr nobr="true">
            <th width="50">#</th>
            <th width="250">Benutzer</th>
            <th width="75">F&auml;llig bis</th>
            <th width="50">Erfolg</th>
            <th width="75">Teilnahme</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        
        
        
        
            foreach ($statistics as $statisticNumber => $entry) :
            if($entry['result'] == '<span class="status-statik-pass fas fa-check-circle"></span>')
                $result = 'ja';
            elseif($entry['result'] == '<span class="status-statik-fail fas fa-times-circle"></span>')
                $result = 'nein';
            else
                $result = '-';
            ?>

            <tr>
                <td width="50"><?= $statisticNumber + 1 ?>.</td>
                <td width="250"><?= Html::encode($entry['name']) ?></td>
                <td width="75"><?= Html::encode($entry['due_date']) ?></td>
                <td width="50"><?= Html::decode($result) ?></td>
                <td width="75"><?= Html::encode($entry['participate']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
