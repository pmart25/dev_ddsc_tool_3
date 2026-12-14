<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use yii\widgets\ActiveForm;
use common\models\User;
use frontend\assets\ModalTablesAsset;
use common\modules\WflSimpleCryptography\behaviors\CryptographicKeyBehavior;
use common\modules\WflSimpleCryptography\WflSimpleCryptography;


/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $departments array */
/* @var User $userModel */

ModalTablesAsset::register($this);

$this->title = Yii::t('app', 'Mitarbeiter');
$this->params['breadcrumbs'][] = $this->title;
?>
<section id="user-index" class="site-table container">
    <div id="user-error-container" class="error-container"></div>
    
    <header class="table-actions--top">
        <h1><?php echo Html::encode($this->title); ?></h1>

		<?php if (Yii::$app->user->can('createUser')) : ?>
            <?= Html::a(
                Yii::t('app', 'Mitarbeiter importieren'),
                null,
                [
                    'class' => 'table-actions--button btn btn-success',
                    'data' => [
                        'toggle' => 'modal',
                        'target' => '#modal-userslist-import',
                        'id' => 'add-question-button'
                    ]
                ]
            );
            ?>
        <?php endif; ?>
        
        <?php if (Yii::$app->user->can('createUser')) : ?>
            <?= Html::a(
                Yii::t('app', 'Mitarbeiter einladen'),
                null,
                [
                    'class' => 'table-actions--button btn btn-success',
                    'data' => [
                        'toggle' => 'modal',
                        'target' => '#modal-users--invite'
                    ]
                ]
            );
            ?>
        <?php endif; ?>
    </header>


    <div class="table-legend">
        <span>
            <span class='status--invited fas fa-clock'></span>
            <span class='text'><?= Yii::t('app', 'Eingeladen'); ?></span>
        </span>

        <span>
            <span class='status--active fas fa-clipboard-check'></span>
            <span class='text'><?= Yii::t('app', 'Aktiv'); ?></span>
        </span>
        
        <span>
            <span class='status--invited fas fa-clipboard-check'></span>
            <span class='text'><?= Yii::t('app', 'InAktiv'); ?></span>
        </span>
    </div>
    
    
    
    <?php



    try {
        Pjax::begin([ 'id' => 'modalTable-pjax-container', 'timeout' => false]);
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
            'rowOptions'   => function ($model, $key, $index, $grid) {
                if ($model->status == 0) {
                    $class = 'status--invited';
                }elseif (isset($model->password_hash) && !empty($model->password_hash)) {
                    $class = 'status--active';
                } else {
                    $class = 'status--invited';
                }
                
                return [
                    'class' => $class
                ];
            },
            'columns'      => [
                // status
                [
                    'label'     => '',
                    'attribute' => 'status',
                    'headerOptions' => [
                        'class' => 'td--status'
                    ],
                    'contentOptions' => [
                        'class' => 'td--status'
                    ],
                    'content'   => function ($model) {
                        if (isset($model->password_hash) && !empty($model->password_hash)) {
                            $icon = '<span class="row-status fas fa-clipboard-check"></span>';
                        } else {
                            $icon = '<span class="row-status fas fa-clock"></span>';
                        }
                        
                        return $icon;
                    }
                ],
                

     
                // ----- start my edit ----- 


                // mitarbeiter (firstname)
                [
                    'label'          => Yii::t('app', 'Vorname'),
                    'attribute'      => 'firstname',
                    'headerOptions' => [
                        'class' => 'td--user'
                    ],
                    'contentOptions' => [
                        'class' => 'td--user'
                    ],
                    'content'        => function ($model) {
                        //$firstname = Html::encode($model->getDecryptedFirstname());
                        
                         //return $model->firstname;
                        return '<span class="fas fa-user-circle user-icon"></span>'. "<span class=\"text\">{$model->firstname}</span>";
                    },
                    'value'          => function ($model) {
                        return "{$model->getDecryptedFirstname()}";
                    }
                ],

                // mitarbeiter (lastname)
                [
                    'label'          => Yii::t('app', 'Nachname'),
                    'attribute'      => 'lastname',
                    'headerOptions' => [
                        'class' => 'td--user'
                    ],
                    'contentOptions' => [
                        'class' => 'td--user'
                    ],
                    'content'        => function ($model) {
                       
                        $lastname = Html::encode($model->getDecryptedLastname());
                        $lastname = $model->lastname;
                        return $lastname;
                        //return '<span class="fas fa-user-circle user-icon"></span>' . "<span class=\"text\"> {$lastname}</span>";
                    },
                    'value'          => function ($model) {
                        return "{$model->getDecryptedLastname()}";
                    }
                ],



                [
                    'label'     => Yii::t('app', 'E-Mail'),
                    'attribute' => 'email',
                    'headerOptions' => [
                        'class' => 'td--email'
                    ],
                    'contentOptions' => [
                        'class' => 'td--email'
                    ],
                    'value'     => function ($model) {
                        return Html::encode($model->email);
                    }
                ],
                
                // created_at
                [
                    'label'     => Yii::t('app', 'Angelegt am'),
                    'attribute' => 'created_at',
                    'headerOptions' => [
                        'class' => 'td--created_at'
                    ],
                    'contentOptions' => [
                        'class' => 'td--created_at'
                    ],
                    'value' => function ($model) {
                        return Html::encode($model->created_at);
                    }
                ],
                
                // position
                [
                    'label'     => Yii::t('app', 'Position'),
                    'attribute' => 'position',
                    'headerOptions' => [
                        'class' => 'td--position'
                    ],
                    'contentOptions' => [
                        'class' => 'td--position'
                    ],
                    'value'     => function ($model) {
                        return Html::encode($model->position);
                    }
                ],
                
                // rolle
                [
                    'label'     => Yii::t('app', 'Rolle'),
                    'attribute' => 'role',
                    'headerOptions' => [
                        'class' => 'td--role'
                    ],
                    'contentOptions' => [
                        'class' => 'td--role'
                    ],
                    'content'   => function ($model) {
                        return Html::encode(ArrayHelper::getValue($model->getFirstRole(), 'description'));
                    },
                    'value'     => function ($model) {
                        return ArrayHelper::getValue($model->getFirstRole(), 'name');
                    }
                ],
                
                // action buttons
                [
                    'class'    => 'yii\grid\ActionColumn',
                    'headerOptions' => [
                        'class' => 'td--actions'
                    ],
                    'contentOptions' => [
                        'class' => 'td--actions can-view'
                    ],
                    'template' => '{sendInvitation} {update} {deactivate} {delete} {mobileIcon} {assignCompanies}',
                    'buttons'  => [
                        'sendInvitation' => function ($url, User $model, $key) {
                        if (empty($model->password_hash) && $model->status !=0) {
                                return Html::a(
                                    '<span class="fas fa-share-square"></span>',
                                    [ 'users/send-invitation', 'id' => $model->id ],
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
                            return '';
                        },
                        'assignCompanies' => function ($url, User $model, $key) {
                        $roll = ArrayHelper::getValue($model->getFirstRole(), 'name');
                        if ($roll == 'restrictedadmin') {
                            return Html::a(
                                '<span class="fas fa-clipboard-list"></span>',
                                [ 'companies/assign', 'id' => $model->id ],
                                [
                                    'class' => 'row-action',
                                    'title' => Yii::t('app', 'Unternehmen zuweisen'),
                                    'aria-label' => Yii::t('app', 'Unternehmen zuweisen'),
                                    'role' => 'button',
                                    'data' => [
                                        'pjax' => 0,
                                        'tooltip' => 'tooltip'
                                    ]
                                ]
                                );
                        }
                        return '';
                        },
                        'mobileIcon' => function () {
                            return '<a class="responsive-status" role="button">'
                                . '<span class="mobile-status fas fa-ellipsis-v" aria-hidden="true"></span></a>';
                        },
                        'update' => function ($url, $model, $key) {
                        if (Yii::$app->user->can('updateUser')) {
                                $title = Yii::t('app', 'Bearbeiten');

                                return Html::a(
                                    '<span class="fas fa-pencil-alt"></span>',
                                    null,
                                    [
                                        'class' => 'row-action modalTable--update-data',
                                        'title' => $title,
                                        'role' => 'button',
                                        'aria-label' => $title,
                                        'data-pjax' => '0',
                                        'data-id-to-update' => $model->id,
                                        'data-url' => '/users/get-user-model-for-modal'
                                    ]
                                );
                            }
                            return '';
                        },
                        'delete' => function ($url, $model, $key) {
                            if (Yii::$app->user->can('deleteUser') && $model->status === User::STATUS_DELETED) {
                                $title = Yii::t('app', 'Löschen');
                                $confirm = Yii::t(
                                    'app',
                                    'Mitarbeiter <b>{0}</b> wirklich löschen?<br>
                                 <b>ACHTUNG:</b> Wenn Sie den Mitarbeiter löschen, gehen auch alle seine Antworten verloren. Wollen Sie das wirklich?
                                 ',
                                    [Html::encode("{$model->getDecryptedFirstname()} {$model->getDecryptedLastname()}")]
                                    );

                                return Html::a(
                                    '<span class="fas fa-trash-alt"></span>',
                                    null,
                                    [
                                        'class' => 'row-action',
                                        'title' => $title,
                                        'role'  => 'button',
                                        'aria-label' => $title,
                                        'data'  => [
                                            'pjax' => 0,
                                            'url' => '/users/delete',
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
                        'deactivate' => function ($url, $model, $key) {
                            if (!Yii::$app->user->can('deleteUser'))
                            {
                                return '';
                            }

                            if ($model->status === User::STATUS_ACTIVE)
                            {
                                $title = Yii::t('app', 'Deaktivieren');
                                $confirm = Yii::t(
                                    'app',
                                    'Möchten Sie den Mitarbeiter <b>{0}</b> deaktivieren?<br>
                                     <b>ACHTUNG:</b> Wenn Sie den Mitarbeiter deaktivieren,
                                    kann sich dieser nicht mehr einloggen. Die bisher gegebenen
                                    Antworten gehen nicht verloren. Wollen Sie das wirklich?
                                     ',
                                    [Html::encode("{$model->getDecryptedFirstname()} {$model->getDecryptedLastname()}")]
                                );

                                return Html::a(
                                    '<span class="fas fa-trash"></span>',
                                    null,
                                    [
                                        'class' => 'row-action',
                                        'title' => $title,
                                        'role'  => 'button',
                                        'aria-label' => $title,
                                        'data'  => [
                                            'pjax' => 0,
                                            'url' => '/users/delete',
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

                            $title = Yii::t('app', 'Reaktivieren');
                            $confirm = Yii::t(
                                'app',
                                'Möchten Sie den Mitarbeiter <b>{0}</b> reaktivieren?<br>
                                     <b>ACHTUNG:</b> Wenn Sie den Mitarbeiter reaktivieren,
                                    kann sich dieser wieder einloggen. Wollen Sie das wirklich?
                                ',
                                [Html::encode("{$model->getDecryptedFirstname()} {$model->getDecryptedLastname()}")]
                            );

                            return Html::a(
                                '<span class="fas fa-undo-alt"></span>',
                                null,
                                [
                                    'class' => 'row-action',
                                    'title' => $title,
                                    'role' => 'button',
                                    'aria-label' => $title,
                                    'data' => [
                                        'pjax' => 0,
                                        'url' => '/users/reactivate',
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
/*********************/
/* create User Modal */
/*********************/
$formVariables = [
    'model' => $userModel,
    'action' => '/users/create',
    'departments' => $departments,
    'moderatorsNewsletter' => $moderatorsNewsletter,
    'userFormSave' => Yii::t('app', "Mitarbeiter anlegen")
];

if (isset($assignableRoles)) {
    $formVariables['assignableRoles'] = $assignableRoles;
}

$createContent =  $this->render('_form', $formVariables);

echo $this->render('/layouts/_modal', [
    "modalId"    => "modal-users--create",
    "modalLabel" => Yii::t('app', "Neuen Mitarbeiter anlegen"),
    "modalClass" => "modal-modalTable--ajax modalTable-create",
    "showLogo" => true,
    "modalContent" => $createContent
]); ?>

<?php
/*********************/
/* update User Modal */
/*********************/
$formVariables = [
    'model' => $userModel,
    'action' => '/users/update',
    'departments' => $departments,
    'moderatorsNewsletter' => $moderatorsNewsletter,
    'userFormSave' => Yii::t('app', "Änderungen speichern")
];

if (isset($assignableRoles)) {
    $formVariables['assignableRoles'] = $assignableRoles;
}

$updateContent =  $this->render('_form', $formVariables);

echo $this->render('/layouts/_modal', [
    "modalId"    => 'modal-users--update',
    'modalLabel' => Yii::t('app', 'Mitarbeiter bearbeiten'),
    'modalClass' => 'modal-modalTable--ajax modalTable-update',
    'showLogo' => true,
    'modalContent' => $updateContent
]); ?>

<?php
/*********************/
/* invite User Modal */
/*********************/
$userModel->scenario = User::SCENARIO_INVITE;

$formVariables = [
    'model' => $userModel,
    'action' => '/users/invite',
    'departments' => $departments,
    'moderatorsNewsletter' => $moderatorsNewsletter,
    'userFormSave' => Yii::t('app', 'Mitarbeiter einladen')
];

if (isset($assignableRoles)) {
    $formVariables['assignableRoles'] = $assignableRoles;
}

$inviteContent =  $this->render('_form', $formVariables);

echo $this->render('/layouts/_modal', [
    'modalId'    => 'modal-users--invite',
    'modalLabel' => Yii::t('app', 'Neuen Mitarbeiter einladen'),
    'modalClass' => 'modal-modalTable--ajax',
    'showLogo' => true,
    'modalContent' => $inviteContent
]); ?>
 
<?php
/*********************/
/* users import file from Moderator for Email to Admin*/
/*********************/

$importFormVariables = [
    'action' => '/users/import-file-email',
    'helpFormSave' => Yii::t('app', "senden"),
    'modelFile' => $modelFile,
];

$fileUser =  $this->render('/users/_userlistForm', $importFormVariables);

echo $this->render('/layouts/_modal', [
    "modalId"    => "modal-userslist-import",
    "modalLabel" => Yii::t("app", "Sie möchten Mitarbeiter importieren?"),
    "showLogo" => true,
    "modalContent" => $fileUser,
    "modalClass" => "modal-questionnaires",
    "modalSize" => ""
]); ?>
