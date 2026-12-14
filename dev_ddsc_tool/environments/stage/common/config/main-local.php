<?php

return [
    'bootstrap'  => ['log'],
    'components' => [
        'db'         => [
            'class'    => 'yii\db\Connection',
            'dsn'      => 'mysql:host=127.0.0.1;dbname=ddsctool',
            'username' => getenv('DB_USERNAME'),
            'password' => getenv('DB_PASSWORD'),
            'charset'  => 'utf8',
        ],
        'log' => [
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'categories' => ['application'],
                    'levels' => ['error', 'warning', 'info'],
                    'except' => [
                        'yii\db\*',
                    ],
                ],
                [
                    'class' => 'common\components\CustomDbTarget',
                    'categories' => ['application'],
                    'levels' => ['error', 'warning', 'info'],
                    'except' => [
                        'yii\db\Command:*',
                        'yii\db\Connection:*',
                        'yii\web\Session:*',
                    ],
                ],
            ],
        ],
        'mailer' => [
			
			'class' => 'yii\symfonymailer\Mailer',
            'transport' => [
                    'scheme' => 'smtp',
                    'host' => 'smtp.ethereal.email',
                    'username' => 'murray17@ethereal.email',
                    'password' => '96p7HRqy1GKEavsb6w',
                    'port' => 587,
                    'encryption' => 'tls',
                    //'dsn' => 'sendmail://default',
            ],
            'viewPath' => '@common/mail',
             // send all mails to a file by default. You have to set
             // 'useFileTransport' to false and configure transport
             // for the mailer to send real emails.
            'useFileTransport' => false,
        ],
];
