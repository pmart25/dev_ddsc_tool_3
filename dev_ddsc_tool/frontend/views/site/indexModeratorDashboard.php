<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
use common\models\Questionnaire;
use yii\grid\GridView;
/* @var $this yii\web\View */

$this->title = Yii::t('app', 'Willkommen beim Dashboard der DDSC!');
?>
<style>


.widget-dashboard{
        padding: 9px;
    }
.dashboard-box{
        background-color: #f4f4f4;
        border-radius: 15px;
        padding: 15px;
        width: 48%;
        max-width: 570px;
        height: 300px;
        display: inline-flex;
        margin: 7px;
        margin-block: 7px;
}

.dashboard-content{
        position: absolute;
        margin: 40px;
     
}


@media only screen and (max-width: 992px) {

    .dashboard-box{
        width: 94%;
    }
}

</style>
<div class="container">
    <div class="col-md-12">
    <div class="widget-dashboard"  >  
        <div class="dashboard-box" >
        <h2>Bearbeitungsstatus</h2>
            <div class="dashboard-content" >
                <p>Aktionen</p>
                <p>Aktionen</p>
                
            </div><!-- .dashboard-content -->
        </div><!-- .dashboard-box -->
        <div class="dashboard-box" >
        <h2>Neuigkeiten und Rundmails</h2>
            <div class="dashboard-content" >
                
                <?php 
                  foreach ($blogArticles as $blogArticle):
                 ?>
                <p>id: <?php echo $blogArticle->id;  ?> - <?php echo $blogArticle->title;  ?></p>
                <p><?php echo $blogArticle->article;  ?> - <a href="../blog/<?php echo $blogArticle->id; ?>"> [Artikel]</a></p>
                <?php 
                  endforeach
                 ?>
            </div><!-- .dashboard-content -->
        </div><!-- .dashboard-box -->
        <div class="dashboard-box"  >
        <h2>Aktionen</h2>
            <div class="dashboard-content" >
                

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
                        /* @var $model \common\models\Questionnaire */
                        $classes = [];

                        
                        if (Yii::$app->session->get('companyId')) {
                            
                            switch ($model->dataBreachStatus()) :
                                case Questionnaire::STATUS_OUTSTANDING:
                                    $classes[] = "status--outstanding";
                                    
                                    break;
                                case Questionnaire::STATUS_IN_WORK:
                                  
                                    $classes[] = "status--in-work";
                                    break;
                                case Questionnaire::STATUS_FINISHED:
                              
                                    $classes[] = "status--finished";
                                    break;
                            endswitch;
                        } else {
                            switch ($model->getStatus()) :
                                case Questionnaire::PUB_STATUS_DRAFT:
                                    $classes[] = "status--in-work";
                                    break;
                                case Questionnaire::PUB_STATUS_PUBLISHED:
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
                            'content' => [ Yii::$app->questionnairesTable, 'dataBreachStatusFormat' ]
                        ],
                
                        // Title
                        [
                            'label' => Yii::t('app', 'Datenschutzverletzungen'),
                            'attribute' => 'title',
                            'headerOptions' => [
                                'class' => 'td--questionnaire'
                            ],
                            'contentOptions' => [
                                'class' => 'td--questionnaire'
                            ],
                            'content' => (Yii::$app->session->get('companyId')) ?
                                [ Yii::$app->questionnairesTable, 'contentTitle' ] :
                                [ Yii::$app->questionnairesTable, 'contentTitleUpdate' ]
                        ],

                        // Company
                        [
                            'visible' => (!Yii::$app->session->get('companyId')),
                            'label' => Yii::t('app', 'Unternehmen'),
                            'attribute' => 'companyName',
                            'value' => 'companies.name',
                            'headerOptions' => [
                                'class' => 'td--company'
                            ],
                            'contentOptions' => [
                                'class' => 'td--company'
                            ],
                            'content' => [ Yii::$app->questionnairesTable, 'contentCompany' ]
                        ],
                
                        //  time of occurrence
                        [
                            'visible' => Yii::$app->session->get('companyId'),
                            'label' => Yii::t('app', 'Feststellungzeitpunkt'),
                            'headerOptions' => [
                                'class' => 'td--assignedAt'
                            ],
                            'contentOptions' => [
                                'class' => 'td--assignedAt'
                            ],
                            'content' => [ Yii::$app->questionnairesTable, 'dataBreachAtFormat' ],
                        ],
                
                        // Updated
                        [
                            'label' => Yii::t('app', 'Aktualisiert'),
                            'headerOptions' => [
                                'class' => 'td--updatedAt'
                            ],
                            'contentOptions' => [
                                'class' => 'td--updatedAt'
                            ],
                            'content' =>   [ Yii::$app->questionnairesTable , 'dataBreachLastChangeFormat' ]
                        ],
                
                        // Due to
                        [
                            'visible' => Yii::$app->session->get('companyId'),
                            'label' => Yii::t('app', 'Fristablauf'),
                            'headerOptions' => [
                                'class' => 'td--due'
                            ],
                            'contentOptions' => [
                                'class' => 'td--due'
                            ],
                            'content' => [ Yii::$app->questionnairesTable, 'dataBreachDueDateFormat' ]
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
                                
                                if (Yii::$app->user->can('createQuestionnaire')) {
                                    $class .= " can-copy";
                                }
                        
                                if (Yii::$app->user->can('deleteQuestionnaire')) {
                                    $class .= " can-delete";
                                }
                        
                                return [
                                    "class" => $class
                                ];
                            },
                            'template' => '{protocol} {download} {update} {updateadmin} {duplicate} {delete} {expandMobileIcon}',
                            'buttons' => [
                                'protocol' => [ Yii::$app->questionnairesTable, 'buttonProtocol' ],
                                'download' => [ Yii::$app->questionnairesTable, 'buttonDownload' ],
                                'update' => [ Yii::$app->questionnairesTable, 'buttonUpdate' ],
								'updateadmin' => [ Yii::$app->questionnairesTable, 'buttonUpdateadmin' ],
                                'duplicate' => [ Yii::$app->questionnairesTable, 'buttonDuplicate' ],
                                'delete' => [ Yii::$app->questionnairesTable, 'buttonDelete' ],
                                'expandMobileIcon' => [ Yii::$app->questionnairesTable, 'buttonExpandMobileIcon' ]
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
</section><!-- .questionnaire-index -->

                <p><a href="/questionnaires/from-template?tid=892">Neue Datenschutzverletzung melden</a></p>
                <p><a class="questionnaire-template-create" href="#" title="Fragebogen aus Vorlage erstellen" role="button" aria-label="Fragebogen aus Vorlage erstellen" data-pjax="0" data-form-target="/questionnaires/from-template?tid=892" data-toggle="modal" data-target="#modal-create--questionnaire--from-template">Neue Datenschutzverletzung Melden PJAX</a></p>
                <?php


                 //Dataverletzung questionnaire Id is 892

                 $questionnaire = Questionnaire::find()->where([ 'id' => '892'])->one();


                 $contentForm =   $this->render('createFromTemplate', [
                    'questionnaireModel' => $questionnaire
                ]);

                


                /********************************************/
                /* create questionnaire from template modal */
                /********************************************/
                echo $this->render('/layouts/_modal', [
                    'modalId' => 'modal-create--questionnaire--from-template',
                    'modalLabel' => Yii::t('app', 'Datenerfassung aus Vorlage'),
                    'modalClass' => 'modal-modalTable--ajax modalTable-update',
                    'showLogo' => false,
                    'modalContent' => $contentForm,
                    'modalSize' => null
                ]); ?>
           
                <p><a href="../dataprotection/index">Neue Betroffenenanfrage dokumentieren</a></p>
                <p><a href="../dataprotection/index">Neue Beschwerde dokumentieren</a></p>
                
            </div><!-- .dashboard-content -->
        </div><!-- .dashboard-box -->
        <div class="dashboard-box" >
        <h2>Übersichten</h2>
            <div class="dashboard-content" >
                <ul>
                <li>Aktionen</li>
                <li>Aktionen</li>
                </ul>
            </div><!-- .dashboard-content -->
        </div><!-- .dashboard-box -->
    </div><!-- .widget-dashboard -->
    </div><!-- .col-md-12 -->
</div><!-- .container -->
<?php if (Yii::$app->user->can("finishQuestionnaire")) : ?>
    <?php
    $formVariables = [
        'action' => '/companies/finish',
        'finishFormSave' => Yii::t('app', "Bescheid geben"),
        'finishFormabort' => Yii::t('app', "Noch nicht"),
        'questionnaireModel' => $QFmodel,
    ];
    
    $helpUser =  $this->render('/companies/_finishForm', $formVariables);
    
    /******************/
    /* questionModal */
    /*****************/
    echo $this->render('/layouts/_modal', [
        "modalId"    => "finishModal",
        "modalLabel" => Yii::t("app", "Erfassung abschließen"),
        "showLogo" => true,
        "modalContent" => $helpUser,
        "modalClass" => "modal-questionnaires",
        "modalSize" => ""
    ]); ?>
 <?php endif; ?>

 <?php
/*********************/
/* users import file from Moderator for Email to Admin*/
/*********************/

$importFormVariables = [
    'action' => '/companies/upload-pdf',
    'helpFormSave' => Yii::t('app', "hochladen"),
    'modelFile' => $modelFile,
];

$fileUser =  $this->render('/companies/_userUploadPdf', $importFormVariables);

echo $this->render('/layouts/_modal', [
    "modalId"    => "modal-companyPdf-upload",
    "modalLabel" => Yii::t('app', 'AV-Vertrag hochladen'),
    "showLogo" => true,
    "modalContent" => $fileUser,
    "modalClass" => "modal-questionnaires",
    "modalSize" => ""
]); ?>


<style>
.upload-pdf{
	color: #FFF !important;
	font-size: 0.85rem;
	/*padding: 0.10rem 3.670rem 0.10rem 1.875rem !important;*/
	text-align: inherit;
	box-shadow: none !important;
}
.download-pdf{
	font-size: 0.85rem;
	padding: 0.72rem 0.875rem  !important;
	box-shadow: none !important;
}
.upload-check{
	font-size: 22px;
	position: absolute;
	margin: -2px 0px 0px 6px;
}
</style>
