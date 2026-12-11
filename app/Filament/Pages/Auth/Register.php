<?php

declare(strict_types=1);

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Register as BaseRegister;
use Override;

final class Register extends BaseRegister
{
    #[Override]
    protected static string $layout = 'layouts.auth';

    #[Override]
    protected string $view = 'filament.pages.auth.register';
}
