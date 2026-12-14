<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class QuestionnairesBackendAsset extends AssetBundle
{
    public $sourcePath = '@common/asset_files';

    public $css = [
    ];

    public $js = [
        'dist/questionnairesBackend.min.js'
        //'js/questionnairesBackend.js'
    ];

    public $depends = [
        'frontend\assets\AppAsset',
        'frontend\assets\VimeoAsset',
        'frontend\assets\QuestionnairesUserAsset'
    ];

    public $publishOptions = [
        'forceCopy' => YII_DEBUG,
        'linkAssets' => true,
    ];
}
