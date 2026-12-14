<?php

declare(strict_types=1);

namespace App\Models;

final readonly class QuestionnaireTitleDto
{
    public function __construct(
        public int $id,
        public string $title,
    ) {}
}