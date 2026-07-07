<?php

declare(strict_types=1);

namespace Panulat\Cli;

use Panulat\Cli\Commands\MakeControllerCommand;
use Panulat\Cli\Commands\MakeMiddlewareCommand;
use Panulat\Cli\Commands\MakeMigrationCommand;
use Panulat\Cli\Commands\MakeModelCommand;
use Panulat\Cli\Commands\MakeResourceCommand;
use Panulat\Cli\Commands\MakeSeederCommand;
use Panulat\Console\ConsoleApplication;

final class ScaffoldingCommands
{
    public static function register(ConsoleApplication $console, string $basePath): void
    {
        $console->add(new MakeControllerCommand($basePath));
        $console->add(new MakeMiddlewareCommand($basePath));
        $console->add(new MakeMigrationCommand($basePath));
        $console->add(new MakeModelCommand($basePath));
        $console->add(new MakeResourceCommand($basePath));
        $console->add(new MakeSeederCommand($basePath));

        $console->alias('likha:controller', 'make:controller');
        $console->alias('likha:middleware', 'make:middleware');
        $console->alias('likha:model', 'make:model');
        $console->alias('likha:resource', 'make:resource');
        $console->alias('likha:migration', 'make:migration');
        $console->alias('likha:seeder', 'make:seeder');
    }
}
