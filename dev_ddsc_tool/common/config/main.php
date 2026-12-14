<?php

use frontend\panels\ViewsPanel;
use notamedia\sentry\SentryTarget;

return [
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'bootstrap'  => ['log'],
    'timeZone' => 'Europe/Berlin',
    'language' => 'de',

    /*
     * Components
     */

    'components' => [
        'formatter' => [
            'dateFormat' => 'dd.MM.yyyy',
            'timeFormat' => 'HH:mm',
            'decimalSeparator' => ',',
            'thousandSeparator' => ' ',
            'currencyCode' => 'EUR',
            'sizeFormatBase' => 1000
        ],
        'db'         => [
            'class'    => 'yii\db\Connection',
            'dsn'      => 'mysql:host=localhost;dbname=ddcds',
            'username' => 'root',
            'password' => '',
            'charset'  => 'utf8',
			'enableSchemaCache' => true,

            // Duration of schema cache.
            'schemaCacheDuration' => 3600,

            // Name of the cache component used to store schema information
            'schemaCache' => 'cache',
        ],
        'authManager' => [
            'class' => 'common\components\CustomDbManager',
        ],
        'cache'      => [
            'class' => 'yii\caching\FileCache',
        ],
        //multilanguage support
        'language' => 'de',
        'i18n'       => [
            'translations' => [
                'aaa' => [
                   'class'            => 'yii\i18n\PhpMessageSource', //PhpMessageSource 
                   'basePath'         => '@common/messages',
                   'sourceLanguage' => 'de',
                   'fileMap' => [
                        'app' => 'yii.php',
                        'app/error' => 'error.php', 
                        'question' => 'yii.php',
                        
                        ], 
                     
                   ],
                'app' => [
                    'class'            => 'yii\i18n\PhpMessageSource', 
                    'basePath'         => '@app/messages',
                    'sourceLanguage' => 'de',
                    'fileMap' => [
                         'app' => 'app.php',
                         'app/error' => 'error.php', 
                         'question' => 'yii.php',
                          ], 
                      
                    ],
                'site_index_moderator' => [
                        'class'            => 'yii\i18n\PhpMessageSource', //PhpMessageSource 
                        'basePath'         => '@app/messages',
                        'sourceLanguage' => 'de',
                        'fileMap' => [
                             'site_index_moderator' => 'site_index_moderator.php',
                             ], 
                          
                        ], 

                'site_index_user' => [
                    'class'            => 'yii\i18n\PhpMessageSource', //PhpMessageSource 
                    'basePath'         => '@app/messages',
                    'sourceLanguage' => 'de',
                    'fileMap' => [
                            'site_index_user' => 'site_index_user.php',
                            ], 
                        
                    ], 


                'questionnaire' => [
                    'class'            => 'yii\i18n\PhpMessageSource', //PhpMessageSource 
                    'basePath'         => '@app/messages',
                    'sourceLanguage' => 'de',
                    'fileMap' => [
                            'questionnairer' => 'questionnaire.php',
                            ], 
                        
                    ],         

                'elearning_index' => [
                            'class'            => 'yii\i18n\PhpMessageSource', //PhpMessageSource 
                            'basePath'         => '@app/messages',
                            'sourceLanguage' => 'de',
                            'fileMap' => [
                                 'elearning_index' => 'elearning_index.php',
                                 ], 
                              
                            ], 
                
                'elearning_statistic' => [
                                'class'            => 'yii\i18n\PhpMessageSource', //PhpMessageSource 
                                'basePath'         => '@app/messages',
                                'sourceLanguage' => 'de',
                                'fileMap' => [
                                     'elearning_statistic' => 'elearning_statistic.php',
                                     ], 
                                  
                                ], 
                
                'documents_index' => [
                           'class'            => 'yii\i18n\PhpMessageSource', //PhpMessageSource 
                           'basePath'         => '@app/messages',
                           'sourceLanguage' => 'de',
                           'fileMap' => [
                                'documents_index' => 'documents_index.php',
                                ], 
                                  
                           ], 

                

                '*' => [
                            'class'            => 'yii\i18n\DbMessageSource', //PhpMessageSource 
                            'sourceMessageTable'  => 'source_message',
                            'messageTable'         => 'message',
                            'sourceLanguage' => 'de',
                            'forceTranslation' => 'true',
                

                 ],
                        
                    ],
        ],
        
        'urlManager' => [
            'class'           => 'yii\web\UrlManager',
            // Disable index.php
            'showScriptName'  => false,
            // Disable r= routes
            'enablePrettyUrl' => true,
            
            'rules'           => array(
                '<controller:\w+>/<id:\d+>'              => '<controller>/view',
                '<controller:\w+>/<action:\w+>/<id:\d+>' => '<controller>/<action>',
                '<controller:\w+>/<action:\w+>'          => '<controller>/<action>',
            ),
        ],
        /**
         * overwrite bootstrap file with newer ones
         */
        'assetManager' => [
            'bundles' => [
                'yii\bootstrap\BootstrapAsset' => [
                    'sourcePath' => '@common/asset_files',
                    'css' => ['libs/bootstrap-4.0.0/dist/css/bootstrap.min.css']
                ],
                'yii\bootstrap\BootstrapPluginAsset' => [
                    'sourcePath' => '@common/asset_files',
                    'js' => ['libs/popper.js/dist/umd/popper.min.js', 'libs/bootstrap-4.0.0/dist/js/bootstrap.min.js']
                ],
            ],
            'linkAssets' => true,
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
                    'class' => SentryTarget::class,
                    'dsn' => 'https://05c1a617859e4bd8a73a8693d6d218d8@o277382.ingest.sentry.io/5627629',
                    'levels' => ['error', 'warning'],
                    'context' => true,
                    'clientOptions' => ['environment' => YII_ENV, 'traces_sample_rate' => 1.0]
                ],
            ],
        ],
    
        'navigation' =>'common\components\Navigation'
    ],

    /*
     * Aliases
     */

    'aliases' => [
        '@bower' => '@vendor/yidas/yii2-bower-asset/bower'
    ]
];
