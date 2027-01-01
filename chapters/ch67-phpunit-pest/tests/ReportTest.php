<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ReportTest extends TestCase
{
    private string $folder;

    protected function setUp(): void
    {
        $this->folder = sys_get_temp_dir() . '/report-' . bin2hex(random_bytes(6));
        mkdir($this->folder);
    }

    protected function tearDown(): void
    {
        array_map(unlink(...), glob("$this->folder/*"));
        rmdir($this->folder);
    }

    public function testWritesOneLinePerProduct(): void
    {
        $this->writeReport(['Lamp' => 3, 'Mug' => 10]);

        self::assertStringEqualsFile("$this->folder/report.csv", "Lamp;3\nMug;10\n");
    }

    public function testStartsInAnEmptyFolder(): void
    {
        self::assertSame([], glob("$this->folder/*"));
    }

    /** @param array<string, int> $sales */
    private function writeReport(array $sales): void
    {
        foreach ($sales as $product => $pieces) {
            file_put_contents("$this->folder/report.csv", "$product;$pieces\n", FILE_APPEND);
        }
    }
}
