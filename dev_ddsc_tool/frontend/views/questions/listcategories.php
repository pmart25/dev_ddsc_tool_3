<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use  common\models\gii\QuestionsCategories;
use yii\helpers\Url;
use frontend\assets\QuestionnairesBackendAsset;

/* @var $this yii\web\View */
/* @var $questionnaire \common\models\Questionnaire */
/* @var $questions \common\models\Question[] */

//ModalTablesAsset::register($this);
QuestionnairesBackendAsset::register($this);

$this->title = Yii::t('app', 'Fragen Kategorien');
$this->params['breadcrumbs'][] = $this->title;
?>
<section id="user-index" class="site-table container">
    <div id="user-error-container" class="error-container"></div>
    
    <header class="table-actions--top">
        <h1><?php echo Html::encode($this->title); ?></h1>

	<?php if (Yii::$app->user->can("createQuestion")) : ?>
        <!-- New question button -->
        <div class="question-add-row">
            <!-- New question button -->
            <?php
            echo Html::a(
                Yii::t('app', 'Kategorie hinzufügen'),
                null,
                [
                    'class' => 'table-actions--button btn btn-success',
                    'data' => [
                        "toggle" => "modal",
                        "target" => "#modal-question--create"
                    ]
                ]
            ); ?>
        </div><!-- .question-add-row -->
	<?php endif; ?>
    </header>
    <div class="table-legend">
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
            'rowOptions'   => function (QuestionsCategories $model, $key, $index, $grid) {
                    $class = 'status--active';
                return [
                    'class' => $class
                ];
            },
            'columns'      => [
                // Category Title
                [
                    'label'     => Yii::t('app', 'name'),
                    'attribute' => 'title',
                    'headerOptions' => [
                        'class' => 'td--email'
                    ],
                    'contentOptions' => [
                        'class' => 'td--email'
                    ],
                    'content' => function ($model) {
                        return $model->name;
                    },
                    'value'     => function ($model) {
                        return $model->name;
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
                    'template' => '{update} {delete}',
                    'headerOptions' => [
                        'class' => 'td--actions'
                    ],
                    'buttons'  => [

                        'update' => function ($url, $model, $key) {
                        if (Yii::$app->user->can('updateQuestion')) {
                            return Html::a(
                                "<span class='fas fa-pencil-alt'></span>",
                                [ 'questions/update-category', 'id' => $model->id ],
                                [
                                    'class' => 'row-action',
                                    'title' => Yii::t('app', 'Kategorie bearbeiten'),
                                    'aria-label' => Yii::t('app', 'Kategorie bearbeiten'),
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
                        'delete' => function ($url, $model, $key) {

                            if (Yii::$app->user->can('deleteQuestion')) {
                                $confirm = Yii::t(
                                    'category',
                                    'Kategorie <b>{0}</b> wirklich löschen?',
                                    [ $model->name ]
                                    );
                            // Edit button -->
                            return Html::a(
                                "<span class='fas fa-trash'></span>",
                                null,
                                [
                                    'class' => 'row-action category-card-delete',
                                    'role'  => 'button',
                                    'data'  => [
                                        'pjax' => 0,
                                        'url' => Url::to([ 'questions/delete-category', 'id' => $model->id ]),
                                        'toggle' => 'modal',
                                        'target' => '#deleteModal',
                                        'label' => 'Kategorie löschen',
                                        'content' => $confirm,
                                        'delete-class' => 'question-category-delete',
                                        'tooltip' => 'tooltip',
                                        'category-id' => $model->id,
                                    ],
                                    'title' => Yii::t('app', 'Kategorie löschen')
                                ]
                              ); // .question-card-delete -->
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
/* create Category Modal */
/************************/
$formVariables = [
    'model' => $searchModel,
    'action' => '/questions/create-category',
    'FormSave' => 'Kategorie speichern',
    'categoryId' => '',
    'categoryName' => ''
];

$createContent =  $this->render('_formCategory', $formVariables);

echo $this->render('/layouts/_modal', [
    "modalId"    => "modal-question--create",
    "modalLabel" => Yii::t('app', "Neue Kategorie anlegen"),
    "modalClass" => "modal-questionnaires",
    "showLogo" => false,
    "modalContent" => $createContent,
    "modalSize" => ""
]);

echo $this->render('/layouts/_modal', [
    "modalId"    => "question-category-update",
    "modalLabel" => Yii::t('app', "Kategorie bearbeiten"),
    "modalClass" => "modal-questionnaires",
    "showLogo" => false,
    "modalContent" => $createContent,
    "modalSize" => ""
]);
?>