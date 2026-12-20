<?php

declare(strict_types=1);

use Psr\Log\AbstractLogger;
use Psr\Log\LoggerInterface;

return [
    LoggerInterface::class => static fn(): LoggerInterface => new class extends AbstractLogger {
        public function log($level, \Stringable|string $message, array $context = []): void
        {
            $ctx = $context === [] ? '' : ' ' . json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            error_log(sprintf('[%s] %s%s', strtoupper((string) $level), (string) $message, $ctx));
        }
    },
];