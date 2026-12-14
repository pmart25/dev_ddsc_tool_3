<?php
$params = array_merge(
    require(__DIR__ . '/../../common/config/params.php'),
    require(__DIR__ . '/../../common/config/params-local.php'),
    require(__DIR__ . '/params.php'),
    require(__DIR__ . '/params-local.php')
);

return [
    'id' => 'app-console',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'console\controllers',
    'controllerMap' => [
        'fixture' => [
            'class' => 'yii\console\controllers\FixtureController',
            'namespace' => 'common\fixtures',
          ],
    ],
    'components' => [
        'log' => [
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning', ],
                ],
            ],
        ],

        'urlManager' => [

            'baseUrl' => 'http://localhost:8080/'
    
        ],
        'session' => [ // for use session in console application
            'class' => 'yii\web\Session',

        ],
        'assetManager' => [
            'basePath' => '@webroot/assets/',
           'baseUrl'  => '@web',
           
        ],
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'useFileTransport' => true,
            'viewPath' => "@common/mail",
            'transport' => [
                'class' => 'Swift_SmtpTransport',
                'host' => 'smtp.ethereal.email',
                'username' => 'alisa.marks@ethereal.email',
                'password' => 'hn7fvWkYGbc5CdbqtG',
                'port' => '587',
                'encryption' => 'tls'
            ]
        ],
    ],
    
    'params' => $params,

    'aliases' => [

        '@webroot/assets' => 'dirname(__DIR__)' . '/web/assets',
        '@web' => 'dirname(__DIR__)' . '/web',
    ],


  

];
