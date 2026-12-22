<?php

namespace VendorName\Skeleton\Tests;

class SkeletonCommandTest extends TestCase
{
    public function test_the_bot_replies(): void
    {
        $this->say('!skeleton')->assertMessageSent('Hello world!');
    }
}
