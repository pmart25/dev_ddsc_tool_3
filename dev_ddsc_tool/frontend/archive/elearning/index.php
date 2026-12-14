<?php

use frontend\assets\ElearningsBackendAsset;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use yii\widgets\Pjax;
use common\models\Elearning;
use frontend\assets\ElearningsUserAsset;

/* @var $this yii\web\View */
/* @var $dataProvider \yii\data\DataProviderInterface */
/* @var $searchModel \frontend\components\ElearningsTable */
/* @var $categoryModel \common\models\ElearningCategory */

ElearningsUserAsset::register($this);

if (Yii::$app->user->can("updateQuestion") || Yii::$app->user->can("deleteElearning")) {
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
        "linkLabel" => (Yii::$app->user->can('createElearning')) ? Yii::t('app', 'Neue Schulung') : "",
        "linkUrl" => (Yii::$app->user->can('createElearning')) ? Url::to(['create']) : ""
    ]); ?>

    <div class="content-form">
        <div class="container">
            <div class="table-legend">
                <?php if (Yii::$app->user->can('createElearning')) : ?>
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

                        if ((Yii::$app->user->can('superadmin') || Yii::$app->user->can('admin'))) {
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
                            'label' => Yii::t('app', 'Schulungs'),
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
                                "class" => "td--actions"
                            ],
                            "contentOptions" => function ($model) {
                                $class = "td--actions";

                                if (Yii::$app->session->get('companyId')) {
                                    $class .= " can-view-history";
                                }
                                
                                if (Yii::$app->user->can('createElearning')) {
                                    $class .= " can-copy";
                                }
                        
                                if (Yii::$app->user->can('deleteElearning')) {
                                    $class .= " can-delete";
                                }
                        
                                return [
                                    "class" => $class
                                ];
                            },
                            'template' => '{download} {update} {duplicate} {delete} {mitarbeiter} {protocol} {statistics} {expandMobileIcon}',
                            'buttons' => [
                                'content' => [ Yii::$app->ElearningsTable, 'contentStatus' ],
                                //'protocol' => [ Yii::$app->ElearningsTable, 'buttonProtocol' ],
                                'statistics' => [ Yii::$app->ElearningsTable, 'buttonStatistics' ],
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

<?php if (Yii::$app->user->can('viewAnswer')) : ?>
    <?php
    /************************/
    /* update protocol modal */
    /************************/
    echo $this->render('/layouts/_modal', [
        'modalId' => 'modal-company--history-new',
        'modalLabel' => Yii::t('app', 'Änderungshistorie - New'),
        'modalClass' => 'modal-modalTable--ajax modalTable-update',
        'showLogo' => false,
        'modalContent' => null,
        'modalSize' => null
    ]); ?>
<?php endif; ?>

<?php if (Yii::$app->user->can('moderator')) : ?>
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

<?php if (Yii::$app->user->can('moderator')) : ?>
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
