<?php

declare(strict_types=1);

namespace Panulat\Cli\Tests\Unit;

use Panulat\Cli\ScaffoldingCommands;
use Panulat\Console\ConsoleApplication;
use PHPUnit\Framework\TestCase;

final class ScaffoldingCommandsTest extends TestCase
{
    public function testItRegistersMakeControllerCommand(): void
    {
        $basePath = sys_get_temp_dir() . '/panulat_cli_black_' . bin2hex(random_bytes(6));
        mkdir($basePath . '/app/Controllers', 0775, true);

        try {
            $console = new ConsoleApplication();
            ScaffoldingCommands::register($console, $basePath);

            ob_start();
            $exitCode = $console->run(['black', 'make:controller', 'ArticleController']);
            ob_end_clean();

            self::assertSame(0, $exitCode);
            self::assertFileExists($basePath . '/app/Controllers/ArticleController.php');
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
