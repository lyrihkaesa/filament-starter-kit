<?php

declare(strict_types=1);

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Enums\IconSize;
use Override;
use STS\FilamentImpersonate\Actions\Impersonate;

final class ViewUser extends ViewRecord
{
    #[Override]
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Impersonate::make()
                ->color('warning')
                ->iconSize(IconSize::Small),
            EditAction::make(),
        ];
    }
}
