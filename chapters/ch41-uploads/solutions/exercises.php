<?php

declare(strict_types=1);

// 1. It can differ from form to form, it's visible in the code, and it can be tested.

// 2. Both kinds of slashes end a folder name.
function displayName(string $name): string
{
    $name = mb_scrub($name);
    $last = preg_replace('~^.*[/\\\\]~su', '', $name);
    $clean = preg_replace('/\p{C}+/u', '', $last);

    return $clean === '' ? 'file' : mb_substr($clean, 0, 100);
}
assert(displayName('../../evil.php') === 'evil.php');
assert(displayName('C:\\Users\\me\\summer photo.jpg') === 'summer photo.jpg');
assert(displayName("a\r\nb.txt") === 'ab.txt' && displayName('/') === 'file');
assert(mb_strlen(displayName(str_repeat('ä', 300))) === 100);

// 3. PHP has a function for it, and here's how it works inside.
function bytes(string $setting): int
{
    $factor = match (strtoupper(substr($setting, -1))) {
        'K' => 1024,
        'M' => 1024 ** 2,
        'G' => 1024 ** 3,
        default => 1,
    };

    return (int) $setting * $factor;
}
assert(bytes('2M') === 2_097_152 && bytes('512K') === 524_288 && bytes('100') === 100);
assert(bytes('2M') === ini_parse_quantity('2M'));

// 4. Both look at the content, and neither looks at the name.
function looksLikePdf(string $content): bool
{
    $signature = str_starts_with($content, '%PDF-');
    $detected = new finfo(FILEINFO_MIME_TYPE)->buffer($content) === 'application/pdf';

    return $signature && $detected;
}
assert(looksLikePdf("%PDF-1.7\n") && !looksLikePdf('<?php echo 1;'));

echo "All checks passed.\n";
