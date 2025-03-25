<?php

namespace VendorName\Skeleton\Commands;

use Discord\Builders\MessageBuilder;
use Discord\Parts\Channel\Message;
use Laracord\Commands\Command;

class SkeletonCommand extends Command
{
    /**
     * The command name.
     *
     * @var string
     */
    protected $name = 'skeleton';

    /**
     * The command description.
     *
     * @var string|null
     */
    protected $description = 'A skeleton command.';

    /**
     * Handle the command.
     */
    public function handle(Message $message, array $args): void
    {
        $this
            ->message('Pong!')
            ->title('Ping')
            ->reply($message);
    }
}
