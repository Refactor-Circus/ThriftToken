<?php

declare(strict_types=1);

namespace RefactorCircus\ThriftToken\Domains\Decoding\Events;

use Illuminate\Foundation\Events\Dispatchable;
use RefactorCircus\Keystone\Contracts\ActionFinishedEvent;

/**
 * Data was decoded from TOON. `$characters` is the length of the TOON, which is never
 * carried itself.
 */
final class ToonDecodedActionEvent implements ActionFinishedEvent
{
    use Dispatchable;

    public function __construct(
        public int $characters,
    ) {}
}
