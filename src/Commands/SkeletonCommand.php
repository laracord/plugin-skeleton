<?php

namespace VendorName\Skeleton\Commands;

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
     * @var string
     */
    protected $description = 'The Skeleton command.';

    /**
     * Handle the command.
     */
    public function handle(Message $message, array $args): void
    {
        $this
            ->message('Hello world!')
            ->title('Skeleton')
            ->reply($message);
    }
}
