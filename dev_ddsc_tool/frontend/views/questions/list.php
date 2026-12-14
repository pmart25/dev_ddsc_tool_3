<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use common\models\User;
use yii\widgets\ActiveForm;
use frontend\assets\ModalTablesAsset;
use common\models\Question;
use yii\helpers\Url;
use frontend\assets\QuestionnairesBackendAsset;
use frontend\models\SourceMessage;

/* @var $this yii\web\View */
/* @var $questionnaire \common\models\Questionnaire */
/* @var $questions \common\models\Question[] */

QuestionnairesBackendAsset::register($this);
ModalTablesAsset::register($this);

$this->title = Yii::t('app', 'Fragen');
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
            <?= Html::button(Yii::t('app', 'Frage hinzufügen'), [
                'id' => 'add-question-button',
                'class' => 'btn',
                'data-toggle' => 'modal',
                'data-target' => '#questionModal',
                'data-questionnaire-id' => 0
            ]); ?>
        </div><!-- .question-add-row -->
	<?php endif; ?>
	
	<?php if (Yii::$app->user->can('createQuestion')) : ?> &nbsp; &nbsp; &nbsp; 
            <?= Html::a(
                Yii::t('app', 'Kategorien'),
                Url::to(['questions/listcategories']),
                [
                    'class' => 'table-actions--button btn btn-success',
                    'title' => 'Fragen Kategorien',
 
                ]
            );
            ?>
        <?php endif; ?>
    </header>
    
    <div class="table-legend">
        <span>
            <span class='status--active fas fa-clipboard-check'></span>
            <span class='text'><?= Yii::t('app', 'Aktiv'); ?></span>
        </span>
    </div>
        <?php

     //multilanguage support


     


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
            'rowOptions'   => function (Question $model, $key, $index, $grid) {
                    $class = 'status--active';
                return [
                    'class' => $class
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
                        /** @var $status Question */
                        
                        $status = $model->archived;
                        
                        if ($status === 1) {
                            $icon = "<span class='row-status status--invited fas fa-clipboard-check'></span>";
                        } else {
                            $icon = "<span class='row-status status--active fas fa-clipboard-check'></span>";
                        }
                        return $icon;
                    }
                ],
				// id
                [
                    'label'     => Yii::t('app', 'id'),
                    'attribute' => 'id',
                    'headerOptions' => [
                        'class' => 'td--email'
                    ],
                    'contentOptions' => [
                        'class' => 'td--email'
                    ],
                    'content' => function ($model) {
                    return $model->id;
                    },
                    'value'     => function ($model) {
                    return $model->id;
                    }
               ],
                // Question Title
                [
                    'label'     => Yii::t('app', 'Title'),
                    'attribute' => 'title',
                    'headerOptions' => [
                        'class' => 'td--email'
                    ],
                    'contentOptions' => [
                        'class' => 'td--email'
                    ],
                    'content' => function ($model) {
                        $translationCategoryTitle = SourceMessage::getTranslationCategory( $model->id, "question", "title" );
                        $model->title = Yii::t($translationCategoryTitle, $model->title);
                        return $model->title;
                    },
                    'value'     => function ($model) {
                        $translationCategoryTitle = SourceMessage::getTranslationCategory( $model->id, "question", "title" );
                        $model->title = Yii::t($translationCategoryTitle, $model->title);
                        return $model->title;
                    }
                ],
                
                // Kategorie (name)
                [
                    "label"     => Yii::t('app', "Kategorie"),
                    "attribute" => "category_id",
                    "headerOptions" => [
                        "class" => "td--company"
                    ],
                    "contentOptions" => [
                        "class" => "td--company"
                    ],
                    "content"   => function ($model) {
                        
                        return "<span class='internet'>".ArrayHelper::getValue($model, 'category.name')."</span>";
                    },
                    "value" => function ($model) {
                        $model->name = Yii::t('app_db', $model->name);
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
                            $title = Yii::t('app', 'Frage bearbeiten');
                            
                            // Edit button 
                            return Html::a(
                                "<span class='fas fa-pencil-alt'></span>",
                                null,
                                [
                                    'class' => 'modalTable--update-data row-action',
                                    'title' => $title,
                                    'aria-label' => $title,
                                    'role'  => 'button',
                                    'data'  => [
                                        'toggle'         => 'modal',
                                        'target'         => '#questionModal',
                                        'question-id'    => $model->id,
                                        'question-index' => 1,
                                        'tooltip'        => 'tooltip'
                                    ],
                                    'title' => Yii::t('app', 'Frage bearbeiten')
                                ]
                            ); // .question-card-edit
                        }
                        return '';
                        },
                        'delete' => function ($url, $model, $key) {
                       
                        if ($model->archived == 0)
                        {
                            if (Yii::$app->user->can('deleteQuestion')) {
                            // Edit button -->
                            return Html::a(
                                "<span class='fas fa-trash'></span>",
                                null,
                                [
                                    'class' => 'question-card-delete card-option',
                                    'role'  => 'button',
                                    'data'  => [
                                        'toggle' => 'modal',
                                        'target' => '#deleteModal',
                                        'question-id' => $model->id,
                                        'label' => Yii::t('app', 'Frage wirklich löschen?'),
                                        'content' => Yii::t('app', 'Die Frage <b>'
                                            . Html::encode(ArrayHelper::getValue($model, 'title'))
                                            . '</b> wirklich löschen?'),
                                        'delete-class' => 'question-card-delete',
                                        'tooltip' => 'tooltip'
                                    ],
                                    'title' => Yii::t('app', 'Frage löschen')
                                ]
                                ); // .question-card-delete -->
                            }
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

<?php if (Yii::$app->user->can("createQuestion")) : ?>
    <?php
    /******************/
    /* questionModal */
    /*****************/
    echo $this->render('/layouts/_modal', [
        "modalId"    => "questionModal",
        "modalLabel" => Yii::t("app", "Frage"),
        "modalClass" => "modal-questionnaires",
        "modalSize" => "modal-lg"
    ]); ?>
<?php endif; ?>
    