<?php

use yii\helpers\Html;

/** @var string $title @required */
/** @var string $translationCategoryTitle @required */
/** @var string $buttonLabel */
/** @var string $buttonClass */
/** @var string $linkLabel */
/** @var string $linkUrl */


if (isset($translationCategoryTitle)) {
$title = Yii::t( $translationCategoryTitle, $title);
}
?>


<header class="content-header">
    <div class="container">
        <div class="error-container"></div>
        
        <div class="row">
            <div class="col-auto mr-auto">
                <h1><?= $title ?></h1>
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
            
            <!-- Example video for Moderator -->
            <?php if (Yii::$app->user->can('moderator') || (Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId'))):?>
            <div class="col-auto">
               <!-- <div class="form-group"><strong><?= Yii::t("app", "Wie funktioniert das?" ) ?> </strong>  
                     <?= Html::a(' <span class="fas fa-video vertical-align" aria-hidden="true"></span>',
                        null,
                        [
                            'class' => 'btn question-card-video',
                            'role'  => 'button',
                            'data'  => [
                                'toggle' => 'modal',
                                'target' => '#questions-video-modal',
                                'video'  => 'https://vimeo.com/287247098/df49b671c1',
                                'tooltip' => 'tooltip'
                            ],
                            'title' => Yii::t('app', 'Erklärungsvideo ansehen')
                        ] 
                    );
                    ?> --><!-- .question-card-video -->
                </div><!-- .form-group -->
            </div><!-- .col-auto -->
            <?php endif; ?>
            
        </div><!-- .row -->
    </div><!-- .container -->
</header><!-- .content-header -->