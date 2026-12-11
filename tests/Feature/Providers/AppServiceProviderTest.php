<?php

declare(strict_types=1);

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Intervention\Image\ImageManager;

it('registers ImageManager singleton and image-manager alias', function (): void {
    $manager = resolve(ImageManager::class);

    expect($manager)->toBeInstanceOf(ImageManager::class)
        ->and(resolve('image-manager'))->toBe($manager);
});

it('allows viewApiDocs gate in local environment even for guests', function (): void {
    app()->detectEnvironment(fn (): string => 'local');

    try {
        expect(Gate::forUser(null)->allows('viewApiDocs'))->toBeTrue();
    } finally {
        app()->detectEnvironment(fn (): string => 'testing');
    }
});

it('authorizes viewApiDocs gate in non-local environment based on user role or email', function (string $scenario, bool $expected): void {
    $user = match ($scenario) {
        'guest' => null,
        'regular' => User::factory()->create(),
        'super_admin' => tap(User::factory()->create(), function (User $user): void {
            Role::findOrCreate('super_admin', 'web');
            $user->assignRole('super_admin');
        }),
        'admin_email' => User::query()->where('email', 'admin@example.com')->first()
            ?? User::factory()->create(['email' => 'admin@example.com']),
    };

    expect(Gate::forUser($user)->allows('viewApiDocs'))->toBe($expected);
})->with([
    'guest' => ['guest', false],
    'regular user' => ['regular', false],
    'super_admin role' => ['super_admin', true],
    'admin@example.com' => ['admin_email', true],
]);
