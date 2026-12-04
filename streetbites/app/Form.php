<?php
declare(strict_types=1);
defined('SB_ROOT') || exit;

/**
 * Reads one submitted form and checks each field.
 * Every method returns the cleaned value (null when empty or wrong) and remembers
 * a message for wrong fields. errors() lists them as ['column' => 'message'].
 *
 *   $form = new Form($_POST);
 *   $name = $form->text('item_name', 'Item name', 80);
 *   if ($form->failed()) { ... }
 */
final class Form
{
    private array $input;
    private array $errors = [];

    public function __construct(array $input)
    {
        $this->input = $input;
    }

    /** The raw text of a field, trimmed. */
    public function raw(string $field): string
    {
        $value = $this->input[$field] ?? '';
        return is_string($value) ? trim(preg_replace('/\s+/u', ' ', $value)) : '';
    }

    public function error(string $field, string $message): void
    {
        $this->errors[$field] ??= $message;   // keep the first message per field
    }

    public function has(string $field): bool
    {
        return isset($this->errors[$field]);
    }

    public function failed(): bool
    {
        return $this->errors !== [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    /** The record ID when editing, null when adding. */
    public function editId(): ?int
    {
        $id = $this->raw('id');
        return ctype_digit($id) && (int) $id > 0 ? (int) $id : null;
    }

    public function text(string $field, string $label, int $max, bool $required = true): ?string
    {
        $value = $this->raw($field);
        if ($value === '') {
            if ($required) {
                $this->error($field, "$label is required.");
            }
            return null;
        }
        if (mb_strlen($value) > $max) {
            $this->error($field, "$label is too long (max $max characters).");
        }
        return $value;
    }

    public function whole(string $field, string $label, int $min = 1): ?int
    {
        $value = $this->raw($field);
        if (!preg_match('/^\d+$/', $value)) {
            $this->error($field, $value === '' ? "$label is required." : "$label must be a whole number.");
            return null;
        }
        if ((int) $value < $min) {
            $this->error($field, "$label must be at least $min.");
        }
        return (int) $value;
    }

    /** Pesos with up to 2 decimals, more than 0. Returned as "85.00". */
    public function money(string $field, string $label): ?string
    {
        $value = str_replace([',', '₱', ' '], '', $this->raw($field));
        if ($value === '') {
            $this->error($field, "$label is required.");
            return null;
        }
        if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $value)) {
            $this->error($field, "$label must be a number from 0 up, like 85 or 85.50.");
            return null;
        }
        if ((float) $value <= 0) {
            $this->error($field, "$label must be more than ₱0.00.");
        }
        return number_format((float) $value, 2, '.', '');
    }

    /** A real calendar date from the year 2000 to the end of next year. */
    public function date(string $field, string $label, bool $required = true): ?string
    {
        $value = $this->raw($field);
        if ($value === '') {
            if ($required) {
                $this->error($field, "$label is required.");
            }
            return null;
        }
        $parsed = DateTime::createFromFormat('!Y-m-d', $value);
        if (!$parsed || $parsed->format('Y-m-d') !== $value) {
            $this->error($field, "$label is not a real date.");
            return null;
        }
        $nextYear = (int) date('Y') + 1;
        if ($value < '2000-01-01' || $value > "$nextYear-12-31") {
            $this->error($field, "$label must be between 2000 and $nextYear.");
        }
        return $value;
    }

    public function choice(string $field, string $label, array $allowed): ?string
    {
        $value = $this->raw($field);
        if (!in_array($value, $allowed, true)) {
            $this->error($field, $value === '' ? "$label is required." : 'Pick a ' . strtolower($label) . ' from the list.');
            return null;
        }
        return $value;
    }

    /** The ID of an existing row. $table and $key are written in our code, never typed by a visitor. */
    public function existing(string $field, string $label, string $table, string $key): ?int
    {
        $value = $this->raw($field);
        if ($value === '') {
            $this->error($field, "$label is required.");
            return null;
        }
        if (!ctype_digit($value) || !Database::scalar("SELECT 1 FROM `$table` WHERE `$key` = ?", [(int) $value])) {
            $this->error($field, 'Pick a ' . strtolower($label) . ' from the list.');
            return null;
        }
        return (int) $value;
    }

    public function zip(string $field, string $label): ?string
    {
        $value = $this->raw($field);
        if (!preg_match('/^\d{4}$/', $value)) {
            $this->error($field, $value === '' ? "$label is required." : "$label must be 4 digits, like 4116.");
            return $value === '' ? null : $value;
        }
        return $value;
    }
}
