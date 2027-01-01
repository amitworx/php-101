<?php

declare(strict_types=1);

final class Logger
{
    public function log(string $line): void { echo "log: $line\n"; }
}

final class Mailer
{
    public function __construct(private readonly Logger $logger) {}

    public function send(string $to): void { $this->logger->log("mail to $to"); }
}

final class SignUp
{
    public function __construct(
        private readonly Mailer $mailer,
        private readonly Logger $logger,
    ) {}

    public function run(string $email): void
    {
        $this->logger->log("new member $email");
        $this->mailer->send($email);
    }
}

function build(string $class): object
{
    $needs = new ReflectionClass($class)->getConstructor()?->getParameters() ?? [];
    $parts = array_map(fn (ReflectionParameter $p): object => build($p->getType()->getName()), $needs);

    return new $class(...$parts);
}

build(SignUp::class)->run('asha@example.com');
