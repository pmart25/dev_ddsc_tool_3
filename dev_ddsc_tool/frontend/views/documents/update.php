<?php

declare(strict_types=1);

use common\models\Document;
use common\models\Folder;
use yii\helpers\Url;
use yii\web\View;

/* @var $this View */
/* @var $document Document */
/* @var $folders Folder[] */

$this->title = $document->name;

?>

<div class="container">
    <div class="row">
        <div class="col-auto">
            <?= $this->render('_form', ['action' => Url::to(['documents/update', 'id' => $document->id]), 'document' => $document, 'folders' => $folders]) ?>
        </div>
    </div>
</div>
