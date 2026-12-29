<?php

namespace App\Filament\Actions;

use Database\Seeders\SubjectSeeder;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class GenerateSubjectsAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'generateSubjects';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Generate Mata Pelajaran');

        $this->icon('heroicon-o-book-open');

        $this->color('primary');

        $this->outlined();

        $this->requiresConfirmation();

        $this->modalIcon('heroicon-o-book-open');

        $this->modalHeading('Generate mata pelajaran');

        $this->modalDescription('Membuat mapel umum serta mapel kejuruan untuk setiap jurusan: DDPK di tingkat X dan MKK, MP, KIK di tingkat XI & XII. Tingkat kelas dan jurusan akan digenerate terlebih dahulu bila belum ada. Data yang sudah ada tidak akan diduplikasi.');

        $this->modalSubmitActionLabel('Generate');

        $this->action(function (): void {
            SubjectSeeder::generate();

            Notification::make()
                ->success()
                ->title('Mata pelajaran berhasil digenerate')
                ->body('Mapel umum dan mapel kejuruan per jurusan sudah tersedia.')
                ->send();
        });
    }
}
