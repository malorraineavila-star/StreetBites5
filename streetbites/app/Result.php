<?php
declare(strict_types=1);
defined('SB_ROOT') || exit;

/** What a save or delete returns: worked or not, a message, field errors, and where to go next. */
final class Result
{
    public bool $ok;
    public string $message;
    public array $errors;
    public ?string $goTo;

    private function __construct(bool $ok, string $message, array $errors = [], ?string $goTo = null)
    {
        $this->ok = $ok;
        $this->message = $message;
        $this->errors = $errors;
        $this->goTo = $goTo;
    }

    public static function done(string $message, ?string $goTo = null): self
    {
        return new self(true, $message, [], $goTo);
    }

    public static function fix(Form $form): self
    {
        return new self(false, 'Almost! Fix the red fields.', $form->errors());
    }

    public static function no(string $message): self
    {
        return new self(false, $message);
    }

    public function toArray(): array
    {
        return ['ok' => $this->ok, 'message' => $this->message, 'errors' => (object) $this->errors, 'goTo' => $this->goTo];
    }
}
