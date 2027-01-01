<?php

declare(strict_types=1);

final class NotAllowedUrl extends InvalidArgumentException {}

final readonly class UrlGuard
{
    /** @param Closure(string): list<string> $resolve turns a host name into IP addresses */
    public function __construct(private Closure $resolve) {}

    /** @return array{host: string, ip: string} connect to exactly this IP address */
    public function check(string $url): array
    {
        $parts = parse_url($url);
        if ($parts === false || ($parts['scheme'] ?? '') !== 'https' || isset($parts['user']) || ($parts['port'] ?? 443) !== 443) {
            throw new NotAllowedUrl('Only normal https addresses are allowed.');
        }
        $host = trim($parts['host'] ?? '', '[]');
        $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : ($this->resolve)($host);
        if ($ips === []) {
            throw new NotAllowedUrl('This host does not exist.');
        }
        foreach ($ips as $ip) {
            if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE)) {
                throw new NotAllowedUrl("$host leads into a private network.");
            }
        }

        return ['host' => $host, 'ip' => $ips[0]];
    }
}

$names = ['news.example' => ['93.184.215.14'], 'sneaky.example' => ['10.0.0.5']];
$guard = new UrlGuard(fn (string $host): array => $names[$host] ?? []);

foreach (['https://news.example/a', 'http://news.example/', 'https://sneaky.example/', 'https://127.0.0.1/', 'https://[::1]/', 'file:///etc/passwd', 'https://169.254.169.254/'] as $url) {
    try {
        $result = $guard->check($url)['ip'];
    } catch (NotAllowedUrl $problem) {
        $result = $problem->getMessage();
    }
    echo str_pad($url, 26), $result, "\n";
}
