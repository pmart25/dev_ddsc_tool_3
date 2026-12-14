<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class ElearningsBackendAsset extends AssetBundle
{
    public $sourcePath = '@common/asset_files';

    public $css = [
        //'dist/elearningsBackend.min.js'
        'js/elearningsBackend.js'
    ];

    public $js = [
        //'dist/elearningsBackend.min.js',
        'js/elearningsBackend.js',
        'https://cdn.rawgit.com/crlcu/multiselect/v2.5.1/dist/js/multiselect.min.js'
    ];

    public $depends = [
        'frontend\assets\AppAsset',
        'frontend\assets\VimeoAsset',
        'frontend\assets\ElearningsUserAsset'
    ];

    public $publishOptions = [
        'forceCopy' => YII_DEBUG,
        'linkAssets' => true,
    ];
}
