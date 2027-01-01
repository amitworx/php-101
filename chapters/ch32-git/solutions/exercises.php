<?php

declare(strict_types=1);

// 1. git switch -c one, change, commit; git switch main, git switch -c two, change, commit;
//    git merge one. Edit the file, git add, git commit.
// 2. For example: "fix" becomes "Show an error when the basket is empty".

// 3. Everything to the right of the changed number starts again at zero.
function nextVersion(string $version, string $bump): string
{
    [$major, $minor, $patch] = array_map(intval(...), explode('.', $version));

    return match ($bump) {
        'major' => ($major + 1) . '.0.0',
        'minor' => "$major." . ($minor + 1) . '.0',
        'patch' => "$major.$minor." . ($patch + 1),
        default => throw new InvalidArgumentException("Unknown step \"$bump\"."),
    };
}
assert(nextVersion('1.3.2', 'patch') === '1.3.3');
assert(nextVersion('1.3.2', 'minor') === '1.4.0');
assert(nextVersion('1.3.2', 'major') === '2.0.0');

// 4. A rough net. Real tools are gitleaks and GitHub's own secret scanning.
function looksSecret(string $line): bool
{
    return preg_match('/(key|secret|token|password)\w*["\']?\s*[=:]\s*["\']?[^\s"\']+/i', $line) === 1;
}
assert(looksSecret('API_KEY=abc123'));
assert(looksSecret('password = "x"'));
assert(!looksSecret('API_KEY='));
assert(!looksSecret('The key is under the mat.'));

echo "All checks passed.\n";
