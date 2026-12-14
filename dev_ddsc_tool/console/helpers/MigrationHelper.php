<?php

declare(strict_types=1);

namespace console\helpers;

use yii\db\Migration;

class MigrationHelper
{
    public static function generateIndexName(string $table, array $columns): string
    {
        return $table . '_' . implode('-', $columns) . '_index';
    }

    public static function createIndex(Migration $migration, string $table, array $columns, bool $unique = false): void
    {
        $migration->createIndex(self::generateIndexName($table, $columns), $table, $columns, $unique);
    }

    public static function generateForeignKeyName(string $table, string $column): string
    {
        return $table . '_' . $column . '_reference';
    }

    public static function addForeignKey(Migration $migration, string $table, string $column, string $foreignTable, string $foreignColumn): void
    {
        $migration->addForeignKey(self::generateForeignKeyName($table, $column), $table, $column, $foreignTable, $foreignColumn, 'CASCADE', 'CASCADE');
    }
}
