<?php

namespace VendorName\Skeleton;

use Laracord\Laracord;
use Laracord\Contracts\Plugin;
use VendorName\Skeleton\Commands\SkeletonCommand;

class SkeletonPlugin implements Plugin
{
    /**
     * Register the plugin.
     */
    public function register(Laracord $bot): void
    {
        $bot
            ->registerCommands([
                SkeletonCommand::class,
            ])
            ->registerSlashCommands([
                //
            ])
            ->registerContextMenus([
                //
            ])
            ->registerEvents([
                //
            ])
            ->registerServices([
                //
            ]);
    }
}
