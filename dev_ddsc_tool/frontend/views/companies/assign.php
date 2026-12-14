<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use common\models\Company;
use frontend\assets\ModalTablesAsset;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $departments array */
/* @var $contactPerson \common\models\User */

ModalTablesAsset::register($this);

$title = 'Unternehmen dem User "'.$userModel->getDecryptedFirstname().' '.$userModel->getDecryptedLastname().'" zuweisen';
$this->title = Yii::t('app', $title);
$this->params['breadcrumbs'][] = $this->title;
?>

<section id="company-index" class="site-table container">
    <div id="company-error-container" class="error-container"></div>
    
    <?= Html::beginForm(['companies/assign/'.$userModel->getId()], 'post'); ?>
    
    
    <header class="table-actions--top">
        <h1><?php echo Html::encode($this->title); ?></h1>
		
		<?php if (Yii::$app->user->can('assignCompany')) : ?>
        <?= Html::submitButton(Yii::t('app', 'Zuweisung speichern'), ['class' => 'btn btn-success']); ?>
        <?php endif; ?>
    </header>
    
    <div class="container"><!-- .container -->
    	<div class="row">
    	<div class="col-auto mr-auto"></div>
    		<div class="col-auto">
    			<a id="selectall" onclick="jsselectall()" href="javascript:void(0);">Select all</a>
    			/
    			<a id="selectallnone" onclick="jsselectallnone()" href="javascript:void(0);">None</a>
            </div>
        </div>
	</div><!-- .alle ausklappen container -->

    <div class="table-legend">
        <span>
            <span class='status--invited fas fa-clock'></span>
            <span class='text'><?= Yii::t("app", "Eingeladen"); ?></span>
        </span>

        <span>
            <span class='status--active fas fa-clipboard-check'></span>
            <span class='text'><?= Yii::t("app", "Aktiv"); ?></span>
        </span>
		
		<span>
            <span class='fas fa-clipboard-check'></span>
            <span class='text'><?= Yii::t("app", "Inaktiv"); ?></span>
        </span>
    </div>
    
    <?php
    try {
        Pjax::begin([ 'id' => 'modalTable-pjax-container', 'timeout' => false ]);
        
        if (!empty($companies)) {
            foreach ($companies as $company)
                echo '<input type="hidden" id="companies" name="companies[]" value="'.$company.'" >';
        }
        
        
        echo GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => [
                'class' => 'table table-wfl'
            ],
            'layout' => "{items}",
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

				if ($status == Company::STATUS_ACTIVE && $model->status == 1) {
                    $class = "";
                }
				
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
                    "headerOptions" => [
                        "class" => "td--company"
                    ],
                    "contentOptions" => [
                        "class" => "td--company"
                    ],
                    "content"   => function ($model) {
														
                    return "<span class='company'>$model->name</span>";
                    },
                    "value" => function ($model) {
                    return $model->name;
                    }
                ],
                    
                    
                // Branche
                [
                    "label"     => Yii::t('app', "Branche"),
                    "attribute" => "industry_id",
                    "headerOptions" => [
                        "class" => "td--phone"
                    ],
                    "contentOptions" => [
                        "class" => "td--phone"
                    ],
                    "content" => function ($model) {
                    return ArrayHelper::getValue($model, 'industry.name');
                    },
                    "value" => function ($model) {
                    return $model->industry_id;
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
                    'template' => '{customerView}',
                    'headerOptions' => [
                        'class' => 'td--actions'
                    ],
                    'buttons'  => [
                        'customerView' => function ($url, $model, $key) use ($userModel){
                            if (Yii::$app->user->can('changeIdentity')) {
                                
                                $userCompanies =  ArrayHelper::map(Company::getUsertoCompanies($userModel->getId()), 'company_id', 'created_at');
                                $checked = '';
                                if (array_key_exists($model->id, $userCompanies))
                                    $checked = 'checked';
                                
                                    return '<input type="checkbox" id="companies" name="companies[]" value="'.$model->id.'"  '.$checked.'>';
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
    
    <?= Html::endForm(); ?>
</section>

<script type="text/javascript">
    function jsselectall(){
    	$("input[type='checkbox']").prop("checked", true);
    }
    function jsselectallnone(){
    	$("input[type='checkbox']").prop("checked", false);
    }
</script>

