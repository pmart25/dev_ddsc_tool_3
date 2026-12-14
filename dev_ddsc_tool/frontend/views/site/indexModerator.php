<?php
use yii\helpers\Html;
use yii\helpers\Url;
/* @var $this yii\web\View */

$this->title = Yii::t('app', 'Willkommen beim Management-Tool der DDSC!');
?>
<div class="container">
    <div class="col-md-12">
    <?php
    echo "<h1>".Yii::t("site_index_moderator","Willkommen beim Datenschutz-Management-Portal der DDSC!")."</h1>";
     ?>   
		
		<?php if (Yii::$app->user->can("finishQuestionnaire") && !$questionnairesFinished) : ?>
            
            <div class="container"><!-- .container -->
            	<div class="row">
            	<div class="col-auto mr-auto"></div>
            		<div class="col-auto">
            			<div class="form-group" style="margin-bottom: 7px;">
                        <?= Html::button(Yii::t('app', 'Erfassung abschließen'), [
                            'id' => 'add-question-button',
                            'class' => 'btn',
                            'data-toggle' => 'modal',
                            'data-target' => '#finishModal',
                            'data-company-id' => Yii::$app->session->get('companyId')
                        ]); ?>
                        </div>
                    </div>
                </div>
        	</div><!-- .help container -->
        <?php endif; ?>
        <?php if (Yii::$app->user->can('moderator')) : ?>
        <div class="container"><!-- .container -->
            	<div class="row">
            	<div class="col-auto mr-auto"></div>
            		<div class="col-auto" <?= ($contractPdf)? 'style="padding-right: 2px;"':'' ?>>
            			<div class="form-group">
            <?php 
            
            if ($contractPdf) {
                $button = 'upload-pdf btn-save';
                //$check = '<span class="fas fa-check">AV-Vertrag<br>hochgeladen</span>';      
                $message = Yii::t('app', 'AV-Vertrag &nbsp;hochladen');
                $check = $message.'<i class="upload-check fa fa-check"></i>';
                
            }else{
                $button = '';
                $check = Yii::t('app', 'AV-Vertrag &nbsp;hochladen');
               
            }
             ?>
            <?= Html::a(
                Yii::t('app', $check),
                null,
                [
                    'class' => 'btn '.$button,
                    'data' => [
                        'toggle' => 'modal',
                        'target' => '#modal-companyPdf-upload',
                        'id' => 'add-question-button'
                    ]
                ]
            );
            ?>

            </div>
              </div>
                    
            <?php if ($contractPdf) {?>        
            <div class="col-auto" <?= ($contractPdf)? 'style="padding-left: 5px;"':'' ?>>
    			<div class="form-group">
            
            <?= Html::a(
                Yii::t('app', '<i class="fa fa-download" aria-hidden="true"></i>'),
                [ 'companies/av-download'],
                [
                    'class' => 'download-pdf btn btn-save',
                    'title' => Yii::t('app', 'AV-Vertrag herunterladen'),
                    'aria-label' => Yii::t('app', 'AV-Vertrag herunterladen'),
                    'role' => 'button',
                    'data' => [
                        'pjax' => 0,
                        'tooltip' => 'tooltip'
                    ]
                ]
            );
            ?>

            </div>
              </div>
           <?php }?>
                    
                </div>
        	</div><!-- .help container -->
        <?php endif; ?>
		
        
        <?php 

        echo "<p>".Yii::t("site_index_moderator","Ihre ersten Schritte:")."</p><ul>";
        
        ?>
		<?php if (Yii::$app->user->can('moderator')) :
        	echo "<li>".Yii::t("site_index_moderator","Bei der Nutzung dieses Portals fallen personenbezogene Daten an, die wir in Ihrem Auftrag verarbeiten.");
            echo " ";
            echo Yii::t("site_index_moderator","Daher ist hierfür der Abschluss eines Auftragsverarbeitungsvertrags erforderlich.");
            echo Yii::t("site_index_moderator","Sie können das von uns bereits unterschriebene Exemplar");
            echo " ";
        	echo '<a style="color: #007bff;" href="'.Url::to(['companies/download-pdf']).'">'.Yii::t("site_index_moderator","hier herunterladen").'</a>.'; 
            echo " ";
           	echo Yii::t("site_index_moderator","Bitte unterzeichnen Sie den AV-Vertrag und laden Sie ihn über den Button rechts oben wieder hoch!")."</li>";
        endif; ?>
        <?php
            echo "<li>".Yii::t("site_index_moderator","Melden Sie die Deutsche Datenschutz Consult GmbH der Behörde als Ihren Datenschutzbeauftragten")."</li>";
            echo "<li>".Yii::t("site_index_moderator","Legen Sie Ihre Mitarbeiter im Tool an (über den Reiter \"Mitarbeiter\")")."</li>";
            echo "<li>".Yii::t("site_index_moderator","Laden Sie Ihre Mitarbeiter zu der allgemeinen Datenschutzschulung im Reiter \"E-Learning\" ein")."</li>";
            echo "<li>".Yii::t("site_index_moderator","Starten Sie mit der Datenerfassung. Sie können Fragebögen einzelnen Mitarbeitern zuweisen.")."</li>";
        echo "</ul>";
        ?>
        <?php
           echo "<p>".Yii::t("site_index_moderator","Wir arbeiten kontinuierlich an der Weiterentwicklung dieses Tools.");
           echo " ".Yii::t("site_index_moderator","Weitere Inhalte und Features sind in Arbeit und werden sukzessive nachgepflegt.");
           echo " ".Yii::t("site_index_moderator","Bei Fragen zum Ausfüllen wenden Sie sich gerne an uns:");
           echo " ";
           echo '<a href="tel:+49402286070402">+49 40 228 60 70 402</a>';
           echo  " ".Yii::t("site_index_moderator","oder");
           echo " ";
           echo '<a href="mailto:beratung@ddsc.de">beratung@ddsc.de</a>.'.'</p>';
        ?>
        <div class="vimeo" data-video-index="1" style="margin-top: 50px;">
            <iframe src="https://player.vimeo.com/video/281803823?dnt=1" frameborder="0"
                    webkitallowfullscreen mozallowfullscreen allowfullscreen class="iframe"></iframe>
        </div>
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
