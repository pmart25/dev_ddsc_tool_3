<?php

namespace common\models;

use common\models\gii\ElearningCategories as giiElearningCategories;
use Yii;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

/**
 * giiElearningCategories model
 */
class ElearningCategory extends giiElearningCategories
{
    /**
     * Get Elearning categories with url to Elearnings controller for navigation widget
     *
     * @return array
     */
    public static function getCategoriesNavigationItems(): array
    {
        $elearningCategories = self::find()
            ->where([ 'hide_in_menu' => false ])
            ->orderBy(['sort' => SORT_ASC])
            ->asArray()
            ->all();
        
        // Build nav widget compatible items
        $menuItems = [];
        foreach ($elearningCategories as $elearningCategory) {
            if (Yii::$app->controller->id === 'elearning') {
                $active = ArrayHelper::getValue(Yii::$app->controller->actionParams, 'category')
                === $elearningCategory['id'];
            } else {
                $active = false;
            }
            
            $menuItems[] = [
                'label'   => $elearningCategory['title'],
                'url'     => Url::to(['elearning/index', 'category' => $elearningCategory['id']]),
                'active'  => $active,
                'visible' => Yii::$app->user->can('listElearning'),
            ];
        }
        
        return $menuItems;
    }
}
