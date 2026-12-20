<?php

declare(strict_types=1);

namespace App\Asset; // or Frontend\Asset if you configure that PSR-4 prefix

use Yiisoft\Assets\AssetBundle;

final class AppAsset extends AssetBundle
{
    public ?string $basePath = '@public/build';
    public ?string $baseUrl = '@baseUrl/build';

    public array $css = [
        '\app.min.css',
    ];

    public array $js = [
        'app.min.js',
    ];
}