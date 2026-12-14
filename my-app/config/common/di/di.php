<?php

declare(strict_types=1);

use App\Models\QuestionnaireRepository;
use Psr\Container\ContainerInterface;

return [
    \PDO::class => static function (): \PDO {
        return new \PDO(
            'mysql:host=127.0.0.1;port=3306;dbname=ddsctool_2;charset=utf8mb4',
            'root',
            '',
            [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            ]
        );
    },
    QuestionnaireRepository::class => static fn(ContainerInterface $container): QuestionnaireRepository => new QuestionnaireRepository(
        $container->get(\PDO::class)
    ),
];