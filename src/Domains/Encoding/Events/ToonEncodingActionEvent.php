<?php

declare(strict_types=1);

namespace RefactorCircus\ThriftToken\Domains\Encoding\Events;

use Illuminate\Foundation\Events\Dispatchable;
use RefactorCircus\Keystone\Contracts\ActionStartingEvent;

/**
 * Data is about to be encoded as TOON.
 */
final class ToonEncodingActionEvent implements ActionStartingEvent
{
    use Dispatchable;
}
