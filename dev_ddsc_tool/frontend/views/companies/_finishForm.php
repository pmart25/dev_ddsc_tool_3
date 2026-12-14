<?php

use common\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $form yii\widgets\ActiveForm */
/* @var string $action */
/* @var string $userFormTitle */
/* @var string $userFormSave */

$this->registerCss(".notfinish, .notfinish:hover { background: #CC0018; color: #FFF; } 
.fsizea { padding: .75rem 4rem;} .fsizes { padding: .75rem 3rem;}");
?>
<div>
    <?php $form = ActiveForm::begin(['action' => $action]); ?>

    <?php
    $random = mt_rand();
    ?>
    <input type="hidden" name="random" value="<?= $random ?>" />
    <input type="hidden" name="userID" value="<?= Yii::$app->user->id ?>" />

	<div class="row">
        <div class="col-md-12">
       
            <?= Yii::t("site_index_moderator", "<p>Sie haben unsere Fragebögen so weit wie möglich bearbeitet und möchten, dass wir nun mit der Erstellung des Bestandsaufnahmeberichts beginnen? Dann geben Sie uns Bescheid!</p>") ?>
        </div>
    </div>

    <div class="error-container bottom"></div>

    <div class="form-group">
   	 	<?= Html::resetButton($finishFormabort, ['class' => 'btn notfinish fsizea', 'data-dismiss'=>'modal']) ?>
        <?= Html::submitButton($finishFormSave, ['class' => 'btn btn-save fsizes']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
