<?php

namespace App\Filament\Actions;

use Database\Seeders\GradeLevelSeeder;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class GenerateGradeLevelsAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'generateGradeLevels';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Generate Tingkat Kelas');

        $this->icon('heroicon-o-squares-2x2');

        $this->color('primary');

        $this->outlined();

        $this->requiresConfirmation();

        $this->modalIcon('heroicon-o-squares-2x2');

        $this->modalHeading('Generate tingkat kelas');

        $this->modalDescription('Membuat tingkat kelas X, XI, dan XII. Data yang sudah ada tidak akan diduplikasi.');

        $this->modalSubmitActionLabel('Generate');

        $this->action(function (): void {
            $created = GradeLevelSeeder::generate();

            Notification::make()
                ->success()
                ->title('Tingkat kelas berhasil digenerate')
                ->body($created > 0
                    ? "{$created} tingkat kelas baru ditambahkan."
                    : 'Seluruh tingkat kelas (X, XI, XII) sudah tersedia.')
                ->send();
        });
    }
}
