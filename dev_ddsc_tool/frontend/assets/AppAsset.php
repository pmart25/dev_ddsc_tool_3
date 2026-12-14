<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class AppAsset extends AssetBundle
{
    public $sourcePath = '@common/asset_files';

    public $css = [
        'dist/style.min.css',
    ];

    public $js = [
        "libs/TouchSwipe-Jquery-Plugin-wfl-updated/jquery.touchSwipe.min.js",
        'dist/wfl_scripts.min.js',
        'dist/main.min.js',
    ];

    public $depends = [
        'yii\web\YiiAsset',
        // if you only want to have bootstrap css
        #'yii\bootstrap\BootstrapAsset',
        // if you want to have bootstrap css AND js (include css to)
        'yii\bootstrap\BootstrapPluginAsset',
    ];

    public $publishOptions = [
        'forceCopy' => YII_DEBUG,
        'linkAssets' => true,
    ];
}
