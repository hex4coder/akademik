<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Auth\Pages\EditProfile;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Facades\Hash;

class Profile extends EditProfile
{
    protected static ?string $title = 'Profil Saya';

    protected function getNameFormComponent(): Component
    {
        return parent::getNameFormComponent()
            ->label('Nama');
    }

    protected function getEmailFormComponent(): Component
    {
        return parent::getEmailFormComponent()
            ->label('Email');
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->label('Kata Sandi Baru')
            ->validationAttribute('kata sandi baru')
            ->password()
            ->revealable()
            ->minLength(3)
            ->autocomplete('new-password')
            ->dehydrated(fn (?string $state): bool => filled($state))
            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
            ->live(debounce: 500)
            ->same('passwordConfirmation');
    }

    protected function getPasswordConfirmationFormComponent(): Component
    {
        return TextInput::make('passwordConfirmation')
            ->label('Konfirmasi Kata Sandi Baru')
            ->validationAttribute('konfirmasi kata sandi baru')
            ->password()
            ->autocomplete('new-password')
            ->revealable()
            ->required()
            ->visible(fn (Get $get): bool => filled($get('password')))
            ->dehydrated(false);
    }

    protected function getCurrentPasswordFormComponent(): Component
    {
        return TextInput::make('currentPassword')
            ->label('Kata Sandi Saat Ini')
            ->validationAttribute('kata sandi saat ini')
            ->belowContent('Wajib diisi bila Anda mengubah kata sandi atau email.')
            ->password()
            ->autocomplete('current-password')
            ->rule('bail')
            ->string()
            ->currentPassword(guard: Filament::getAuthGuard())
            ->revealable()
            ->required()
            ->visible(fn (Get $get): bool => filled($get('password')) || ($get('email') !== $this->getUser()->getAttributeValue('email')))
            ->dehydrated(false);
    }

    protected function getSaveFormAction(): Action
    {
        return parent::getSaveFormAction()
            ->label('Simpan Perubahan');
    }

    protected function getCancelFormAction(): Action
    {
        return parent::getCancelFormAction()
            ->label('Kembali');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Profil berhasil diperbarui.';
    }
}
