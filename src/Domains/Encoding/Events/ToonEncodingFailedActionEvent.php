<?php

declare(strict_types=1);

namespace RefactorCircus\ThriftToken\Domains\Encoding\Events;

use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use Throwable;

/**
 * Data could not be encoded as TOON. Carries the exception, which still reaches
 * the caller.
 */
final class ToonEncodingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;

    public function __construct(
        public Throwable $exception,
    ) {}
}
