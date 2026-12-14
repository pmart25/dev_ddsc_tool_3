<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;use yii\widgets\Pjax;
use frontend\assets\ModalTablesAsset;
use common\models\Question;

/* @var $this yii\web\View */
/* @var $questionnaire \common\models\Questionnaire */
/* @var $questions \common\models\Question[] */

ModalTablesAsset::register($this);

$this->title = Yii::t('app', 'Fragen');
$this->params['breadcrumbs'][] = $questionnaireModel->title;

?>
<section id="user-index" class="site-table container">
    <div id="user-error-container" class="error-container"></div>
    

    <?php

  

    ?>
     <?= Html::beginForm(['questions/assign/'.$questionnaireModel->id], 'post'); ?>
    
    <header class="table-actions--top">
        <div style="flex: 1 0 auto; margin-bottom: 16px;">
            <h1><?php echo Html::encode($questionnaireModel->title); ?></h1>
            <a href="<?= Url::to(['questionnaires/update', 'id' => $questionnaireModel->id ]) ?>">‹ Zurück zum Fragebogen</a>
        </div>

	<?php if (Yii::$app->user->can("createQuestion")) : ?>
        <!-- New question button -->
        <?= Html::submitButton(Yii::t('app', 'Frage hinzufügen'), ['class' => 'btn btn-success']); ?>
        <!-- .question-add-row -->
	<?php endif; ?>

    </header>
    
    <div class="table-legend">
        <span>
            <span class='status--active fas fa-clipboard-check'></span>
            <span class='text'><?= Yii::t('app', 'Aktiv'); ?></span>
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
                        return $model->title;
                    },
                    'value'     => function ($model) {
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
                        "class" => "td--company",
                    ],
                    "filterInputOptions" => [
                        "class" => "form-control",
                        "autocomplete" => "one-time-code",
                    ],
                    "content"   => function ($model) {
                        return "<span class='internet'>".ArrayHelper::getValue($model, 'category.name')."</span>";
                    },
                    "value" => function ($model) {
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
                    'template' => '{addQuestions}',
                    'headerOptions' => [
                        'class' => 'td--actions'
                    ],
                    'buttons'  => [
                        'addQuestions' => function ($url, $model, $key){
                          
                            return '<input type="checkbox" id="questionslist" name="questionslist[]" value="'.$model->id.'">';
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
