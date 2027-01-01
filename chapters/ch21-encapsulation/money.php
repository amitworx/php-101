<?php

declare(strict_types=1);

final readonly class Money
{
    private function __construct(
        public int $minor,
        public string $currency,
    ) {}

    public static function inr(int $paise): self
    {
        return new self($paise, 'INR');
    }

    public static function eur(int $cents): self
    {
        return new self($cents, 'EUR');
    }

    public function plus(self $other): self
    {
        if ($other->currency !== $this->currency) {
            throw new DomainException("Can't add $other->currency to $this->currency.");
        }

        return new self($this->minor + $other->minor, $this->currency);
    }

    public function times(int $factor): self
    {
        return new self($this->minor * $factor, $this->currency);
    }

    public function format(): string
    {
        return sprintf('%s %s', $this->currency, number_format($this->minor / 100, 2));
    }
}

$total = Money::inr(79900)->times(2)->plus(Money::inr(5000));
echo $total->format(), "\n";

try {
    echo Money::inr(100)->plus(Money::eur(100))->format(), "\n";
} catch (DomainException $problem) {
    echo $problem->getMessage(), "\n";
}
