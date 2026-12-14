<?php

declare(strict_types=1);

namespace common\models;

interface Iconable
{
    public function getIcon(): string;
}
