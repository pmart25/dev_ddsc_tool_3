<?php

declare(strict_types=1);

use common\models\Folder;
use yii\helpers\Url;
use yii\web\View;

/* @var $this View */
/* @var $folder Folder */

?>

<div class="container">
    <div class="row">
        <div class="col-auto">
            <?= $this->render('_form', ['action' => Url::to(['folders/update', 'id' => $folder->id]), 'folder' => $folder]) ?>
        </div>
    </div>
</div>
