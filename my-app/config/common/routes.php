<?php

declare(strict_types=1);

use App\Controllers\Questionnaire\ShowTitleAction;
use App\Web;
use Yiisoft\Router\Group;
use Yiisoft\Router\Route;

return [
    Group::create()
        ->routes(
            Route::get('/')
                ->action(Web\HomePage\Action::class)
                ->name('home'),
            Route::get('/questionnaire/title/{id:\d+}')
                ->action(ShowTitleAction::class)
                ->name('questionnaire/title'),
        ),
];