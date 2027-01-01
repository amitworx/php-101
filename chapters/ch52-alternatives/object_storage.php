<?php

declare(strict_types=1);

interface FileStore
{
    public function put(string $name, string $content): void;
    public function get(string $name): ?string;

    /** An address that works only until the given time. */
    public function temporaryUrl(string $name, DateTimeImmutable $until): string;
}

final readonly class LocalFiles implements FileStore
{
    public function __construct(private string $folder, private string $baseUrl, private string $secret) {}

    public function put(string $name, string $content): void
    {
        $path = $this->path($name);
        is_dir(dirname($path)) || mkdir(dirname($path), recursive: true);
        file_put_contents($path, $content);
    }

    public function get(string $name): ?string
    {
        $path = $this->path($name);

        return is_file($path) ? (string) file_get_contents($path) : null;
    }

    public function temporaryUrl(string $name, DateTimeImmutable $until): string
    {
        $expires = $until->getTimestamp();

        return "$this->baseUrl/$name?expires=$expires&signature=" . $this->sign($name, $expires);
    }

    public function isValid(string $name, int $expires, string $signature, int $now): bool
    {
        return $now < $expires && hash_equals($this->sign($name, $expires), $signature);
    }

    private function sign(string $name, int $expires): string
    {
        return hash_hmac('sha256', "$name|$expires", $this->secret);
    }

    private function path(string $name): string
    {
        if (preg_match('~^[\w-]+(/[\w-]+)*\.\w+$~D', $name) !== 1) {
            throw new InvalidArgumentException("\"$name\" isn't a good name.");
        }

        return "$this->folder/$name";
    }
}

$store = new LocalFiles(__DIR__ . '/out_files', 'https://files.example', 'only-for-this-demo');
$store->put('invoices/17.pdf', '%PDF-1.7 ...');
echo strlen((string) $store->get('invoices/17.pdf')), " bytes\n";

$url = $store->temporaryUrl('invoices/17.pdf', new DateTimeImmutable('@1800000600'));
echo substr($url, 0, 77), "...\n";
parse_str((string) parse_url($url, PHP_URL_QUERY), $q);
var_dump($store->isValid('invoices/17.pdf', (int) $q['expires'], $q['signature'], now: 1800000000));
var_dump($store->isValid('invoices/18.pdf', (int) $q['expires'], $q['signature'], now: 1800000000));
var_dump($store->isValid('invoices/17.pdf', (int) $q['expires'], $q['signature'], now: 1800000601));

unlink(__DIR__ . '/out_files/invoices/17.pdf');
rmdir(__DIR__ . '/out_files/invoices');
rmdir(__DIR__ . '/out_files');
