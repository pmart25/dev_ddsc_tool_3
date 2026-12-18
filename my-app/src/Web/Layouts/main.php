<?php

/* @var $this \yii\web\View */

/* @var $content string */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use common\widgets\Alert;
use common\models\User;
use common\models\Company;
use common\models\QuestionnaireCategory;
use common\models\File;
use frontend\assets\AppAsset;
use frontend\models\AjaxCalls;

// Set company name for TopNavigation
$user = null;
$companyName = '';
// Get the company name from user if it exists
if (!Yii::$app->user->isGuest) {
    $user = User::findIdentity(Yii::$app->user->id);

    if ($company = Company::findIdentity((int)Yii::$app->session->get('companyId'))) {
        $companyName = $company->name;
       
    }
}

$appAssets = AppAsset::register($this);

$jsVariables = [
    'ajaxStatus' => [
    'success' => AjaxCalls::RESPONSE_SUCCESS,
            'validation' => AjaxCalls::RESPONSE_VALIDATION,
            'error' => AjaxCalls::RESPONSE_ERROR
        ],
    'ajaxUrl' => [
    ],
    'translation' => [
        'questionModalTitle' => Yii::t('app', "Frage"),
        'uploadError' => Yii::t('app', "Fehler beim Upload"),
        'uploadAbort' => Yii::t('app', "Upload wurde abgebrochen"),
        'selectChildrenQuestionnaire' => Yii::t('app', "Datenerfassung auswählen"),
        'visibilityFieldOption' => Yii::t('app', "Option"),
        'checkboxErrorMessage' => Yii::t('app', 'Bitte wählen Sie mindestens eine Option aus.'),
        'inputErrorMessage' => Yii::t('app', 'Ihre Antwort darf nicht leer sein.'),
        'inputErrorUploadRequired' => Yii::t('app', 'Dateiupload is erforderlich.')
    ]
];
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>

	<style>
    @media only screen and (min-width: 992px) {

        .left-chrismas-image{
            position:absolute;
            left: 140px;
            max-width: 250px;
            bottom: 0px;
        }
        .right-chrismas-image{
            position:absolute;
            right: 140px;
            max-width: 250px;
            bottom: 0px;
        }
    }

    @media screen and (max-width: 991px) {
      .left-chrismas-image, .right-chrismas-image{
        visibility: hidden;

        display: none;
      }
    }
    @media only screen and (min-width: 1200px) {

        .left-chrismas-image{
            position:absolute;
            left: 140px;
            max-width: 250px;
            bottom: 0px;
        }
        .right-chrismas-image{
            position:absolute;
            right: 140px;
            max-width: 250px;
            bottom: 0px;
        }
    }
    <?php if (YII_ENV !== 'prod'): ?>
        header .desktop-background {
            background: gray !important;
        }
    <?php endif; ?>
    </style>
</head>
<script
			  src="https://code.jquery.com/jquery-3.6.0.min.js"
			  integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4="
			  crossorigin="anonymous">
              </script>
<script type="text/javascript">

$(function(){

$(document).on('click','.language',function(){
  var language = $(this).attr('id');
  $.post('/site/language',{'language':language}, function(data){
       location.reload();
  });
 });
});

</script>


<body>
<?php


$this->beginBody() ?>

<header>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="desktop-background">
            <div class="container">



                    <?php
                        if(Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId'))
                        {

                            echo Yii::t('app', 'Kundenansicht für das Unternehmen:');
                            $company = Company::findIdentity($companyId);
                            echo $company->name;
                            echo " | ";
                            echo Html::a(Yii::t('app', 'Verlassen'), Url::to('/questionnaires/reset-customer-view'));
                        }

                    ?>

                <?php


               
               foreach (Yii::$app->params['languages'] as $key => $language)
               {
               
                   if ( strcmp($language, 'de') == false)   {
                       $language = '<img src="'. $appAssets->baseUrl.'/images/language/de_flag.png"'.' class="laguage_flag"
                       style="border: 1px; max-width: 2%; max-height: 2%; cursor:pointer;" alt="'. Yii::t("app", "Sprache").'" />';
                    //$language is german
                   } else if (strcmp($language, 'en') == false)
                   {
                       $language = '<img src="'. $appAssets->baseUrl.'/images/language/en_flag.png"'.' class="laguage_flag"
                       style="border: none; max-width: 2%; max-height: 2%; cursor:pointer;" alt="'. Yii::t("app", "Sprache").'" />';

                   }else{

                   }
               
                   echo '<span style="display:contents;" class="language" id="'.$key.'">'.$language.'  </span>';
                }
                
               ?> 
            

                <?php if (!Yii::$app->user->isGuest) : ?>
                    
                    <span style="max-width: 50%; height: 30%; vertical-align: middle;"> 
                    
                 </span>
                    <span class="username navbar-profile" data-toggle="modal" data-target="#modal-selfuser--update">
                   
                
              
                        <span class="first-name"><?= $user->getDecryptedFirstname(); ?></span>
                        <span class="last-name"><?= $user->getDecryptedLastname(); ?></span>
                        <?php if (!empty($companyName)) : ?>
                            <span class="break">/</span>
                            <span class="company"><?= $companyName; ?></span>
                        <?php endif; ?>
                        <span class="fas fa-user-circle user-icon" data-toggle="modal"
                           data-target="#modal-selfuser--update"></span>
                    </span>
                    
                    <a class="logout logout--desktop" href="<?= Url::toRoute(['/site/logout']) ?>"
                       title="<?= Yii::t('app', 'Abmelden'); ?>">
                        <i class="logout-icon material-icons">exit_to_app</i>
                    </a>
                   
                <?php endif; ?>
            </div>
        </div>
        
        <div class="header--bottom">
            <div class="container">
                <a class="navbar-brand" href="<?= Url::toRoute(['/site/index']) ?>">
                    <img src="<?= $appAssets->baseUrl; ?>/images/logo.svg"
                         class="header-logo"
                         alt="<?= Yii::t("app", "Deutsche Datenschutz Consult"); ?>" />
                </a>
                
                <button class="navbar-toggler" type="button"
                        data-toggle="collapse" data-target="#navbarSupportedContent"
                        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
    
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <?= Yii::$app->navigation->widget(); ?>
                    
                    <?php if (!Yii::$app->user->isGuest) : ?>
                        <div class="spacer"></div>
                    
                        <ul class="top-footer-menu nav navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link" href="<?= Url::toRoute(['/site/agb']) ?>"><?=
                                    Yii::t('app', 'AGB'); ?></a>
                            </li>
    
                           <?php 
                            /*
                            <li class="nav-item">
                                <a class="nav-link" href="<?= Url::toRoute(['/site/privacy']) ?>"><?=
                                    Yii::t('app', 'Datenschutzerklärung'); ?></a>
                            </li>
                            */
                            ?>
    
                            <li class="nav-item">
                                <a class="nav-link" href="<?= Url::toRoute(['/site/imprint']) ?>"><?=
                                    Yii::t('app', 'Impressum'); ?></a>
                            </li>
                        </ul>
                    
                        <div class="navbar-text">
                            <a class="nav-link" href="<?= Url::toRoute(['/site/logout']) ?>"
                               title="<?= Yii::t('app', 'Abmelden'); ?>">
                                <span class="text"><?= Yii::t('app', "Logout"); ?></span>
                                <i class="logout-icon material-icons">exit_to_app</i>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>

<main class="content">
    <?= Alert::widget() ?>
    <?= $content ?>
</main>

<footer>
    <div class="container d-flex justify-content-between align-items-end">
        <ul class="nav">
            <?php foreach (ArrayHelper::getValue(Yii::$app->params, 'footerNavigation') as $title => $url) : ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $url; ?>"><?= Html::encode($title); ?></a>
                </li>
            <?php endforeach; ?>
        </ul>

        <a class="back-to-top" role="button">
            <img class="footer-logo"
                 src="<?= $appAssets->baseUrl; ?>/images/schild-grau.svg"
                 alt="<?= Yii::t("app", "Deutsche Datenschutz Consult"); ?>" />
        </a>
    </div>
</footer>

<?php
/******************************/
/* update User Settings Modal */
/******************************/

// Get user
$userModel = User::findOne(['id' => \Yii::$app->user->id]);
$userModel->decryptUserData();
$userModel->scenario = User::SCENARIO_SELF_UPDATE;


if (Yii::$app->session->get('companyId')) {
    $moderatorsNewsletter = User::listCompanyModeratorsWithNewsletter();
    $moderatorsNewsletter = ArrayHelper::map($moderatorsNewsletter, 'id', 'newsletter');
}

$formVariables = [
    'model' => $userModel,
    'action' => '/users/self-update',
    'userFormTitle' => Yii::t('app', "Mein Profil bearbeiten"),
    'moderatorsNewsletter' => isset($moderatorsNewsletter)?$moderatorsNewsletter:array(),
    'userFormSave' => Yii::t('app', "Speichern!")
];

if (isset($assignableRoles)) {
    $formVariables['assignableRoles'] = $assignableRoles;
}

$updateContent =  $this->render('/users/_form', $formVariables);

echo $this->render('/layouts/_modal', [
    "modalId"    => "modal-selfuser--update",
    "modalLabel" => Yii::t('app', "Benutzer bearbeiten"),
    "modalClass" => "modal-modalTable--ajax",
    "showLogo" => true,
    "modalContent" => $updateContent,
    'modalSize'    => "",
    "modalConfirmButtons" => false
]); ?>

<?php
echo $this->render("/layouts/_modal", [
    "modalId" => "deleteModal",
    "modalLabel" => "",
    "modalClass" => "",
    "showLogo" => false,
    "modalSize" => "",
    'modalContent' => "",
    "modalConfirmButtons" => true
]);
?>

<script>
    var wfl = <?= json_encode($jsVariables); ?>;
</script>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
