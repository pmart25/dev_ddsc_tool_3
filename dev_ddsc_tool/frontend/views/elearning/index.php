<?php

use frontend\assets\ElearningsBackendAsset;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use yii\widgets\Pjax;
use common\models\Elearning;
use frontend\assets\ElearningsUserAsset;
use frontend\models\SourceMessage;

/* @var $this yii\web\View */
/* @var $dataProvider \yii\data\DataProviderInterface */
/* @var $searchModel \frontend\components\ElearningsTable */
/* @var $categoryModel \common\models\ElearningCategory */

ElearningsUserAsset::register($this);



// can updateQuestion and deleteElearning and not Admin as Moderator
if (Yii::$app->user->can("updateQuestion") || Yii::$app->user->can("deleteElearning") && !(Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId'))) {
    ElearningsBackendAsset::register($this);
}

$this->title = Yii::t('app', 'Ihre verfügbaren E-Learning-Inhalte:');


// Set category as title
if ($categoryModel !== null) {
    $this->title = $categoryModel->title;
    
}

$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_categoryNav'); ?>

<section id="questionnaire-index" class="questionnaire-container">
    <?= $this->render("_contentHeader", [
        "title" => $this->title,
        "buttonLabel" => "",
        "buttonClass" => "",
        "linkLabel" => (Yii::$app->user->can('createElearning') && !(Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId'))) ? Yii::t('app', 'Neue Schulung') : "",
        "linkUrl" => (Yii::$app->user->can('createElearning') && !(Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId'))) ? Url::to(['create']) : ""
    ]); ?>

    <div class="content-form">
        <div class="container">
            <div class="table-legend">
                <?php if (Yii::$app->user->can('createElearning') && !(Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId'))) : ?>
                    <span>
                        <span class='status--in-work fas fa-clock'></span>
                        <span class='text'><?= Yii::t('app', "In Bearbeitung"); ?></span>
                    </span>

                    <span>
                        <span class='status--finished fas fa-clipboard-check'></span>
                        <span class='text'><?= Yii::t('app', "Fertig"); ?></span>
                    </span>
                <?php endif; ?>
            </div>
    
            <?php


            try { 
                Pjax::begin(["id" => "questionnaires-pjax-container", "timeout" => false]);
                echo GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => (!Yii::$app->session->get('companyId')) ? $searchModel : null,
                    'tableOptions' => [
                        'id' => 'questionnaires-table',
                        'class' => 'table table-wfl'
                    ],
                    'layout' => "{items}\n{pager}",
                    'pager' => [
                        'nextPageLabel' => '<span class="fas fa-chevron-right"></span>',
                        'prevPageLabel' => '<span class="fas fa-chevron-left"></span>'
                    ],
                    'rowOptions' => function ($model, $key, $index, $grid) {
                        /* @var $model \common\models\Elearning */
                        $classes = [];

                        if ((Yii::$app->user->can('superadmin') || Yii::$app->user->can('admin')) && !((Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId'))) ) {
                            switch ($model->getStatus()) :
                                case Elearning::STATUS_IN_WORK:
                                    $classes[] = "status--in-work";
                                    break;
                                case Elearning::STATUS_FINISHED:
                                    $classes[] = "status--finished  fas fa-clipboard-check";
                                    break;
                            endswitch;
                        } else {
                            switch ($model->getStatus()) :
                                case Elearning::PUB_STATUS_DRAFT:
                                    $classes[] = "status--in-work";
                                    break;
                                case Elearning::PUB_STATUS_PUBLISHED:
                                    $classes[] = "status--finished";
                                    break;
                            endswitch;
                        }
                
                        return [
                            "class" => implode(' ', $classes)
                        ];
                    },

                    /*
                     * Columns
                     */

                    'columns' => [
                        // Status
                        [
                            'label' => '',
                            'headerOptions' => [
                                'class' => 'td--status'
                            ],
                            'contentOptions' => [
                                'class' => 'td--status'
                            ],
                            'content' => [ Yii::$app->ElearningsTable, 'contentStatus' ]
                        ],
                
                        // Title
                        [
                            'label' => Yii::t('app', 'Schulungen'),
                            'attribute' => 'title',
                            'headerOptions' => [
                                'class' => 'td--questionnaire'
                            ],
                            'contentOptions' => [
                                'class' => 'td--questionnaire'
                            ],
                            'content' => (Yii::$app->user->can('updateElearning')) ?
                                [ Yii::$app->ElearningsTable, 'contentTitleUpdate' ] :
                                [ Yii::$app->ElearningsTable, 'contentTitle' ]
                                 
                        ],

                        // action buttons
                       [
                            'class' => 'yii\grid\ActionColumn',
                            "headerOptions" => [
                                "class" => ""
                            ],
                            "contentOptions" => function ($model) {
                                $class = "";

                                if (Yii::$app->user->can('moderator') || 
                                (Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId')) ||
                                Yii::$app->user->can('user')) {
                                    $class .= "can-view-user";
                                }else {
                                    $class .= "td--actions can-view-user";
                                }
                                return [
                                    "class" => $class
                                ];
                            },
                            'template' => '{download} {update} {duplicate} {delete} {mitarbeiter} {protocol} {statistics} {expandMobileIcon}',
                            'buttons' => [
                                'content' => [ Yii::$app->ElearningsTable, 'contentStatus' ],
                                'update' => [ Yii::$app->ElearningsTable, 'buttonUpdate' ],
                                'mitarbeiter' => [ Yii::$app->ElearningsTable, 'contentAssignee' ],
                                'delete' => [ Yii::$app->ElearningsTable, 'buttonDelete' ],
                                'expandMobileIcon' => [ Yii::$app->ElearningsTable, 'buttonExpandMobileIcon' ]
                            ]
                        ], 
                    ]
                ]);
                Pjax::end();
            } catch (Exception $exception) {
                Yii::error($exception->getMessage());
            }
            ?>
        </div>
    </div>
</section><!-- .elearning-index -->

<?php if (Yii::$app->user->can('assignElearning')) : ?>
    <?php
    /****************************/
    /* elearningAssignModal */
    /****************************/
    echo $this->render('/layouts/_modal', [
        'modalId'    => 'elearningAssignModal',
        'modalLabel' => Yii::t('app', 'Zuweisung'),
        'modalClass' => 'modal-questionnaires',
        'modalSize' => 'modal-md',
        'showLogo' => '',
        'modalContent' => ''
    ]); ?>
<?php endif; ?>

<?php if (Yii::$app->user->can('viewAnswer')) : ?>
    <?php
    /************************/
    /* update protocol modal */
    /************************/
    echo $this->render('/layouts/_modal', [
        'modalId' => 'modal-company--history',
        'modalLabel' => Yii::t('app', 'Änderungshistorie'),
        'modalClass' => 'modal-modalTable--ajax modalTable-update',
        'showLogo' => false,
        'modalContent' => null,
        'modalSize' => null
    ]); ?>
<?php endif; ?>

<?php if (Yii::$app->user->can('moderator') || (Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId'))) : ?>
    <?php
    /************************/
    /* update protocol modal */
    /************************/
    echo $this->render('/layouts/_modal', [
        'modalId' => 'modal-elearning--statistics',
        'modalLabel' => Yii::t('app', 'Statistik'),
        'modalClass' => 'modal-modalTable--ajax modalTable-update',
        'showLogo' => false,
        'modalContent' => null,
        'modalSize' => null
    ]); ?>
<?php endif; ?>

<?php if (Yii::$app->user->can('moderator') || (Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId'))) : ?>
    <?php
    /********************************************/
    /* create elearning from template modal */
    /********************************************/
    echo $this->render('/layouts/_modal', [
        'modalId' => 'modal-create--questionnaire--from-template',
        'modalLabel' => Yii::t('app', 'Datenerfassung aus Vorlage'),
        'modalClass' => 'modal-modalTable--ajax modalTable-update',
        'showLogo' => false,
        'modalContent' => null,
        'modalSize' => null
    ]); ?>
<?php endif; ?>

<?= $this->render('/layouts/_modal', [
    'modalId'    => 'questions-video-modal',
    'modalLabel' => Yii::t('app', 'Video'),
    'modalSize' => 'video',
    'modalContent' => '<div class="vimeo" data-video-index="1" style="margin-top: 20px;">
            <iframe src="https://player.vimeo.com/video/317252947" frameborder="0"
                    webkitallowfullscreen mozallowfullscreen allowfullscreen class="iframe"></iframe>
        </div>'
]); ?>

