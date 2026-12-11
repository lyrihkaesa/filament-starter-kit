<?php

declare(strict_types=1);

use App\Filament\Resources\Activities\Pages\ManageActivities;
use App\Models\Activity;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Support\Activity\ActivitySubjectType;
use Spatie\Permission\PermissionRegistrar;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function (): void {
    resolve(PermissionRegistrar::class)->forgetCachedPermissions();

    $adminRole = Role::findOrCreate('admin', 'web');
    $memberRole = Role::findOrCreate('member', 'web');

    $viewAnyPermission = Permission::findOrCreate('ViewAny:Activity', 'web');
    $viewPermission = Permission::findOrCreate('View:Activity', 'web');

    $adminRole->givePermissionTo([$viewAnyPermission, $viewPermission]);
    $memberRole->givePermissionTo([$viewAnyPermission, $viewPermission]);

    $this->user = User::factory()->create();
    $this->user->assignRole($adminRole);
});

it('can list activities', function (): void {
    Activity::query()->create([
        'description' => 'updated',
        'subject_type' => ActivitySubjectType::USER,
        'subject_id' => $this->user->id,
        'causer_type' => ActivitySubjectType::USER,
        'causer_id' => $this->user->id,
        'properties' => ['attributes' => ['name' => 'New Name'], 'old' => ['name' => 'Old Name']],
    ]);

    actingAs($this->user);

    livewire(ManageActivities::class)
        ->assertCanSeeTableRecords(Activity::all());
});

it('can view activity details', function (): void {
    $activity = Activity::query()->create([
        'description' => 'updated',
        'subject_type' => ActivitySubjectType::USER,
        'subject_id' => $this->user->id,
        'causer_type' => ActivitySubjectType::USER,
        'causer_id' => $this->user->id,
        'properties' => ['attributes' => ['name' => 'New Name'], 'old' => ['name' => 'Old Name']],
    ]);

    actingAs($this->user);

    livewire(ManageActivities::class)
        ->assertTableActionVisible('view', $activity);
});

it('allows admin to see all activities', function (): void {
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    activity()->causedBy($user1)->log('Activity 1');
    activity()->causedBy($user2)->log('Activity 2');

    actingAs($this->user);

    livewire(ManageActivities::class)
        ->assertSuccessful()
        ->assertSee($user1->name)
        ->assertSee($user2->name);
});

it('restricts members to see only their own activities', function (): void {
    $member1 = User::factory()->create(['name' => 'Member One']);
    $member1->assignRole('member');

    $member2 = User::factory()->create(['name' => 'Member Two']);
    $member2->assignRole('member');

    activity()->causedBy($member1)->log('Activity for 1');
    activity()->causedBy($member2)->log('Activity for 2');

    actingAs($member1);

    livewire(ManageActivities::class)
        ->assertSuccessful()
        ->assertSee('Member One')
        ->assertDontSee('Member Two');
});

it('can filter activities by subject type and subject id', function (): void {
    $targetUser = User::factory()->create(['name' => 'Target User']);
    $otherUser = User::factory()->create(['name' => 'Other User']);

    activity()->performedOn($targetUser)->log('Target Subject Log');
    activity()->performedOn($otherUser)->log('Other Subject Log');

    actingAs($this->user);

    livewire(ManageActivities::class)
        ->filterTable('subject_type', 'user')
        ->filterTable('subject_id', ['value' => (string) $targetUser->id])
        ->assertSuccessful()
        ->assertSee('Target Subject Log')
        ->assertDontSee('Other Subject Log');
});
