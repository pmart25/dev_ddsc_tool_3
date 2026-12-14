<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class QuestionnairesUserAsset extends AssetBundle
{
    public $sourcePath = '@common/asset_files';

    public $css = [
    ];

    public $js = [
        'dist/questionnairesUser.min.js'
    ];

    public $depends = [
        'frontend\assets\AppAsset',
        'frontend\assets\PickADateAsset',
        'frontend\assets\VimeoAsset',
    ];

    public $publishOptions = [
        'forceCopy' => YII_DEBUG,
        'linkAssets' => true,
    ];
}
