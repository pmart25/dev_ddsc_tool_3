<?php

use common\models\File;
use yii\helpers\Html;
use yii\helpers\Url;

?>

<div class="row align-items-center file-entry" data-file="<?= $file->id ?>">
    <div class="col-11">
        <a href="<?= Url::to(['files/view', 'token' => File::getTokenForId($file->id)]); ?>"
           class="form-control viewFile">
            <?= Html::encode($file->file_alias); ?>.<?= Html::encode($file->file_extension); ?>
        </a>
    </div>


        <div class="col">
            <span class="deleteFile delete-icon fas fa-trash"
                  role="button"
                  aria-hidden="true"
                  data-target="<?= Url::to([
                      'files/delete',
                      'token' => File::getTokenForId($file->id)
                  ]); ?>">
            </span>
        </div>

</div><!-- .row -->