<?php

declare(strict_types=1);

namespace Panulat\Cli\Tests\Unit;

use Panulat\Cli\Commands\MakeSeederCommand;
use PHPUnit\Framework\TestCase;

final class MakeSeederCommandTest extends TestCase
{
    public function testItCreatesSeederClass(): void
    {
        $basePath = sys_get_temp_dir() . '/panulat_cli_make_seeder_' . bin2hex(random_bytes(6));
        mkdir($basePath . '/database/seeders', 0775, true);

        try {
            $command = new MakeSeederCommand($basePath);

            ob_start();
            $exitCode = $command->execute(['Article']);
            ob_end_clean();

            self::assertSame(0, $exitCode);
            self::assertFileExists($basePath . '/database/seeders/ArticleSeeder.php');

            $contents = file_get_contents($basePath . '/database/seeders/ArticleSeeder.php');

            self::assertIsString($contents);
            self::assertStringContainsString('namespace Database\\Seeders;', $contents);
            self::assertStringContainsString('final class ArticleSeeder extends Seeder', $contents);
        } finally {
            $this->removeDirectory($basePath);
        }
    }

    private function removeDirectory(string $directory): void
    {
        if (! is_dir($directory)) {
            return;
        }

        $items = array_diff(scandir($directory) ?: [], ['.', '..']);

        foreach ($items as $item) {
            $path = $directory . '/' . $item;

            if (is_dir($path)) {
                $this->removeDirectory($path);
                continue;
            }

            unlink($path);
        }

        rmdir($directory);
    }
}
