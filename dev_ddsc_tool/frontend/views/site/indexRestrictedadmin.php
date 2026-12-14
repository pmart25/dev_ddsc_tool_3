<?php
use yii\helpers\Html;
/* @var $this yii\web\View */

$this->title = Yii::t('app', 'Willkommen beim Management-Tool der DDSC!');
?>
<div class="container">
    <div class="col-md-12">
        <h1>Willkommen beim Datenschutz-Management-Portal der DDSC!</h1>
		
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