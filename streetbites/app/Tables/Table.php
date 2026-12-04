<?php
declare(strict_types=1);
defined('SB_ROOT') || exit;

/**
 * Shared helpers for the eight table classes in this folder.
 * Each table class has save(Form) and delete(Form), which check StreetBites' rules first
 * and return a Result. assets/sb.js shows the Result in the pop-up.
 */
abstract class Table
{
    /** Is $value already used in $column by another row? (The collation ignores upper/lower case.) */
    protected function taken(string $table, string $column, string $key, string $value, ?int $id): bool
    {
        return (int) Database::scalar("SELECT COUNT(*) FROM `$table` WHERE `$column` = ? AND `$key` <> ?", [$value, $id ?? 0]) > 0;
    }

    protected function count(string $sql, array $params): int
    {
        return (int) Database::scalar($sql, $params);
    }

    abstract public function save(Form $form): Result;

    abstract public function delete(Form $form): Result;
}
