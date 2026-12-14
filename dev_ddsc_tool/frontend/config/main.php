<?php

use common\models\Company;
use yii\helpers\ArrayHelper;

$params = array_merge(
    require(__DIR__ . '/../../common/config/params.php'),
    require(__DIR__ . '/../../common/config/params-local.php'),
    require(__DIR__ . '/params.php'),
    require(__DIR__ . '/params-local.php')
);

return [
    'id' => 'app-frontend',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'frontend\controllers',

    /*
     * Application event listeners
     */

    'on beforeRequest' => function ($event) {
        $user = Yii::$app->user;

        if ($user->isGuest) {
            Yii::$app->layout = 'login';
        } else {
            Yii::$app->layout = 'main';

            // Make sure a company id is set in the session for non-admins
            if (!($user->can('superadmin') || $user->can('admin'))) {
                Yii::$app->session->set('companyId', ArrayHelper::getValue($user->identity->companies, '0.id'));
            }
        }
    },

    /*
     * Components
     */

    'components' => [
        'request' => [
            'cookieValidationKey' => 'uCtGBTP8mKbSWK79gwFVT2gX5xKZMjrBPHpf8pysyUCQZ9zVQfhgdLyywTRZ8Dek',
            'csrfParam' => '_csrf-frontend',
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-frontend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the frontend
            'name' => 'advanced-frontend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'questionnairesTable' => 'frontend\components\QuestionnairesTable',
        'MindmapFile' => 'common\components\MindmapFile',
        'ElearningsTable' => 'frontend\components\ElearningsTable'
    ],
    'params' => $params,
];
