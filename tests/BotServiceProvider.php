<?php

namespace VendorName\Skeleton\Tests;

use Laracord\Laracord;
use Laracord\LaracordServiceProvider;
use VendorName\Skeleton\SkeletonPlugin;

class BotServiceProvider extends LaracordServiceProvider
{
    /**
     * Configure the bot instance.
     */
    public function bot(Laracord $bot): Laracord
    {
        return $bot->plugins([
            new SkeletonPlugin,
        ]);
    }
}
