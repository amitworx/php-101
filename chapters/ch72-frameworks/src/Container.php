<?php

declare(strict_types=1);

final class Container
{
    /** @var array<string, object> */
    private array $objects = [];

    /** @param array<string, class-string|Closure(self): object> $rules */
    public function __construct(private readonly array $rules = []) {}

    /**
     * @template T of object
     * @param class-string<T> $name
     * @return T
     */
    public function get(string $name): object
    {
        return $this->objects[$name] ??= $this->build($name);
    }

    private function build(string $name): object
    {
        $rule = $this->rules[$name] ?? $name;
        if ($rule instanceof Closure) {
            return $rule($this);
        }
        if ($rule !== $name) {
            return $this->get($rule);
        }
        $arguments = [];
        foreach (new ReflectionClass($name)->getConstructor()?->getParameters() ?? [] as $parameter) {
            $type = $parameter->getType();
            if (!$type instanceof ReflectionNamedType || $type->isBuiltin()) {
                throw new LogicException("I don't know what to use for \${$parameter->getName()} in $name.");
            }
            $arguments[] = $this->get($type->getName());
        }

        return new $name(...$arguments);
    }
}
