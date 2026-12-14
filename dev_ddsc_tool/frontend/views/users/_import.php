<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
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




$this->title = Yii::t('app', 'Import Users for Companies');
$this->params['breadcrumbs'][] = $this->title;
?>

<section id="company-index" class="site-table container">
    <div id="company-error-container" class="error-container"></div>
    
    <header class="table-actions--top">
        <h1><?php echo Html::encode($this->title); ?></h1>
    </header>


<div class="content-form">
	<div class="container">
        
    <div class="questionnaire-form">
	<?php $form = ActiveForm::begin(['options' =>[ 'id' => 'importUsersForm', 'action' => Url::current(), 'enctype' => 'multipart/form-data' ]]); ?>
	<?php
    $random = mt_rand();
    ?>
    <input type="hidden" name="random" class="modalTable-form--random" value="<?= $random ?>" />
    	<div class="form-group">
                <?= $this->render('/layouts/_dropdown', [
                    "label" => Yii::t('app', "Bitte Firma auswählen"),
                    "buttonText" => 'Unternehmen',
                    "form" => $form,
                    "attribute" => "id",
                    "model" => $companiesModel,
                    "items" => $companies
                ]); ?>
        </div><!-- .row -->
		<div class="form-group">
               <?= $form->field($model, 'name')->textInput()->label('Name') ?>
        </div><!-- .row -->
        
        <div class="form-group">
               <?= $form->field($model, 'email')->input('email') ?>
        </div><!-- .row -->
        
        <div class="form-group">
               <?= $form->field($model, 'file')->fileInput(['multiple' => true, 'accept' => 'xls,xlsx']) ?>
        </div><!-- .row -->
        
        <div class="form-group">
        <?= Html::submitButton('import users', ['class' => 'btn btn-save']) ?>
    	</div>
      
	<?php ActiveForm::end(); ?>
    </div>
	</div><!-- .container -->
</div><!-- .content-body -->


    <div class="row">
        <div style="color: red;">
            <?php 
            if (!empty($usersNotSaved)) {
                echo '<h2>Benutzer nicht gespeichert</h2>';
                foreach ($usersNotSaved as $NotSaved)
                    echo '<p>'.$NotSaved.'</p><br>';
                    
            }
            ?>
        </div>
    </div>
    
    <div class="row">
        <div style="color: green;">
            <?php 
            if (!empty($usersSaved)) {
                echo '<h2>Benutzer erfolgreich gespeichert</h2>';
                foreach ($usersSaved as $userSaved)
                    echo '<p>'.$userSaved.'</p><br>';
            }
            ?>
        </div>
    </div>

</div>

</section>
