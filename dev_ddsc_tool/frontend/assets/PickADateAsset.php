<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Users frontend application asset bundle.
 */
class PickADateAsset extends AssetBundle
{
    public $sourcePath = '@common/asset_files';
    
    public $css = [
        "libs/pickadate.js-3.5.6/lib/compressed/themes/default.css",
        "libs/pickadate.js-3.5.6/lib/compressed/themes/default.date.css",
    ];

    public $js = [
        "libs/pickadate.js-3.5.6/lib/compressed/picker.js",
        "libs/pickadate.js-3.5.6/lib/compressed/picker.date.js"
    ];

    public $depends = [
    ];

    public $publishOptions = [
        'forceCopy' => YII_DEBUG,
        'linkAssets' => true,
    ];
}
