<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class PdfAsset extends AssetBundle
{
    public $sourcePath = '@common/asset_files';

    public $css = [
        'dist/pdf-style.min.css',
    ];

    public $js = [
    ];

    public $depends = [
    ];

    public $publishOptions = [
        'forceCopy' => YII_DEBUG,
        'linkAssets' => false,
    ];
}
