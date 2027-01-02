<?php

use RefactorCircus\ThriftToken\Domains\Decoding\Events\ToonDecodedActionEvent;
use RefactorCircus\ThriftToken\Domains\Encoding\Events\ToonEncodedActionEvent;

return [
    /*
    |--------------------------------------------------------------------------
    | Encoder and Decoder Defaults
    |--------------------------------------------------------------------------
    |
    | Defaults used by ThriftToken::encode() and ThriftToken::decode() when
    | no options are passed. Explicit options given by the caller always take
    | precedence.
    |
    | indent_size: spaces per indentation level, for encoding and decoding.
    | delimiter: the document delimiter, "comma", "tab", or "pipe".
    | strict: whether decoding errors on every malformed input (spec §14).
    |
    */
    'indent_size' => 2,
    'delimiter' => 'comma',
    'strict' => true,

    /*
    |--------------------------------------------------------------------------
    | PAO Test Output Override
    |--------------------------------------------------------------------------
    |
    | When enabled, test output from PAO (laravel/pao) will be encoded as
    | TOON instead of JSON. Only takes effect when PAO is installed.
    |
    | Set the THRIFT_TOKEN_PAO_OUTPUT environment variable to "true" to enable.
    |
    */
    'pao_output' => env('THRIFT_TOKEN_PAO_OUTPUT', false),

    /*
    |--------------------------------------------------------------------------
    | Auditing and Analytics
    |--------------------------------------------------------------------------
    |
    | Each encode and decode fires action events with the length of the TOON,
    | never the data. An application that encodes a lot may want these off:
    | auditing writes a row each time.
    | Both need refactor-circus/keystone 4.1 or later, and do nothing without
    | the package they are for.
    |
    | audit.enabled:     Record them in refactor-circus/keen's audit log. On by
    |                    default (THRIFT_TOKEN_AUDIT_ENABLED). With Laravel
    |                    Pennant this is only the starting value of the
    |                    `thrift-token.keen` flag, one for everyone.
    | spotlight.enabled: Track them with refactor-circus/spotlight for
    |                    signed-in users. On by default
    |                    (THRIFT_TOKEN_SPOTLIGHT_ENABLED). With Pennant this is
    |                    only the starting value of `thrift-token.spotlight`.
    | spotlight.events:  The events to track, by class, and the name of each in
    |                    your analytics. Only enums, numbers and booleans are
    |                    stored, never text.
    |
    */
    'audit' => [
        'enabled' => filter_var(env('THRIFT_TOKEN_AUDIT_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
    ],

    'spotlight' => [
        'enabled' => filter_var(env('THRIFT_TOKEN_SPOTLIGHT_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'events' => [
            ToonEncodedActionEvent::class => 'Toon Encoded',
            ToonDecodedActionEvent::class => 'Toon Decoded',
        ],
    ],
];
