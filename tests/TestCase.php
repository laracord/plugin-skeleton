<?php

namespace VendorName\Skeleton\Tests;

use Illuminate\Contracts\Console\Kernel;
use Laracord\Application;
use Laracord\Testing\TestCase as BaseTestCase;
use VendorName\Skeleton\SkeletonServiceProvider;

abstract class TestCase extends BaseTestCase
{
    /**
     * Create the application.
     */
    public function createApplication(): Application
    {
        $app = Application::configure(basePath: dirname(__DIR__))
            ->withProviders([
                SkeletonServiceProvider::class,
                BotServiceProvider::class,
            ])
            ->create();

        $app->make(Kernel::class)->bootstrap();

        return $app;
    }
}
