<?php

use common\models\QuestionnaireCategory;

$categories = QuestionnaireCategory::getCategoriesNavigationItems();

?>

<?php if (Yii::$app->user->can('superadmin') || Yii::$app->user->can('admin') || Yii::$app->user->can('moderator')): ?>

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

<?php endif; ?>
