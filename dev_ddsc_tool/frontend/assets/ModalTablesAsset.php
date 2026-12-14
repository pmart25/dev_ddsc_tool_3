<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Users frontend application asset bundle.
 */
class ModalTablesAsset extends AssetBundle
{
    public $sourcePath = '@common/asset_files';

    public $css = [
    ];

    public $js = [
        "dist/modalTables.min.js",
    ];

    public $depends = [
        "frontend\assets\AppAsset",
    ];

    public $publishOptions = [
        'forceCopy' => YII_DEBUG,
        'linkAssets' => true,
    ];
}
