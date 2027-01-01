<?php

declare(strict_types=1);

/**
 * Starts PHP's built-in web server for a folder and sends requests to it, like a tiny browser.
 * It remembers cookies. The server stops when the object is gone.
 *
 *     $site = new Site(__DIR__ . '/site');
 *     echo $site->get('/index.php');
 */
final class Site
{
    public readonly string $host;

    /** @var array<string, string> */
    public array $cookies = [];

    /** @var resource */
    private $server;

    public function __construct(string $folder, ?string $router = null)
    {
        $probe = stream_socket_server('tcp://127.0.0.1:0');
        $this->host = stream_socket_get_name($probe, false);
        fclose($probe);
        $sessions = sys_get_temp_dir() . '/php101-sessions';
        is_dir($sessions) || @mkdir($sessions);
        $command = [PHP_BINARY, '-d', 'display_errors=1', '-d', 'html_errors=0', '-d', 'error_reporting=-1',
            '-d', 'date.timezone=UTC', '-d', 'expose_php=0', '-d', 'output_buffering=4096',
            '-d', "session.save_path=$sessions", '-S', $this->host, '-t', $folder];
        if ($router !== null) {
            $command[] = $router;
        }
        $nothing = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
        $this->server = proc_open($command, [['file', $nothing, 'r'], ['file', $nothing, 'w'], ['file', $nothing, 'w']], $pipes);
        for ($try = 0; $try < 200; $try++) {
            if ($socket = @fsockopen('tcp://' . $this->host, timeout: 1)) {
                fclose($socket);

                return;
            }
            usleep(25_000);
        }
        throw new RuntimeException('The web server did not start.');
    }

    public function __destruct()
    {
        proc_terminate($this->server);
        proc_close($this->server);
    }

    /** @param array<string, string> $headers */
    public function get(string $path, array $headers = []): Answer
    {
        return $this->send('GET', $path, $headers);
    }

    /**
     * @param array<string, mixed> $fields
     * @param array<string, string> $headers
     */
    public function post(string $path, array $fields = [], array $headers = []): Answer
    {
        return $this->send('POST', $path, ['Content-Type' => 'application/x-www-form-urlencoded', ...$headers], http_build_query($fields));
    }

    /**
     * Sends a form with one file, as a browser would.
     *
     * @param array<string, string> $fields
     */
    public function upload(string $path, string $field, string $fileName, string $content, string $type, array $fields = []): Answer
    {
        $line = 'book-' . bin2hex(random_bytes(8));
        $body = '';
        foreach ($fields as $name => $value) {
            $body .= "--$line\r\nContent-Disposition: form-data; name=\"$name\"\r\n\r\n$value\r\n";
        }
        $body .= "--$line\r\nContent-Disposition: form-data; name=\"$field\"; filename=\"$fileName\"\r\n"
            . "Content-Type: $type\r\n\r\n$content\r\n--$line--\r\n";

        return $this->send('POST', $path, ['Content-Type' => "multipart/form-data; boundary=$line"], $body);
    }

    /** @param array<string, string> $headers */
    public function send(string $method, string $path, array $headers = [], string $body = ''): Answer
    {
        $headers = ['Host' => 'localhost', ...$headers, 'Connection' => 'close'];
        if ($this->cookies !== []) {
            $headers['Cookie'] = implode('; ', array_map(fn ($name, $value) => "$name=$value", array_keys($this->cookies), $this->cookies));
        }
        if ($body !== '') {
            $headers['Content-Length'] = (string) strlen($body);
        }
        $request = "$method $path HTTP/1.1\r\n";
        foreach ($headers as $name => $value) {
            $request .= "$name: $value\r\n";
        }
        $socket = fsockopen('tcp://' . $this->host, timeout: 5);
        fwrite($socket, "$request\r\n$body");
        $answer = new Answer((string) stream_get_contents($socket));
        fclose($socket);
        foreach ($answer->all('Set-Cookie') as $cookie) {
            [$pair] = explode(';', $cookie);
            [$name, $value] = explode('=', $pair, 2);
            if ($value === '' || $value === 'deleted') {
                unset($this->cookies[$name]);
            } else {
                $this->cookies[$name] = $value;
            }
        }

        return $answer;
    }
}

final readonly class Answer implements Stringable
{
    public int $status;
    public string $statusLine;
    public string $body;

    /** @var list<array{string, string}> */
    private array $headers;

    public function __construct(string $raw)
    {
        [$head, $this->body] = explode("\r\n\r\n", $raw, 2) + [1 => ''];
        $lines = explode("\r\n", $head);
        $this->statusLine = array_shift($lines);
        $this->status = (int) (explode(' ', $this->statusLine)[1] ?? 0);
        $this->headers = array_map(fn (string $line): array => explode(': ', $line, 2) + [1 => ''], $lines);
    }

    /** @return list<string> */
    public function all(string $name): array
    {
        $found = array_filter($this->headers, fn (array $h): bool => strcasecmp($h[0], $name) === 0);

        return array_column($found, 1);
    }

    public function header(string $name): string
    {
        return $this->all($name)[0] ?? '';
    }

    /** The status, the headers worth seeing, and the body. */
    public function __toString(): string
    {
        $boring = ['host', 'date', 'connection', 'x-powered-by'];
        $lines = [$this->statusLine];
        foreach ($this->headers as [$name, $value]) {
            if (!in_array(strtolower($name), $boring, true)) {
                $lines[] = "$name: $value";
            }
        }

        return implode("\n", $lines) . ($this->body === '' ? '' : "\n\n" . rtrim($this->body)) . "\n";
    }
}
