<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use frontend\assets\AppAsset;
use common\widgets\Alert;
use yii\helpers\ArrayHelper;


$appAssets = AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?php echo Yii::$app->language ?>">
<head>
    <meta charset="<?php echo Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php echo Html::csrfMetaTags() ?>
    <title><?php echo Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body id="layout--login">
<?php $this->beginBody() ?>

<main class="content">
    <img src="<?= $appAssets->baseUrl; ?>/images/logo.svg" class="login--logo"
         alt="<?= Yii::t("login", "Logo der Deutsche Datenschutz Consult"); ?>" />
    
    <?php
    if (Yii::$app->session->hasFlash("error")) {
        /****************************/
        /* error message */
        /****************************/
        echo $this->render('/widgets/error', [
            "errors" => Yii::$app->session->getFlash("error")
        ]);
    }?>
    
    <?php
    try {
        echo Alert::widget();
    } catch (Exception $exception) {
        Yii::error($exception->getMessage());
    }
    ?>
    <?php echo $content ?>

</main>
<footer style="all:revert;">
    <div class="container d-flex justify-content-between align-items-end">
        <ul class="nav">
            <?php foreach (ArrayHelper::getValue(Yii::$app->params, 'footerNavigation') as $title => $url) : ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $url; ?>"><?= Html::encode($title); ?></a>
                </li>
            <?php endforeach; ?>
        </ul>


    </div>
</footer>
<script>
    var wfl = {};
</script>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
