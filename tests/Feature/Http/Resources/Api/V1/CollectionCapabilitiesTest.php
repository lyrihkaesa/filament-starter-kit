<?php

declare(strict_types=1);

use App\Http\Resources\Api\V1\PostCollection;
use App\Http\Resources\Api\V1\UserCollection;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

it('falls back to false item capabilities in PostCollection when not explicitly provided', function (): void {
    $post = Post::factory()->create();
    $post->setRelation('thumbnailCurator', null);

    $items = (new PostCollection(collect([$post])))->toArray(Request::create('/api/v1/posts'));

    expect($items)->toHaveCount(1)
        ->and($items[0]['can'])->toBe([
            'view' => false,
            'update' => false,
            'delete' => false,
        ]);
});

it('falls back to false item capabilities in UserCollection when not explicitly provided', function (): void {
    $user = User::factory()->create();
    $user->setRelation('avatarMedia', null);

    $items = (new UserCollection(collect([$user])))->toArray(Request::create('/api/v1/users'));

    expect($items)->toHaveCount(1)
        ->and($items[0]['can'])->toBe([
            'view' => false,
            'update' => false,
            'delete' => false,
        ]);
});
