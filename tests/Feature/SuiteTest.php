<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Event;
use RefactorCircus\Keen\Domains\Audit\Models\AuditEntryModel;
use RefactorCircus\Keen\KeenServiceProvider;
use RefactorCircus\Keystone\Contracts\ActionFinishedEvent;
use RefactorCircus\Keystone\Contracts\ActionStartingEvent;
use RefactorCircus\Keystone\Packages\Package;
use RefactorCircus\Keystone\Packages\PackageRegistry;
use RefactorCircus\ThriftToken\Domains\Decoding\Events\ToonDecodingFailedActionEvent;
use RefactorCircus\ThriftToken\Domains\Decoding\Exceptions\ToonDecodeException;
use RefactorCircus\ThriftToken\ThriftToken;

/*
 * With Keystone, Keen and the package itself in the application. Skipped
 * where Keystone cannot be installed.
 */

beforeEach(function (): void {
    app()->register(KeenServiceProvider::class);
    Artisan::call('migrate', ['--path' => dirname((string) (new ReflectionClass(KeenServiceProvider::class))->getFileName(), 2).'/database/migrations', '--realpath' => true]);
})->skip(fn (): bool => ! class_exists(Package::class), 'Needs refactor-circus/keystone.');

it('declares its keen and spotlight features, on by default', function (): void {
    $package = app(PackageRegistry::class)->get('thrift-token');

    expect($package->active('keen'))->toBeTrue()
        ->and($package->active('spotlight'))->toBeTrue()
        ->and($package->features['keen']['everyone'])->toBeTrue();

    config()->set(['thrift-token.audit.enabled' => false, 'thrift-token.spotlight.enabled' => false]);

    expect($package->active('keen'))->toBeFalse()
        ->and($package->active('spotlight'))->toBeFalse();
});

it('names finished events of its own for spotlight', function (): void {
    foreach ((array) config('thrift-token.spotlight.events') as $class => $name) {
        expect(is_subclass_of((string) $class, ActionFinishedEvent::class))->toBeTrue()
            ->and(app(PackageRegistry::class)->for((string) $class)?->key)->toBe('thrift-token')
            ->and(is_string($name) && $name !== '')->toBeTrue();
    }
});

it('has keen record an encode and a decode by length, never the data', function (): void {
    $toon = ThriftToken::encode(['name' => 'Ada']);
    ThriftToken::decode($toon);

    $entries = AuditEntryModel::query()->get();

    expect($entries->pluck('action')->all())->toEqualCanonicalizing(['toon.encoded', 'toon.decoded'])
        ->and($entries->pluck('source')->unique()->all())->toBe(['thrift-token'])
        ->and($entries->pluck('context')->all())->each->toBe(['characters' => mb_strlen($toon)]);
});

it('has keen record nothing while the audit is off', function (): void {
    config()->set('thrift-token.audit.enabled', false);

    ThriftToken::encode(['name' => 'Ada']);

    expect(AuditEntryModel::query()->count())->toBe(0);
});

it('fires a failed event when decoding fails, and lets the exception through', function (): void {
    Event::fake([ToonDecodingFailedActionEvent::class]);

    expect(fn (): mixed => ThriftToken::decode('items[2]: a'))->toThrow(ToonDecodeException::class);

    Event::assertDispatched(ToonDecodingFailedActionEvent::class, fn (ToonDecodingFailedActionEvent $event): bool => $event->characters === 11);
});

it('still encodes when a listener fails', function (): void {
    Event::listen(ActionStartingEvent::class, fn () => throw new RuntimeException('The audit log is gone.'));

    expect(ThriftToken::encode(['name' => 'Ada']))->toBe('name: Ada');
});
