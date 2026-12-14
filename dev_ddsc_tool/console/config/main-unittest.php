<?php
return [
    'components' => [
        'db' => [
            'class' => 'yii\db\Connection',
            'dsn' => 'mysql:host=localhost;dbname=datenschutztool_unit_test',
            'username' => 'datenschutz_test',
            'password' => '05qltfeRvM4FYiAiHyB588sWsFH1RdVs',
            'charset' => 'utf8',
        ],
        'user' => [
            'identityClass'   => 'common\models\User', // User must implement the IdentityInterface
            'enableAutoLogin' => true,
            'enableSession' => false,
        ],
        'request' => [
            'enableCookieValidation' => false,
            'enableCsrfValidation' => false,
            'cookieValidationKey' => '676ts6dtfs76fts6dtfs76dt'
        ],
    ],
];
