<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../../tools/Site.php';

use PHPUnit\Framework\TestCase;

final class CmsTest extends TestCase
{
    private static string $var;
    private static Site $site;

    public static function setUpBeforeClass(): void
    {
        self::$var = sys_get_temp_dir() . '/cms-' . bin2hex(random_bytes(6));
        putenv('CMS_VAR=' . self::$var);
        putenv('CMS_TEST_PASSWORD=only for these tests');
        exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__DIR__ . '/../bin/setup.php') . ' ' . escapeshellarg(self::$var));
        self::$site = new Site(__DIR__ . '/../public', __DIR__ . '/../public/index.php');
    }

    protected function setUp(): void
    {
        self::$site->cookies = [];
    }

    public function testTheWholeWayOfAnArticle(): void
    {
        $this->logIn('asha');
        $address = $this->post('/articles', ['title' => 'We <won>!', 'text' => "What a day.\n\nThanks to all."])->header('Location');
        self::assertStringContainsString('(draft)', self::$site->get($address)->body);

        $this->logIn('ben');
        self::assertSame(404, self::$site->get($address)->status, 'Other authors do not see the draft');
        self::assertSame(404, $this->post($address, ['title' => 'Ha', 'text' => 'ha'])->status);

        $this->logIn('asha');
        self::assertSame(403, $this->post("$address/publish")->status, 'Authors do not publish');

        $this->logIn('cleo');
        self::assertSame(303, $this->post("$address/publish")->status);

        self::$site->cookies = [];
        $page = self::$site->get($address);
        self::assertSame(200, $page->status);
        self::assertStringContainsString('<h1>We &lt;won&gt;!</h1>', $page->body);
        self::assertStringNotContainsString('Change', $page->body);
    }

    public function testVisitorsCannotWrite(): void
    {
        self::assertSame(401, self::$site->get('/articles/new')->status);
        self::assertSame(401, $this->post('/articles', ['title' => 'Hi', 'text' => 'Hi'])->status);
    }

    public function testAFormWithoutTheTokenIsRefused(): void
    {
        $this->logIn('asha');

        self::assertSame(403, self::$site->post('/articles', ['title' => 'Hi', 'text' => 'Hi'])->status);
    }

    public function testAfterFiveWrongPasswordsNobodyGetsIn(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'nobody@example.com', 'password' => 'guess']);
        }
        $pdo = new PDO('sqlite:' . self::$var . '/cms.db');
        $pdo->exec("UPDATE failed_logins SET email = 'ben@example.com' WHERE email = 'nobody@example.com'");

        self::assertSame(422, $this->post('/login', ['email' => 'ben@example.com', 'password' => 'only for these tests'])->status);
        $pdo->exec('DELETE FROM failed_logins');
    }

    public function testPicturesAreCheckedByTheirContent(): void
    {
        $this->logIn('asha');
        $fields = ['csrf' => $this->token(), 'title' => 'With a picture', 'text' => 'Look!'];

        $evil = self::$site->upload('/articles', 'picture', 'photo.png', '<?php echo "ha";', 'image/png', $fields);
        self::assertSame(422, $evil->status);

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $good = self::$site->upload('/articles', 'picture', '../../evil.php', $png, 'text/plain', $fields);
        preg_match('~/pictures/([0-9a-f]{32}\.png)~', self::$site->get($good->header('Location'))->body, $m);
        $picture = self::$site->get("/pictures/$m[1]");
        self::assertSame(['image/png', $png], [$picture->header('Content-Type'), $picture->body]);
        self::assertSame(404, self::$site->get('/pictures/..%2Fcms.db')->status);
    }

    private function logIn(string $name): void
    {
        self::$site->cookies = [];
        $answer = $this->post('/login', ['email' => "$name@example.com", 'password' => 'only for these tests']);
        self::assertSame(303, $answer->status);
    }

    private function token(): string
    {
        preg_match('/name="csrf" value="(\w+)"/', self::$site->get('/login')->body, $m);

        return $m[1];
    }

    /** @param array<string, string> $fields */
    private function post(string $path, array $fields = []): Answer
    {
        return self::$site->post($path, ['csrf' => $this->token(), ...$fields]);
    }
}
