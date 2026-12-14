<?php

namespace common\models;

use common\models\gii\QuestionnaireCategories as giiQuestionnaireCategories;
use Yii;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

/**
 * QuestionnaireCategory model
 */
class QuestionnaireCategory extends giiQuestionnaireCategories
{
    /**
     * Get questionnaire categories with url to questionnaires controller for navigation widget
     *
     * @return array
     */
    public static function getCategoriesNavigationItems(): array
    {
        $questionnaireCategories = self::find()
            ->where([ 'hide_in_menu' => false ])
            ->orderBy(['sort' => SORT_ASC])
            ->asArray()
            ->all();
        
        // Build nav widget compatible items
        $menuItems = [];
        foreach ($questionnaireCategories as $questionnaireCategory) {
            $questionnaireCategory['title'] = Yii::t('app_db', $questionnaireCategory['title'] );
            if (Yii::$app->controller->id === 'questionnaires') {
                $active = ArrayHelper::getValue(Yii::$app->controller->actionParams, 'category')
                    === $questionnaireCategory['id'];
            } else {
                $active = false;
            }
            
            $menuItems[] = [
                'label'   => $questionnaireCategory['title'],
                'url'     => Url::to(['questionnaires/index', 'category' => $questionnaireCategory['id']]),
                'active'  => $active,
                'visible' => Yii::$app->user->can('listQuestionnaire'),
            ];
        }
        
        return $menuItems;
    }
}
