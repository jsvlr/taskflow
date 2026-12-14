<?php

namespace App\Filament\Pages\Auth;

use Caresome\FilamentAuthDesigner\Pages\Auth\Login as BaseLogin;
use Filament\Actions\Action;
use Filament\Schemas\Components\Component;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Override;

class Login extends BaseLogin
{
    #[Override]
    protected function getEmailFormComponent(): Component
    {
        return parent::getEmailFormComponent()
            ->autocomplete(false)
            ->placeholder('you@example.com')
            ->default('admin@taskflow.com')
            ->prefixIcon(Heroicon::OutlinedViewfinderCircle);
    }

    #[Override]
    protected function getPasswordFormComponent(): Component
    {
        return parent::getPasswordFormComponent()
            ->placeholder('Enter your password')
            ->default('password')
            ->prefixIcon(Heroicon::OutlinedLockClosed);
    }

    #[Override]
    protected function getAuthenticateFormAction(): Action
    {
        return parent::getAuthenticateFormAction()
            ->label('Log in')
            ->icon(Heroicon::OutlinedArrowRightEndOnRectangle);
    }

    #[Override]
    public function getHeading(): string|Htmlable|null
    {
        return filled($this->userUndertakingMultiFactorAuthentication)
            ? parent::getHeading()
            : 'Welcome Back';
    }

    #[Override]
    public function getSubheading(): string|Htmlable|null
    {
        return parent::getSubheading() ?? 'Sign in to continue to your dashboard';
    }
}
