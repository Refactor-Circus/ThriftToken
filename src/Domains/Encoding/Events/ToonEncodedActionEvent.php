<?php

declare(strict_types=1);

namespace RefactorCircus\ThriftToken\Domains\Encoding\Events;

use Illuminate\Foundation\Events\Dispatchable;
use RefactorCircus\Keystone\Contracts\ActionFinishedEvent;

/**
 * Data was encoded as TOON. `$characters` is the length of the TOON, which is never
 * carried itself.
 */
final class ToonEncodedActionEvent implements ActionFinishedEvent
{
    use Dispatchable;

    public function __construct(
        public int $characters,
    ) {}
}
