<?php

declare(strict_types=1);

require __DIR__ . '/../guestbook/bootstrap.php';

use GuestBook\Entries;
use GuestBook\Entry;
use GuestBook\GuestBookController;
use GuestBook\SignGuestBook;
use GuestBook\View;
use Nyholm\Psr7\Factory\Psr17Factory;

// 1. index.php makes the request object, App finds the method, the controller reads the fields and checks
//    the token, SignGuestBook checks and creates the Entry, JsonEntries writes it.
// 2. Entries and JsonEntries get a method count(), the controller a method count(), and App a route.

// 3. The same interface, a different storage.
final class ArrayEntries implements Entries
{
    /** @var list<Entry> */
    private array $all = [];

    public function add(Entry $entry): void
    {
        $this->all[] = $entry;
    }

    public function latest(int $limit): array
    {
        return array_slice(array_reverse($this->all), 0, $limit);
    }
}
$entries = new ArrayEntries();
$factory = new Psr17Factory();
$controller = new GuestBookController(
    $entries,
    new SignGuestBook($entries, fn () => new DateTimeImmutable('2027-01-15')),
    new View(__DIR__ . '/../guestbook/templates'),
    $factory,
    'Test book',
);
$request = $factory->createServerRequest('POST', '/')->withAttribute('token', 'abc');

$bad = $controller->sign($request->withParsedBody(['token' => 'abc', 'name' => '', 'text' => 'Hi']));
assert($bad->getStatusCode() === 422 && str_contains((string) $bad->getBody(), 'Please tell us your name.'));

$good = $controller->sign($request->withParsedBody(['token' => 'abc', 'name' => 'Ben', 'text' => 'Hi']));
assert($good->getStatusCode() === 303 && $entries->latest(5)[0]->name === 'Ben');

$foreign = $controller->sign($request->withParsedBody(['token' => 'wrong', 'name' => 'Eve', 'text' => 'Hi']));
assert($foreign->getStatusCode() === 403 && count($entries->latest(5)) === 1);

// 4. Call it in SignGuestBook, next to the other checks for the text.
function tooManyLinks(string $text): bool
{
    return preg_match_all('~https?://|www\.~i', $text) > 2;
}
assert(!tooManyLinks('See https://a.example'));
assert(tooManyLinks('http://a.example http://b.example www.c.example'));

echo "All checks passed.\n";
