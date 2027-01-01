<?php

// Output varies a little with the PHP version.
declare(strict_types=1);

function attempt(callable $work): string
{
    try {
        $work();

        return 'fine';
    } catch (JsonException | InvalidArgumentException $problem) {
        return 'bad input: ' . $problem->getMessage();
    } catch (Exception $problem) {
        return 'a problem: ' . $problem->getMessage();
    } catch (Error $mistake) {
        return 'a mistake in the code: ' . $mistake->getMessage();
    }
}

echo attempt(fn () => json_decode('{', flags: JSON_THROW_ON_ERROR)), "\n";
echo attempt(fn () => throw new RuntimeException('disk full')), "\n";
echo attempt(fn () => intdiv(1, 0)), "\n";
echo attempt(fn () => strlen()), "\n";
