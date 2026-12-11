<?php

declare(strict_types=1);

namespace App\Filament\Pages\Auth;

use App\Actions\Auth\RestoreAccountAction;
use Filament\Notifications\Notification;
use Filament\Pages\SimplePage;
use Illuminate\Http\Request;
use Override;

final class RestoreAccount extends SimplePage
{
    #[Override]
    protected static string $layout = 'layouts.auth';

    #[Override]
    protected string $view = 'filament.pages.auth.restore-account';

    public function mount(Request $request, RestoreAccountAction $action): void
    {
        // @codeCoverageIgnoreStart
        if (! $request->hasValidSignature()) {
            Notification::make()
                ->title(__('auth.restore_failed'))
                ->danger()
                ->send();

            $this->redirect(filament()->getLoginUrl());

            return;
        }

        // @codeCoverageIgnoreEnd

        $userId = $request->route('id');

        if ($action->handle($userId)) {
            Notification::make()
                ->title(__('auth.restore_success'))
                ->success()
                ->send();
            // @codeCoverageIgnoreStart
        } else {
            Notification::make()
                ->title(__('auth.restore_failed'))
                ->danger()
                ->send();
        }

        // @codeCoverageIgnoreEnd

        $this->redirect(filament()->getLoginUrl());
    }

    // @codeCoverageIgnoreStart
    public function getHeading(): string
    {
        return __('auth.restoring_heading');
    }

    // @codeCoverageIgnoreEnd
}
