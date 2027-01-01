<?php

declare(strict_types=1);

final readonly class PhotoStore
{
    private const array ALLOWED = ['image/jpeg' => 'jpg', 'image/png' => 'png'];

    public function __construct(
        private string $folder,
        private int $maxBytes = 2_000_000,
    ) {}

    /**
     * Checks an entry of $_FILES and moves the file to the private folder.
     *
     * @param array<string, mixed>|null $file
     * @return string the new name
     */
    public function save(?array $file): string
    {
        $error = is_int($file['error'] ?? null) ? $file['error'] : UPLOAD_ERR_NO_FILE;
        match ($error) {
            UPLOAD_ERR_OK => null,
            UPLOAD_ERR_NO_FILE => throw new DomainException('Please choose a photo.'),
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => throw new DomainException('This photo is too large.'),
            UPLOAD_ERR_PARTIAL => throw new DomainException('The upload was interrupted. Please try again.'),
            default => throw new RuntimeException("Upload failed with error $error."),
        };

        $path = $file['tmp_name'];
        if (filesize($path) > $this->maxBytes) {
            throw new DomainException('This photo is too large.');
        }

        $type = new finfo(FILEINFO_MIME_TYPE)->file($path);
        $ending = self::ALLOWED[$type] ?? throw new DomainException('Please send a JPEG or PNG photo.');
        if (getimagesize($path) === false) {
            throw new DomainException('This photo seems to be damaged.');
        }

        $name = bin2hex(random_bytes(16)) . ".$ending";
        if (!move_uploaded_file($path, "$this->folder/$name")) {
            throw new RuntimeException('The photo could not be saved.');
        }

        return $name;
    }

    /** The full path, or null when there's no such photo. */
    public function find(string $name): ?string
    {
        $path = "$this->folder/$name";

        return preg_match('/^[a-f0-9]{32}\.(jpg|png)$/D', $name) === 1 && is_file($path) ? $path : null;
    }
}
