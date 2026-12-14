<?php

declare(strict_types=1);

use common\models\Document;
use common\models\Company;
use common\models\DocumentForm;
use common\models\Folder;
use yii\data\ArrayDataProvider;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;
use common\models\Elearning;
use common\models\ElearningQuestion;
use yii\bootstrap\Dropdown;
use common\models\User;
use yii\widgets\ActiveForm;
use yii\widgets\ActiveField;
use common\models\ElearningStatistics;
/* @var $companies Company[] */


/* @var $this View */
/* @var $currentFolder Folder */
/* @var $dataProvider ArrayDataProvider */

$this->title = $currentFolder->name;

//documents view of Admin

$columns = [
    [
        'content' => static fn($model) => Html::tag('span', '', ['class' => $model->icon, 'title' => $model instanceof Document ? $model->getHoverTitle() : null]),
        'options' => ['style' => 'width: 2rem;'],
        
    ],
    [
        'content' => static fn($model) => $model instanceof Document ? Html::a($model->name, Url::to(['documents/view', 'id' => $model->id])) : Html::a($model->name, Url::to(['documents/index', 'id' => $model->id])),
    ],
];

if (Yii::$app->user->can('superadmin') || Yii::$app->user->can('admin'))
{
    $columns[] = [
        'content' => static fn($model) => Html::tag('code', $model->id),
        'options' => ['style' => 'width: 5rem;'],
        
    ];

    $columns[] = [
        'value' => static fn($model) => $model instanceof Document ? Yii::$app->formatter->asDate($model->modified_at, 'dd.MM.Y HH:mm') : '',
        'options' => ['style' => 'width: 10.25rem;'],
    ];

    $columns[] = [
        'content' => static function ($model) {
            $actions = [
                Html::a('<span class="px-2 fas fa-pencil-alt" />', Url::to([$model instanceof Document ? 'documents/update' : 'folders/update', 'id' => $model->id])),
            ];

            if ($model instanceof Document)
            {
                $dependencies = $model->getQuestions()->count();

                $actions[] = Html::a(
                    '<span class="px-2 fas fa-trash" />',
                    Url::to(['documents/delete', 'id' => $model->id]),
                    ['onclick' => "return confirm('Möchten Sie das Element wirklich löschen? Es ist aktuell mit " . $dependencies . " Frage(n) verknüpft.')"]
                );
            }
            elseif (!$model->getChildren()->count() && !$model->getDocuments()->count())
            {
                $actions[] = Html::a('<span class="px-2 fas fa-trash" />', Url::to(['folders/delete', 'id' => $model->id]),);
            }

            return implode($actions);
        },
        'options' => ['style' => 'width: 6rem;'],
    ];
}

?>

<header class="content-header">
    <div class="container">
        <div class="row">
            <div class="col-auto mr-auto">


            <?php

            // start Customer Area 
              
              $companyId = (int)Yii::$app->session->get('companyId');
              
              $isVisibleFolderCustomer = $companyId &&(($currentFolder->belongs_company_id != 0 ) || (!$currentFolder->parent_id));
              
        
              if($companyId && !$currentFolder->parent_id ) {
              $company = Company::findIdentity($companyId);
                echo "<h2>Stammverzeichnis - ".$company->name. "</h2> "; 
              } elseif ((Yii::$app->user->can('superadmin')) || (Yii::$app->user->can('admin')) && $isVisibleFolderCustomer  )  {
                echo "<h2>".$currentFolder->name."</h2>";
              } else {

              }
            ?>
            </div>
            
       
            <?php //if ((Yii::$app->user->can('superadmin') && $companyId) || (Yii::$app->user->can('admin') && $companyId && !$currentFolder->parent_id)): 
                
                if ((Yii::$app->user->can('superadmin')) || (Yii::$app->user->can('admin')) && $isVisibleFolderCustomer): 
                ?>
                <div class="col-auto">
                    <div class="form-group">
                        <?= Html::a(
                            '<span class="fas fa-folder-plus" />',
                            '#',
                            [
                                'class' => 'btn btn-success',
                                'data' => [
                                    'pjax' => '0',
                                    'toggle' => 'modal',
                                    'target' => '#modal-create-folder-company',
                                ],
                            ]
                        ) ?>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="form-group">
                        <?= Html::a(
                            '<span class="fas fa-upload" />',
                            Url::to(['documents/create']),
                            [
                                'class' => 'btn btn-success',
                                'data' => [
                                    'pjax' => '0',
                                    'toggle' => 'modal',
                                    'target' => '#modal-upload-company',
                                ],
                            ]
                        ) ?>
                    </div>
                </div>
            
        </div>
        <?php if ($currentFolder->parent_id): ?>
        <div class="row">
            <div class="col-auto mr-auto">
                <?= Html::a(Yii::t('app', 'Zu übergeordnetem Ordner wechseln'), Url::to(['documents/index', 'id' => $currentFolder->parent_id])) ?>
            </div>
        </div>
        <?php endif; ?>
        <?php endif; ?>

       
</header>

<div class="container">
        <?php 
            // if superadmin or admin and company view selected.
           
                 

            if ((Yii::$app->user->can('superadmin')) || (Yii::$app->user->can('admin')) && $isVisibleFolderCustomer):  ?>

            
        <?=  GridView::widget([
            'dataProvider' => $dataProviderFolderCompany,
            'showHeader'=> false,
            'summary'=> '',
            'tableOptions' => ['class' => 'table borderless'],
            'emptyText' => Yii::t('app', 'Dieser Ordner ist leer.'),
            'columns' => $columns,
            
            ])

            ?>
        <?php endif; ?>
    </div>
    <?php //endif;// end if superadmin or not admin
    
    // end of Customer Area
    
    ?>

    




<header class="content-header">
    <div class="container">
        <div class="row">
            <div class="col-auto mr-auto">
            <?php 
            //start General Area

            $isVisibleFolderGeneral = ($currentFolder->belongs_company_id == 0);  
            if ((Yii::$app->user->can('superadmin') || Yii::$app->user->can('admin')) && $isVisibleFolderGeneral): ?>
                <h2><?= Html::encode($currentFolder->name) ?></h2>
            <?php endif?>
            </div>
            <?php if ((Yii::$app->user->can('superadmin') || Yii::$app->user->can('admin')) && $isVisibleFolderGeneral): ?>
                <div class="col-auto">
                    <div class="form-group">
                        <?= Html::a(
                            '<span class="fas fa-folder-plus" />',
                            '#',
                            [
                                'class' => 'btn btn-success',
                                'data' => [
                                    'pjax' => '0',
                                    'toggle' => 'modal',
                                    'target' => '#modal-create-folder',
                                ],
                            ]
                        ) ?>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="form-group">
                        <?= Html::a(
                            '<span class="fas fa-upload" />',
                            Url::to(['documents/create']),
                            [
                                'class' => 'btn btn-success',
                                'data' => [
                                    'pjax' => '0',
                                    'toggle' => 'modal',
                                    'target' => '#modal-upload',
                                ],
                            ]
                        ) ?>
                    </div>
                </div>
            <?php 
               //else 
              else: ?>
                <!-- <div class="col-auto">
                    <div class="form-group">
                         <?= Html::a(
                            '<span class="fas fa-folder-plus" />',
                            '#',
                            [
                                'class' => 'btn btn-success',
                                'data' => [
                                    'pjax' => '0',
                                    'toggle' => 'modal',
                                    'target' => '#modal-create-folder-company',
                                ],
                            ]
                        ) ?> 
                    </div>
                </div>
                <div class="col-auto">
                    <div class="form-group">
                        <?= Html::a(
                            '<span class="fas fa-upload" />',
                            Url::to(['documents/create']),
                            [
                                'class' => 'btn btn-success',
                                'data' => [
                                    'pjax' => '0',
                                    'toggle' => 'modal',
                                    'target' => '#modal-upload-company',
                                ],
                            ]
                        ) ?>
                    </div>
                </div> -->
            
        
            <?php endif; ?>
        </div>
        <?php if ( $currentFolder->parent_id && $isVisibleFolderGeneral): ?>
        <div class="row">
            <div class="col-auto mr-auto">
                <?= Html::a(Yii::t('app', 'Zu übergeordnetem Ordner wechseln'), Url::to(['documents/index', 'id' => $currentFolder->parent_id])) ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

</header>


<?php 
    if ((Yii::$app->user->can('superadmin') || Yii::$app->user->can('admin')) && $isVisibleFolderGeneral ):  
      ?>
<div class="container">

  
    <?=  
    
        
         GridView::widget([
        'dataProvider' => $dataProvider,
        'showHeader'=> false,
        'summary'=> '',
        'tableOptions' => ['class' => 'table borderless'],
        'emptyText' => Yii::t('app', 'Dieser Ordner ist leer.'),
        'columns' => $columns,
    ]) ?>
</div>

    <?php endif;// end if superadmin or not admin
    
    // end of General Area
    
?>
</div>
<?php
if ( (Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId'))  && !$currentFolder->parent_id
   )  
{
 echo '<div class="container">';
 echo '<h2>Reports</h2>';

}
?>
<?php

  $items =  array();
  $arrUserIds = array();
  $items_object = array();
  foreach ($assignmentUsers as $key => $assignmentUser) {

    $users = User::findIdentity($assignmentUser->id);
    $userName = $users->getDecryptedFirstname(). ' '. $users->getDecryptedLastname();
    $items_object = [ 
                       'user_id' => $users['id'],
                       'label' =>$userName, 
                    ];
    $user_id = $users['id'];                
    $arrUserName = array($userName);
    array_push ($items, $userName );    
    array_push ($arrUserIds, $user_id );

   
  }
 
  foreach ($items as $key=> $item){
    
    $items[$arrUserIds[$key]]=$items[$key];
    unset($items[$key]);
  }



?>


<div class="row">
    <div class="col-auto mr-auto">
<?php 

if ( (Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId'))  && !$currentFolder->parent_id
   )
{

$form = ActiveForm::begin(

     ['action'=> ['report']],


); 

echo $form->field($model, 'user_id')->dropDownList($items,['prompt'=>Yii::t('documents_index', 'Auswählen...')])->label(false);

echo Html::submitButton(Yii::t("documents_index", "PDF-Report herunterladen"), ['class' => 'btn btn-primary']) ;

 }



?>



<?php
if ( (Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId')) && !$currentFolder->parent_id
)

{
$form = ActiveForm::end();
}
?>

</div></div>

</br>

<?php
if ( (Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId'))  && !$currentFolder->parent_id
)
{

 echo '<div class="row">';
 echo '<div class="col-auto mr-auto">'; 

//yearly report
  $items =  array();
  $arrUserIds = array();
  $items_object = array();



// generate years automaticly

for ($i=3; $i>=0; $i--){

   
    $date_int = date("Y")-$i;
    $date_string = strval($date_int);
    //array_push($items, $date_int);
    $items[$date_string] = $date_int;
 
}





}


$companyId =  intval(Yii::$app->session->get('companyId'));
$elearnings_by_company = [1];
$year_report = 0;


foreach ($elearnings_by_company as $key => $elearning_by_company ) { //start  $elearnings_by_user foreach  
    
$statistics = ElearningStatistics::findStatisticsByElearningIdAndCompanyIdAndYear( $elearning_by_company,  $year_report);

if (!Elearning::getElearningStatus($elearning_by_company) == true || !$statistics ) 
   {
        //echo "elearning not valid";   // the elearnings in statistics shall be all released if it has a statistic with a elearning id not released anymore will give a error 

    } 

}



?>
<?php


if ( (Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId'))  && !$currentFolder->parent_id
)

 {
 

 $form = ActiveForm::begin(['action'=> ['yearreport']],); 
echo $form->field($model, 'year_report')->dropDownList($items,['prompt'=>Yii::t('documents_index', 'Jahr Auswählen...')])->label(false);
echo Html::submitButton(Yii::t('documents_index', 'Jährlicher PDF-Report herunterladen'), ['class' => 'btn btn-primary']) ;
$form = ActiveForm::end();
}
?>
</div></div>

</br>

    
    

<?= $this->render(
   '/layouts/_modal',
    [
        'modalId' => 'modal-create-folder-company',
        'modalLabel' => Yii::t('app', 'Ordner erstellen für Unternehmen'),
        'modalClass' => 'modal-modalTable--ajax',
        'showLogo' => false,
        'modalContent' => $this->render('../folders/_formCompany', ['action' => Url::to(['folders/companyfolder', 'parent' => $currentFolder->id, 'companyId' => $companyId ]), 'folder' => new Folder()]),
        'modalSize' => null,
        'modalConfirmButtons' => false,
    ],
) ?>

<?= $this->render(
    '/layouts/_modal',
    [
        'modalId' => 'modal-upload-company',
        'modalLabel' => Yii::t('app', 'Datei hochladen für Unternehmen'),
        'modalClass' => 'modal-modalTable--ajax',
        'showLogo' => false,
        'modalContent' => $this->render('../documents/createfilecompany', ['folderId' => $currentFolder->id, 'companyId' => $companyId]),
        'modalSize' => null,
        'modalConfirmButtons' => false,
    ],
) ?>

<?= $this->render(
   '/layouts/_modal',
    [
        'modalId' => 'modal-create-folder',
        'modalLabel' => Yii::t('app', 'Ordner erstellen'),
        'modalClass' => 'modal-modalTable--ajax',
        'showLogo' => false,
        'modalContent' => $this->render('../folders/_form', ['action' => Url::to(['folders/create', 'parent' => $currentFolder->id]), 'folder' => new Folder()]),
        'modalSize' => null,
        'modalConfirmButtons' => false,
    ],
) ?>

<?= $this->render(
    '/layouts/_modal',
    [
        'modalId' => 'modal-upload',
        'modalLabel' => Yii::t('app', 'Datei hochladen'),
        'modalClass' => 'modal-modalTable--ajax',
        'showLogo' => false,
        'modalContent' => $this->render('../documents/create', ['folderId' => $currentFolder->id]),
        'modalSize' => null,
        'modalConfirmButtons' => false,
    ],
) ?>

