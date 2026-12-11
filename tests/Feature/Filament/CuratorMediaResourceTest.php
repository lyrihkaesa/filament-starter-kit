<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Filament\Pages\Media\EditMedia;
use App\Models\CuratorMedia;
use App\Models\Permission;
use App\Models\Post;
use App\Models\User;
use Awcodes\Curator\Resources\Media\Pages\ListMedia;
use Filament\Actions\DeleteAction;
use Livewire\Livewire;

beforeEach(function (): void {
    $user = User::factory()->create();

    Permission::findOrCreate('ViewAny:CuratorMedia');
    Permission::findOrCreate('View:CuratorMedia');
    Permission::findOrCreate('Update:CuratorMedia');
    Permission::findOrCreate('DeleteOwn:CuratorMedia');

    $user->givePermissionTo(['ViewAny:CuratorMedia', 'View:CuratorMedia', 'Update:CuratorMedia', 'DeleteOwn:CuratorMedia']);

    $this->actingAs($user);
});

it('disables deleting used curator media from the table', function (): void {
    /** @var User $user */
    $user = auth()->user();

    $media = CuratorMedia::factory()->create([
        'created_by' => $user->id,
    ]);
    $post = Post::factory()->create([
        'thumbnail_curator_id' => $media->getKey(),
    ]);

    Livewire::test(ListMedia::class)
        ->assertTableActionDisabled(DeleteAction::class, $media);
});

it('disables deleting used curator media from the edit page', function (): void {
    /** @var User $user */
    $user = auth()->user();

    $media = CuratorMedia::factory()->create([
        'created_by' => $user->id,
    ]);
    $post = Post::factory()->create([
        'thumbnail_curator_id' => $media->getKey(),
    ]);

    $page = resolve(EditMedia::class);
    $page->record = $media;

    expect($page->getSubheading())->toBe($media->getDeletionBlockedMessage());
});

it('slugifies media name when updating media from edit page', function (): void {
    /** @var User $user */
    $user = auth()->user();

    $media = CuratorMedia::factory()->create([
        'created_by' => $user->id,
        'name' => 'original-name',
    ]);

    Livewire::test(EditMedia::class, [
        'record' => $media->getRouteKey(),
    ])
        ->fillForm([
            'name' => 'Media Hero Banner',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($media->refresh()->name)->toBe('media-hero-banner');
});
