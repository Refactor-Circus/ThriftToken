<?php

declare(strict_types=1);

namespace RefactorCircus\ThriftToken\Domains\Decoding\Events;

use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use Throwable;

/**
 * Data could not be decoded from TOON. Carries the exception, which still reaches
 * the caller, and the length of the TOON.
 */
final class ToonDecodingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;

    public function __construct(
        public Throwable $exception,
        public int $characters,
    ) {}
}
