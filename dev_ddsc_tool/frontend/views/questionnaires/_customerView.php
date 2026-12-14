<?php

use common\models\Company;
use yii\helpers\Html;
use yii\helpers\Url;

if (Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId')) :
?>

<div class="container py-3">
    <?= Yii::t('app', 'Sie befinden sich in der Kundenansicht für das Unternehmen:') ?>
    <?php
        $company = Company::findIdentity($companyId);

        echo $company->name;
    ?>
    (<?= Html::a(Yii::t('app', 'Verlassen'), Url::to('/questionnaires/reset-customer-view')) ?>)
</div>

<?php
endif;
?>