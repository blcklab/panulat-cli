<?php

declare(strict_types=1);

namespace Panulat\Cli;

use Panulat\Config\ConfigLoader;
use Panulat\Config\Env;
use Panulat\Console\ConfigCacheCommand;
use Panulat\Console\ConsoleApplication;
use Panulat\Console\ContainerCacheCommand;
use Panulat\Console\DbSeedCommand;
use Panulat\Console\MigrateCommand;
use Panulat\Console\OptimizeClearCommand;
use Panulat\Console\OptimizeCommand;
use Panulat\Console\PerformanceCheckCommand;
use Panulat\Console\RouteCacheCommand;
use Panulat\Support\Translator;

final class BlackApplication
{
    /** @param list<string> $argv */
    public static function run(array $argv, ?string $basePath = null): int
    {
        $basePath = self::basePath($basePath);

        (new Env())->load($basePath . '/.env');

        $translator = Translator::fromConfig($basePath, (new ConfigLoader($basePath))->load(false));
        $console = new ConsoleApplication($translator);

        self::registerCoreCommands($console, $basePath);
        ScaffoldingCommands::register($console, $basePath);
        self::registerAliases($console);

        return $console->run($argv);
    }

    private static function registerCoreCommands(ConsoleApplication $console, string $basePath): void
    {
        $console->add(new ConfigCacheCommand($basePath));
        $console->add(new RouteCacheCommand($basePath));
        $console->add(new ContainerCacheCommand($basePath));
        $console->add(new OptimizeCommand($basePath));
        $console->add(new OptimizeClearCommand($basePath));
        $console->add(new PerformanceCheckCommand($basePath));
        $console->add(new MigrateCommand($basePath));
        $console->add(new DbSeedCommand($basePath));
    }

    private static function registerAliases(ConsoleApplication $console): void
    {
        $console->alias('tala', 'list');
        $console->alias('lipat', 'migrate');
        $console->alias('punla', 'db:seed');
        $console->alias('hasa', 'optimize');
        $console->alias('linis', 'optimize:clear');
        $console->alias('suri:bilis', 'performance:check');
    }

    private static function basePath(?string $basePath): string
    {
        if (is_string($basePath) && $basePath !== '') {
            return rtrim($basePath, '/\\');
        }

        $cwd = getcwd();

        if ($cwd !== false) {
            return rtrim($cwd, '/\\');
        }

        return dirname(__DIR__, 4);
    }
}
