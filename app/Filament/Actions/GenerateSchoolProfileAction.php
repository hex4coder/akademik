<?php

namespace App\Filament\Actions;

use Database\Seeders\SchoolProfileSeeder;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class GenerateSchoolProfileAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'generateSchoolProfile';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Generate Sekolah');

        $this->icon('heroicon-o-building-office-2');

        $this->color('primary');

        $this->outlined();

        $this->requiresConfirmation();

        $this->modalIcon('heroicon-o-building-office-2');

        $this->modalHeading('Generate profil sekolah');

        $this->modalDescription('Mengisi atau memperbarui profil sekolah dengan data resmi UPTD SMKN Campalagian (NPSN 40600658). Data yang sudah ada akan disesuaikan, tanpa menduplikasi baris.');

        $this->modalSubmitActionLabel('Generate');

        $this->action(function (): void {
            SchoolProfileSeeder::generate();

            Notification::make()
                ->success()
                ->title('Profil sekolah berhasil digenerate')
                ->body('Data profil disesuaikan dengan data resmi UPTD SMKN Campalagian (NPSN 40600658).')
                ->send();
        });
    }
}
