<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Users frontend application asset bundle.
 */
class VimeoAsset extends AssetBundle
{
    public $css = [
    ];

    public $js = [
        'https://player.vimeo.com/api/player.js',
    ];

    public $depends = [
    ];

    public $publishOptions = [
        'forceCopy' => false,
        'linkAssets' => true,
    ];
}
