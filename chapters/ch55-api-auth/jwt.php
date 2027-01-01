<?php

declare(strict_types=1);

final readonly class Jwt
{
    public function __construct(private string $secret, private string $issuer, private string $audience)
    {
        if (strlen($secret) < 32) {
            throw new InvalidArgumentException('The secret is too short.');
        }
    }

    /** @param array<string, mixed> $claims */
    public function sign(string $user, int $now, int $seconds, array $claims = []): string
    {
        $head = self::encode(json_encode(['typ' => 'JWT', 'alg' => 'HS256']));
        $body = self::encode(json_encode([
            'iss' => $this->issuer, 'aud' => $this->audience, 'sub' => $user,
            'iat' => $now, 'exp' => $now + $seconds, ...$claims,
        ], JSON_THROW_ON_ERROR));

        return "$head.$body." . self::encode(hash_hmac('sha256', "$head.$body", $this->secret, true));
    }

    /** @return array<string, mixed>|null */
    public function check(string $token, int $now): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }
        [$head, $body, $signature] = $parts;
        $expected = hash_hmac('sha256', "$head.$body", $this->secret, true);
        if (!hash_equals($expected, self::decode($signature))) {
            return null;
        }
        $header = json_decode(self::decode($head), true);
        $claims = json_decode(self::decode($body), true);
        $valid = ($header['alg'] ?? '') === 'HS256'
            && ($claims['iss'] ?? '') === $this->issuer
            && ($claims['aud'] ?? '') === $this->audience
            && ($claims['exp'] ?? 0) > $now;

        return $valid ? $claims : null;
    }

    private static function encode(string $bytes): string
    {
        return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '=');
    }

    private static function decode(string $text): string
    {
        return (string) base64_decode(strtr($text, '-_', '+/'), true);
    }
}

$jwt = new Jwt(str_repeat('only-for-this-demo-', 2), 'https://login.example.com', 'https://api.example.com');
$token = $jwt->sign('user-7', now: 1000, seconds: 900, claims: ['scope' => 'orders:read']);

echo base64_decode(explode('.', $token)[1]), "\n\n";
echo $jwt->check($token, now: 1500)['sub'], "\n";
var_dump($jwt->check($token, now: 2000));

[$head, , $signature] = explode('.', $token);
$forged = base64_encode('{"iss":"https://login.example.com","aud":"https://api.example.com","sub":"admin","exp":9999999999}');
var_dump($jwt->check("$head.$forged.$signature", now: 1500));
