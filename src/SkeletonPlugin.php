<?php

namespace VendorName\Skeleton;

use Laracord\Contracts\Plugin;
use Laracord\Laracord;
use VendorName\Skeleton\Commands\SkeletonCommand;

class SkeletonPlugin implements Plugin
{
    /**
     * Register the plugin with the bot.
     */
    public function register(Laracord $bot): void
    {
        $bot->registerCommands([
            SkeletonCommand::class,
        ]);
    }
}
