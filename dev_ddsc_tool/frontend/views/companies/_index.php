<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\Pjax;
use common\models\Company;
use frontend\assets\ModalTablesAsset;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $industries array */
/* @var $departments array */
/* @var $companyModel Company */
/* @var $contactPerson \common\models\User */

ModalTablesAsset::register($this);

$this->title = Yii::t('app', 'Unternehmen');
$this->params['breadcrumbs'][] = $this->title;
?>

<section id="company-index" class="site-table container">
    <div id="company-error-container" class="error-container"></div>
    
    <header class="table-actions--top">
        <h1><?php echo Html::encode($this->title); ?></h1>

        <?php if (Yii::$app->user->can('createCompany')) : ?>
            <?php
            echo Html::a(
                Yii::t('app', 'Unternehmen hinzufügen'),
                null,
                [
                    'class' => 'table-actions--button btn btn-success',
                    'data' => [
                        "toggle" => "modal",
                        "target" => "#modal-company--create"
                    ]
                ]
            ); ?>
        <?php endif; ?>
        
        <?php if (Yii::$app->user->can('importUser')) : ?>
            <?= Html::a(
                Yii::t('app', 'Mitarbeiter importieren'),
                Url::to(['users/import']),
                [
                    'class' => 'table-actions--button btn btn-success',
                    'title' => 'Mitarbeiter importieren',
 
                ]
            );
            ?>
        <?php endif; ?>
        
    </header>

    <div class="table-legend">
        <span>
            <span class='status--invited fas fa-clock'></span>
            <span class='text'><?= Yii::t("app", "Eingeladen"); ?></span>
        </span>

        <span>
            <span class='status--active fas fa-clipboard-check'></span>
            <span class='text'><?= Yii::t("app", "Aktiv"); ?></span>
        </span>
    </div>
    
    <?php
    try {
        Pjax::begin([ 'id' => 'modalTable-pjax-container', 'timeout' => false ]);
        echo GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => [
                'class' => 'table table-wfl'
            ],
            'layout' => "{items}\n{pager}",
            'pager' => [
                'nextPageLabel' => '<span class="fas fa-chevron-right"></span>',
                'prevPageLabel' => '<span class="fas fa-chevron-left"></span>'
            ],
            'rowOptions' => function (Company $model, $key, $index, $grid) {
                /** @var $status Company */

                $status = Company::STATUS_INVITED;
                if ($contactPerson = $model->getContact()) {
                    /** @var $contactPerson \common\models\User */
                    if (!empty($contactPerson->password_hash)) {
                        $status = Company::STATUS_ACTIVE;
                    }
                }

                switch ($status) :
                    case Company::STATUS_INVITED:
                        $class = "status--invited";
                        break;
                    case Company::STATUS_ACTIVE:
                        $class = "status--active";
                        break;
                    default:
                        $class = "";
                endswitch;

                return [
                    "class" => $class
                ];
            },
            'columns'      => [
                // status
                [
                    "label"     => "",
                    "attribute" => "status",
                    "headerOptions" => [
                        "class" => "td--status"
                    ],
                    "contentOptions" => [
                        "class" => "td--status"
                    ],
                    "content"   => function ($model) {
                        /** @var $status Company */

                        $status = Company::STATUS_INVITED;
                        if ($contactPerson = $model->getContact()) {
                            /** @var $contactPerson \common\models\User */
                            if (isset($contactPerson->password_hash) && !empty($contactPerson->password_hash)) {
                                $status = Company::STATUS_ACTIVE;
                            }
                        }

                        if ($status === Company::STATUS_ACTIVE) {
                            $icon = "<span class='row-status fas fa-clipboard-check'></span>";
                        } else {
                            $icon = "<span class='row-status fas fa-clock'></span>";
                        }
						
						
                        return $icon;
                    }
                ],
                // firma/internet (name)
                [
                    "label"     => Yii::t('app', "Firma/Internet"),
                    "attribute" => "name",
                    "filter" => NULL,
                    "headerOptions" => [
                        "class" => "td--company"
                    ],
                    "contentOptions" => [
                        "class" => "td--company"
                    ],
                    "content"   => function ($model) {
                        return "<span class='company'>$model->name</span>"
                            . "<br /><span class='internet'>$model->url</span>";
                    },
                    "value" => function ($model) {
                        return $model->name;
                    }
                ],
                
                // branche
                [
                    'label'          => Yii::t('app', 'Branche'),
                    'attribute'      => 'industry_id',
                    "headerOptions" => [
                        "class" => "td--branch"
                    ],
                    "contentOptions" => [
                        "class" => "td--branch"
                    ],
                    "content" => function ($model) {
                        return Html::encode(ArrayHelper::getValue($model, 'industry.name'));
                    },
                    "value" => function ($model) {
                        return ArrayHelper::getValue($model, 'industry.name');
                    }
                ],
                
                // adresse
                [
                    "label"     => Yii::t('app', "Adresse"),
                    'attribute' => 'street',
                    "headerOptions" => [
                        "class" => "td--address"
                    ],
                    "contentOptions" => [
                        "class" => "td--address"
                    ],
                    "content" => function ($model) {
                        return "<span class='street'>$model->street $model->street_number</span>"
                            . "<br /><span class='city'>$model->zip_code $model->city</span>";
                    },
                    'value'     => function ($model) {
                        return $model->street;
                    }
                ],
                
                // phone
                [
                    "label"     => Yii::t('app', "Tel./Fax"),
                    "attribute" => "phone",
                    "headerOptions" => [
                        "class" => "td--phone"
                    ],
                    "contentOptions" => [
                            "class" => "td--phone"
                    ],
                    "content" => function ($model) {
                        return "<span class='tel'>T.: $model->phone</span>"
                            . "<br /><span class='fax'>F.: $model->fax</span>";
                    },
                    "value" => function ($model) {
                        return $model->phone;
                    }
                ],
                
                // ansprechpartner / E-Mail
                [
                    "label"     => Yii::t('app', "Ansprechpartner/E-Mail"),
                    "attribute" => "email",
                    "headerOptions" => [
                        "class" => "td--mail"
                    ],
                    "contentOptions" => [
                        "class" => "td--mail"
                    ],
                    "content"   => function ($model) {
                        /** @var $model \common\models\Company */
                        if ($contactPerson = $model->getContact()) {
                            /** @var $contactPerson \common\models\User */
                            return
                                $contactPerson->getDecryptedFirstname().' '.
                                $contactPerson->getDecryptedLastname().'<br />'.
                                $contactPerson->getDecryptedEmail()
                            ;
                        }
                        return '';
                    },
                    "value" => function ($model) {
                        /** @var $model \common\models\Company */
                        if ($contactPerson = $model->getContact()) {
                            /** @var $contactPerson \common\models\User */
                            return $contactPerson->getDecryptedEmail();
                        }
                        return '';
                    }
                ],
                
                // action buttons
                [
                    'class'    => 'yii\grid\ActionColumn',
                    "contentOptions" => function ($model) {
                        $class = "td--actions";
    
                        if (Yii::$app->user->can('viewCompany')) {
                            $class .= " can-view";
                        }
    
                        if (Yii::$app->user->can('deleteCompany')) {
                            $class .= ' can-delete';
                        }
    
                        return [
                            'class' => $class
                        ];
                    },
                    'template' => '{sendInvitation} {customerView} {update} {delete} {mobileIcon}',
                    'headerOptions' => [
                        'class' => 'td--actions'
                    ],
                    'buttons'  => [
                        'sendInvitation' => function ($url, Company $model, $key) {
                            if ($contactPerson = $model->getContact()) {
                                if (empty($contactPerson->password_hash)) {
                                    return Html::a(
                                        '<span class="fas fa-share-square"></span>',
                                        [ 'users/send-invitation', 'id' => $contactPerson->id ],
                                        [
                                            'class' => 'row-action',
                                            'title' => Yii::t('app', 'Einladung erneut senden'),
                                            'aria-label' => Yii::t('app', 'Einladung erneut senden'),
                                            'role' => 'button',
                                            'data' => [
                                                'pjax' => 0,
                                                'tooltip' => 'tooltip'
                                            ]
                                        ]
                                    );
                                }
                            }
                            return '';
                        },
                        'mobileIcon' => function () {
                            return '<a class="responsive-status" role="button">'
                                . '<span class="mobile-status fas fa-ellipsis-v" aria-hidden="true"></span></a>';
                        },
                        'customerView' => function ($url, $model, $key) {
                            if (Yii::$app->user->can('changeIdentity')) {
                                $title = Yii::t('app', 'Kundenansicht');

                                return Html::a(
                                    '<span class="fas fa-list-ol"></span>',
                                    [ 'questionnaires/customer-view', 'companyId' => $model->id],
                                    [
                                        'class' => 'row-action',
                                        'title' => $title,
                                        'aria-label' => $title,
                                        'role' => 'button',
                                        'data' => [
                                            'pjax' => 0,
                                            'tooltip' => 'tooltip',
                                        ]
                                    ]
                                );
                            }
                            return '';
                        },
                        'update' => function ($url, $model, $key) {
                            if (Yii::$app->user->can('updateCompany')) {
                                $title = Yii::t('app', 'Bearbeiten');

                                return Html::a(
                                    '<span class="fas fa-pencil-alt"></span>',
                                    null,
                                    [
                                        'class' => 'modalTable--update-data row-action',
                                        'title' => $title,
                                        'aria-label' => $title,
                                        'role' => 'button',
                                        'data' => [
                                            'pjax' => 0,
                                            'id-to-update' => $model->id,
                                            'url' => Url::to([ 'companies/get-company-model-for-modal' ]),
                                            'tooltip' => 'tooltip',
                                        ]
                                    ]
                                );
                            }
                            return '';
                        },
                        'delete' => function ($url, $model, $key) {
                            if (Yii::$app->user->can('deleteCompany')) {
                                $title = Yii::t('app', 'Löschen');
    
                                $confirm = Yii::t(
                                    'company',
                                    'Unternehmen <b>{0}</b> wirklich löschen?',
                                    [ $model->name ]
                                );
                                
                                return Html::a(
                                    '<span class="fas fa-trash"></span>',
                                    null,
                                    [
                                        'class' => 'row-action',
                                        'title' => $title,
                                        'aria-label' => $title,
                                        'role'  => 'button',
                                        'data'  => [
                                            'pjax' => 0,
                                            'url' => Url::to([ 'companies/delete' ]),
                                            'toggle' => 'modal',
                                            'target' => '#deleteModal',
                                            'label' => $title,
                                            'content' => $confirm,
                                            'delete-class' => 'modalTable--delete-data',
                                            'tooltip' => 'tooltip',
                                            'id-to-delete' => $model->id,
                                        ]
                                    ]
                                );
                            }
                            return '';
                        },
                    ]
                ],
            ]
        ]);
        Pjax::end();
    } catch (Exception $exception) {
        Yii::error($exception->getMessage());
    }
    ?>
    
</section>

<?php
/************************/
/* create company Modal */
/************************/
$formVariables = [
    'model' => $companyModel,
    'action' => '/companies/create',
    'industries' => $industries,
    'departments' => $departments,
    'contactPerson' => $contactPerson,
    'companyFormSave' => Yii::t('app', "Unternehmen anlegen")
];

$createContent =  $this->render('_form', $formVariables);

echo $this->render('/layouts/_modal', [
    "modalId"    => "modal-company--create",
    "modalLabel" => Yii::t('app', "Neues Unternehmen anlegen"),
    "modalClass" => "modal-modalTable--ajax modalTable-create",
    "showLogo" => true,
    "modalContent" => $createContent
]); ?>

<?php
/************************/
/* update company Modal */
/************************/
$formVariables = [
    'model' => $companyModel,
    'action' => '/companies/update',
    'industries' => $industries,
    'departments' => $departments,
    'contactPerson' => $contactPerson,
    'companyFormSave' => Yii::t('app', "Unternehmen bearbeiten!")
];

$updateContent =  $this->render('_form', $formVariables);

echo $this->render('/layouts/_modal', [
    "modalId"    => "modal-company--update",
    "modalLabel" => Yii::t('app', "Unternehmen bearbeiten"),
    "modalClass" => "modal-modalTable--ajax modalTable-update",
    "showLogo" => true,
    "modalContent" => $updateContent
]); ?>