<?php

declare(strict_types=1);

namespace Cms;

use finfo;
use InvalidArgumentException;

final readonly class Pictures
{
    private const array TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    private const int MOST_BYTES = 2_000_000;

    public function __construct(private string $folder) {}

    /**
     * @param array<string, mixed>|null $file one entry of $_FILES
     * @return ?string the new name, or null if no file was chosen
     */
    public function store(?array $file): ?string
    {
        if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > self::MOST_BYTES) {
            throw new InvalidArgumentException('The picture is too large, or it did not arrive completely.');
        }
        $type = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $ending = self::TYPES[$type] ?? null;
        if ($ending === null || getimagesize($file['tmp_name']) === false) {
            throw new InvalidArgumentException('Please choose a JPEG, PNG or WebP picture.');
        }
        $name = bin2hex(random_bytes(16)) . ".$ending";
        if (!move_uploaded_file($file['tmp_name'], "$this->folder/$name")) {
            throw new InvalidArgumentException('The picture could not be saved.');
        }

        return $name;
    }

    public function send(string $name): Response
    {
        $path = "$this->folder/$name";
        if (preg_match('/^[0-9a-f]{32}\.(jpg|png|webp)$/D', $name, $m) !== 1 || !is_file($path)) {
            throw new HttpError(404, 'There is no such picture.');
        }

        return new Response((string) file_get_contents($path), 200, [
            'Content-Type' => (string) array_search($m[1], self::TYPES, true),
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
