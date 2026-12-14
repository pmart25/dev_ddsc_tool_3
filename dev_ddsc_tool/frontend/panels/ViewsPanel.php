<?php

declare(strict_types=1);

namespace frontend\panels;

use JetBrains\PhpStorm\Pure;
use yii\base\Event;
use yii\base\View;
use yii\base\ViewEvent;
use yii\debug\Panel;


class ViewsPanel extends Panel
{
    private array $_viewFiles = [];

    public function init(): void
    {
        parent::init();

        Event::on(View::class, View::EVENT_BEFORE_RENDER, function (ViewEvent $event) {
            $this->_viewFiles[] = $event->sender->getViewFile();
        });
    }

    public function getName(): string
    {
        return 'Views';
    }

    public function getSummary(): string
    {
        $url = $this->getUrl();
        $count = \count($this->data);

        return "<div class=\"yii-debug-toolbar__block\"><a href=\"$url\">Views <span class=\"yii-debug-toolbar__label yii-debug-toolbar__label_info\">$count</span></a></div>";
    }

    #[Pure]
    public function getDetail(): string
    {
        return '<ol><li>' . implode('<li>', $this->data) . '</ol>';
    }

    public function save(): array
    {
        return $this->_viewFiles;
    }
}
