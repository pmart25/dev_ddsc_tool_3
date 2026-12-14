<?php

use yii\helpers\Html;

/** @var string $title @required */
/** @var string $buttonLabel */
/** @var string $buttonClass */
/** @var string $linkLabel */
/** @var string $linkUrl */
?>

<header class="content-header">
    <div class="container">
        <div class="error-container"></div>
        
        <div class="row">
            <div class="col-auto mr-auto">
                <h1><?= Html::encode($title) ?></h1>
            </div><!-- .col-auto -->
            
            <?php if ($buttonLabel !== "") : ?>
            <div class="col-auto">
                <div class="form-group">
                    <?= Html::submitButton(
                        $buttonLabel,
                        [
                            "class" => "btn btn-success $buttonClass"
                        ]
                    ); ?>
                </div><!-- .form-group -->
            </div><!-- .col-auto -->
            <?php endif; ?>
            
            <?php if ($linkLabel !== "") : ?>
                <div class="col-auto">
                    <div class="form-group">
                        <a href="<?= $linkUrl; ?>"
                           class="btn"><?= Html::encode($linkLabel); ?></a>
                    </div><!-- .form-group -->
                </div><!-- .col-auto -->
            <?php endif; ?>

			<div class="col-auto">
                <?php if (Yii::$app->user->can('superadmin') && Yii::$app->session->get('companyId')) : ?>
                    <?php
                    echo Html::a(
                        Yii::t('app', 'AV-Vertrag hochladen'),
                        null,
                        [
                            'class' => 'table-actions--button btn btn-success',
                            'data' => [
                                "toggle" => "modal",
                                "target" => '#modal-companyPdf-upload',
                            ]
                        ]
                    ); ?>
            <?php endif; ?>
        </div>


        </div><!-- .row -->
    </div><!-- .container -->
</header><!-- .content-header -->
