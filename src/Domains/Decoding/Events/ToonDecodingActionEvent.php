<?php

declare(strict_types=1);

namespace RefactorCircus\ThriftToken\Domains\Decoding\Events;

use Illuminate\Foundation\Events\Dispatchable;
use RefactorCircus\Keystone\Contracts\ActionStartingEvent;

/**
 * Data is about to be decoded from TOON.
 * `$characters` is the length of the TOON.
 */
final class ToonDecodingActionEvent implements ActionStartingEvent
{
    use Dispatchable;

    public function __construct(
        public int $characters,
    ) {}
}
