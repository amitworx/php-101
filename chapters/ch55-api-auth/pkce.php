<?php

declare(strict_types=1);

function base64url(string $bytes): string
{
    return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '=');
}

/** A tiny login server, just enough to see the idea. */
final class LoginServer
{
    /** @var array<string, array{client: string, redirect: string, challenge: string, user: string}> */
    private array $codes = [];

    /** Step 1 and 2: the user has logged in and agreed. */
    public function authorize(string $client, string $redirect, string $challenge, string $user): string
    {
        if ([$client, $redirect] !== ['printing-app', 'https://print.example/callback']) {
            throw new DomainException('Unknown app or wrong return address.');
        }
        $code = bin2hex(random_bytes(16));
        $this->codes[$code] = compact('client', 'redirect', 'challenge', 'user');

        return $code;
    }

    /** Step 3 */
    public function token(string $client, string $redirect, string $code, string $verifier): ?string
    {
        $known = $this->codes[$code] ?? null;
        unset($this->codes[$code]); // a code works only once
        if ($known === null || $known['client'] !== $client || $known['redirect'] !== $redirect
            || !hash_equals($known['challenge'], base64url(hash('sha256', $verifier, true)))) {
            return null;
        }

        return "access token for {$known['user']}";
    }
}

$server = new LoginServer();
$redirect = 'https://print.example/callback';

$verifier = base64url(random_bytes(32)); // stays in the app's session
$challenge = base64url(hash('sha256', $verifier, true)); // travels through the browser

$code = $server->authorize('printing-app', $redirect, $challenge, 'user-7');
var_dump($server->token('printing-app', $redirect, $code, 'a guess by a thief'));

$code = $server->authorize('printing-app', $redirect, $challenge, 'user-7');
var_dump($server->token('printing-app', $redirect, $code, $verifier));
var_dump($server->token('printing-app', $redirect, $code, $verifier));
