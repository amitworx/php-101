<?php

declare(strict_types=1);

final class ContactForm
{
    public const array TOPICS = ['order' => 'My order', 'product' => 'A product', 'other' => 'Something else'];

    public readonly string $name;
    public readonly string $email;
    public readonly string $topic;
    public readonly string $message;

    /** @var array<string, string> field => what's wrong */
    public readonly array $errors;

    /** @param array<mixed> $input */
    public function __construct(array $input)
    {
        $text = fn (string $field): string => is_string($input[$field] ?? null) ? trim($input[$field]) : '';

        $this->name = preg_replace('/\s+/u', ' ', $text('name')) ?? '';
        $this->email = $text('email');
        $this->topic = $text('topic');
        $this->message = str_replace("\r\n", "\n", $text('message'));

        $this->errors = array_filter([
            'name' => match (true) {
                $this->name === '' => 'Please tell us your name.',
                mb_strlen($this->name) > 80 => 'Please use at most 80 characters.',
                default => null,
            },
            'email' => match (true) {
                $this->email === '' => 'We need your email address to answer you.',
                filter_var($this->email, FILTER_VALIDATE_EMAIL) === false
                    => 'This email address looks incomplete. Example: asha@example.com',
                default => null,
            },
            'topic' => isset(self::TOPICS[$this->topic]) ? null : 'Please choose a topic.',
            'message' => match (true) {
                mb_strlen($this->message) < 10 => 'Please write at least 10 characters.',
                mb_strlen($this->message) > 2000 => 'Please use at most 2000 characters.',
                default => null,
            },
        ]);
    }

    public function isValid(): bool
    {
        return $this->errors === [];
    }
}
