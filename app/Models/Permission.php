<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\WithoutIncrementing;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Override;
use Spatie\Permission\Models\Permission as SpatiePermission;

#[WithoutIncrementing]
final class Permission extends SpatiePermission
{
    /** @use HasFactory<Factory<static>> */
    use HasFactory;

    use HasUuids;

    /**
     * The primary key type.
     *
     * @var string
     */
    #[Override]
    protected $keyType = 'string';

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
        ];
    }
}
