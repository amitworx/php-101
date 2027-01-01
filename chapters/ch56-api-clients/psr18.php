<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7\Response;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final class WeatherUnavailable extends RuntimeException {}

final readonly class WeatherClient
{
    public function __construct(
        private ClientInterface $http,
        private RequestFactoryInterface $requests,
        private string $baseUrl,
        #[SensitiveParameter] private string $key,
    ) {}

    public function temperature(string $city): float
    {
        $request = $this->requests->createRequest('GET', $this->baseUrl . '/now?' . http_build_query(['city' => $city]))
            ->withHeader('Authorization', "Bearer $this->key");
        try {
            $response = $this->http->sendRequest($request);
        } catch (ClientExceptionInterface $problem) {
            throw new WeatherUnavailable('We could not reach the weather service.', previous: $problem);
        }
        $data = json_decode((string) $response->getBody(), true);
        if ($response->getStatusCode() !== 200 || !is_numeric($data['celsius'] ?? null)) {
            throw new WeatherUnavailable("Unexpected answer with status {$response->getStatusCode()}.");
        }

        return (float) $data['celsius'];
    }
}

/** For tests: answers from a list, and remembers the requests. */
final class FakeHttp implements ClientInterface
{
    public ?RequestInterface $last = null;

    public function __construct(private readonly ResponseInterface $answer) {}

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $this->last = $request;

        return $this->answer;
    }
}

$http = new FakeHttp(new Response(200, [], '{"celsius": 31.5}'));
$weather = new WeatherClient($http, new Psr17Factory(), 'https://weather.example', 'secret');
echo $weather->temperature('New Delhi'), " degrees\n";
echo $http->last->getUri(), "\n";

$broken = new WeatherClient(new FakeHttp(new Response(200, [], '<h1>Maintenance</h1>')), new Psr17Factory(), 'https://weather.example', 'secret');
try {
    $broken->temperature('Pune');
} catch (WeatherUnavailable $problem) {
    echo $problem->getMessage(), "\n";
}
