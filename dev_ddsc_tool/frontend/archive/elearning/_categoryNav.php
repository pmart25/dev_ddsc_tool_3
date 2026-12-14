<?php

use common\models\ElearningCategory;

$categories = ElearningCategory::getCategoriesNavigationItems();
?>

<nav id="questionnaire-category-nav">
    <div class="container">
        <?= \yii\bootstrap\Nav::widget([
            'items'   => $categories,
            'options' => [
                'id' => 'category-list',
            ],
        ]);
        ?>
    </div>
</nav>