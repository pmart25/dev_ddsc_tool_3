<?php
/* @var $this yii\web\View */

$this->title = Yii::t('app', 'Willkommen');
?>
<div class="container">
    <div class="col-md-12">





        <h1><?= Yii::t("site_index_user", "Willkommen beim Datenschutz-Management-Portal der DDSC!") ?></h1>
        <p>
        <?= Yii::t("site_index_user", "Hier sehen Sie Inhalte, die der Moderator der Plattform Ihnen zuweist.") ?>
        <?= Yii::t("site_index_user", "Das können zum Beispiel Fragebögen sein, die Sie beantworten sollen, aber auch Trainings in der Rubrik \"E-Learning\".") ?> 
        <?= Yii::t("site_index_user", "Sobald Ihnen Inhalte zugewiesen werden, bekommen Sie dazu eine separate Benachrichtigung per Email.") ?>
           
        </p>
        <p><?= Yii::t("site_index_user", "Bei Fragen wenden Sie sich gerne an uns: ") ?>
        
            <a href="tel:+49402286070402">+49 40 228 60 70 402</a> <?= Yii::t("site_index_user", "oder") ?>
            <a href="mailto:beratung@ddsc.de">beratung@ddsc.de</a>
        </p>
        <p><?= Yii::t("site_index_user", "Viel Erfolg!") ?></p>

    
        <div class="vimeo" data-video-index="1" style="margin-top: 50px;">
            <iframe src="https://player.vimeo.com/video/281804082?dnt=1" frameborder="0"
                    webkitallowfullscreen mozallowfullscreen allowfullscreen class="iframe"></iframe>
        </div>
    </div><!-- .col-md-12 -->
</div><!-- .container -->