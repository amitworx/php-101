<?php

declare(strict_types=1);

final class Newsletter
{
    public function __construct(
        private readonly string $sender,
        private readonly int $batchSize = 50,
    ) {}

    public function send(string $subject): int { return $this->batchSize; }

    private function log(): void {}
}

$class = new ReflectionClass(Newsletter::class);

echo $class->getShortName(), $class->isFinal() ? " is final\n" : " is open\n";

foreach ($class->getConstructor()->getParameters() as $parameter) {
    $default = $parameter->isDefaultValueAvailable() ? $parameter->getDefaultValue() : 'required';
    echo "- \${$parameter->getName()}: {$parameter->getType()}, $default\n";
}

foreach ($class->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
    echo "- {$method->getName()}()\n";
}
