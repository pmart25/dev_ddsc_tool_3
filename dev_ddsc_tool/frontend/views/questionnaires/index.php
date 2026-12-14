<?php

use frontend\assets\QuestionnairesBackendAsset;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use yii\widgets\Pjax;
use common\models\Questionnaire;
use frontend\assets\QuestionnairesUserAsset;
use frontend\models\SourceMessage;


/* @var $this yii\web\View */
/* @var $dataProvider \yii\data\DataProviderInterface */
/* @var $searchModel \frontend\components\QuestionnairesTable */
/* @var $categoryModel \common\models\QuestionnaireCategory */

QuestionnairesUserAsset::register($this);

if (Yii::$app->user->can("updateQuestion") || Yii::$app->user->can("deleteQuestionnaire") || Yii::$app->user->can("restrictedadmin")) {
    QuestionnairesBackendAsset::register($this);
}



foreach ($dataProvider->getModels() as $questionnaireModel){

     $translationCategoryTitle = SourceMessage::getTranslationCategory( $questionnaireModel->id, "questionnaire", "title" );
     $translationCategoryIntroduction = SourceMessage::getTranslationCategory( $questionnaireModel->id, "questionnaire", "introduction" );

     $questionnaireModel->title =  Yii::t($translationCategoryTitle, $questionnaireModel->title);
     $questionnaireModel->introduction =  Yii::t($translationCategoryIntroduction, $questionnaireModel->introduction);

}



$this->title = Yii::t('app', 'Datenerfassung');

// Set category as title
if ($categoryModel !== null) {
    $this->title = $categoryModel->title;
}

$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_categoryNav'); ?>

<?= $this->render('_customerView'); ?>

<section id="questionnaire-index" class="questionnaire-container">
    <?= $this->render("_contentHeader", [
        "title" =>  Yii::t("app_db", $this->title),
        "buttonLabel" => "",
        "buttonClass" => "",
        "linkLabel" => (Yii::$app->user->can('createQuestionnaire')) ? Yii::t('app', 'Datenerfassung anlegen') : "",
        "linkUrl" => (Yii::$app->user->can('createQuestionnaire')) ? Url::to(['create']) : ""
    ]); ?>

   

    <div class="content-form">
        <div class="container">
            <div class="table-legend">
                <?php if (Yii::$app->session->get('companyId')) : ?>
                    <span>
                        <span class='status--outstanding fas fa-minus-square'></span>
                        <span class='text'><?= Yii::t('app', "Anstehend"); ?></span>
                    </span>

                    <span>
                        <span class='status--in-work fas fa-clock'></span>
                        <span class='text'><?= Yii::t('app', "In Bearbeitung"); ?></span>
                    </span>

                    <span>
                        <span class='status--finished fas fa-clipboard-check'></span>
                        <span class='text'><?= Yii::t('app', "Fertig"); ?></span>
                    </span>
                <?php else : ?>
                    <span>
                        <span class='status--in-work fas fa-clock'></span>
                        <span class='text'><?= Yii::t('app', "Entwurf"); ?></span>
                    </span>

                    <span>
                        <span class='status--finished fas fa-clipboard-check'></span>
                        <span class='text'><?= Yii::t('app', "Veröffentlicht"); ?></span>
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
                        /* @var $model \common\models\Questionnaire */
                        $classes = [];

                       
                        if (Yii::$app->session->get('companyId')) {
                            switch ($model->getStatus()) :
                                case Questionnaire::STATUS_OUTSTANDING:
                                    $classes[] = "status--outstanding";
                                    
                                    break;
                                case Questionnaire::STATUS_IN_WORK:
                                    $classes[] = "status--in-work";
                                    
                                    break;
                                case Questionnaire::STATUS_FINISHED:
                                    $classes[] = "status--finished";
                                    
                                    break;
                                case Questionnaire::STATUS_OUTSTANDING:
                                        $classes[] = "status--outstanding";
                                        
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
                            'content' => [ Yii::$app->questionnairesTable, 'contentStatus' ]
                           
                        ],

                        
                
                        // Title
                        [
                            'label' => Yii::t('app', 'Datenerfassung'),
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
                
                        // Assignee
                        [
                            'visible' => Yii::$app->session->get('companyId'),
                            'label' => Yii::t('app', 'Mitarbeiter'),
                            'headerOptions' => [
                                'class' => 'td--employee'
                            ],
                            'contentOptions' => [
                                'class' => 'td--employee'
                            ],
                            'content' => [ Yii::$app->questionnairesTable, 'contentAssignee' ]
                        ],
                
                        // Assigned date
                        [
                            'visible' => Yii::$app->session->get('companyId'),
                            'label' => Yii::t('app', 'Zugewiesen'),
                            'headerOptions' => [
                                'class' => 'td--assignedAt'
                            ],
                            'contentOptions' => [
                                'class' => 'td--assignedAt'
                            ],
                            'content' => [ Yii::$app->questionnairesTable, 'contentAssignedAt' ],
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
                            'content' => (Yii::$app->session->get('companyId')) ?
                                [ Yii::$app->questionnairesTable, 'contentLastAnswer' ] :
                                [ Yii::$app->questionnairesTable, 'contentLastChange' ]
                        ],
                
                        // Due to
                        [
                            'visible' => Yii::$app->session->get('companyId'),
                            'label' => Yii::t('app', 'Fällig'),
                            'headerOptions' => [
                                'class' => 'td--due'
                            ],
                            'contentOptions' => [
                                'class' => 'td--due'
                            ],
                            'content' => [ Yii::$app->questionnairesTable, 'contentDueDate' ]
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

<?php if (Yii::$app->user->can('assignQuestionnaire')) : ?>
    <?php
    /****************************/
    /* questionnaireAssignModal */
    /****************************/
    echo $this->render('/layouts/_modal', [
        'modalId'    => 'questionnaireAssignModal',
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

<?php if (Yii::$app->user->can('moderator') || Yii::$app->user->can('superadmin')) : ?>
    <?php
    /********************************************/
    /* create questionnaire from template modal */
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
<?php
/*********************/
/* users import file from Moderator for Email to Admin*/
/*********************/

$importFormVariables = [
    'action' => '/companies/upload-pdf',
    'helpFormSave' => Yii::t('app', "hochladen"),
    'modelFile' => $modelFile
];

$fileUser =  $this->render('/companies/_userUploadPdf', $importFormVariables);

echo $this->render('/layouts/_modal', [
    "modalId"    => "modal-companyPdf-upload",
    "modalLabel" => Yii::t("app", "AV-Vertrag hochladen"),
    "showLogo" => true,
    "modalContent" => $fileUser,
    "modalClass" => "modal-questionnaires",
    "modalSize" => ""
]); ?>
