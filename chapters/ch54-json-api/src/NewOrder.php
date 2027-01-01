<?php

declare(strict_types=1);

final class InvalidInput extends DomainException
{
    /** @param array<string, string> $errors */
    public function __construct(public readonly array $errors)
    {
        parent::__construct('The input is not valid.');
    }
}

final readonly class NewOrderLine
{
    public function __construct(public int $productId, public int $quantity) {}
}

final readonly class NewOrder
{
    /** @param non-empty-list<NewOrderLine> $lines */
    private function __construct(public string $email, public array $lines, public ?string $note) {}

    public static function fromJson(string $json): self
    {
        $data = json_decode($json, true, 16, JSON_THROW_ON_ERROR);
        $errors = [];
        if (!is_array($data)) {
            throw new InvalidInput(['' => 'must be an object']);
        }

        $email = $data['email'] ?? null;
        if (!is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'must be an email address';
        }
        $note = $data['note'] ?? null;
        if ($note !== null && (!is_string($note) || mb_strlen($note) > 200)) {
            $errors['note'] = 'must be a text of at most 200 characters';
        }
        $lines = $data['lines'] ?? null;
        if (!is_array($lines) || !array_is_list($lines) || $lines === [] || count($lines) > 50) {
            $errors['lines'] = 'must be a list with 1 to 50 entries';
            $lines = [];
        }
        $good = [];
        foreach ($lines as $i => $line) {
            $product = is_array($line) ? $line['product_id'] ?? null : null;
            $quantity = is_array($line) ? $line['quantity'] ?? null : null;
            if (!is_int($product)) {
                $errors["lines/$i/product_id"] = 'must be a whole number';
            }
            if (!is_int($quantity) || $quantity < 1 || $quantity > 99) {
                $errors["lines/$i/quantity"] = 'must be a whole number from 1 to 99';
            }
            if (is_int($product) && is_int($quantity)) {
                $good[] = new NewOrderLine($product, $quantity);
            }
        }
        if ($errors !== []) {
            throw new InvalidInput($errors);
        }

        return new self($email, $good, $note);
    }
}
