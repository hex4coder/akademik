<?php

namespace App\Filament\Actions;

use App\Models\Major;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;

class GenerateMajorsAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'generateMajors';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Generate Jurusan');

        $this->icon('heroicon-o-academic-cap');

        $this->color('primary');

        $this->outlined();

        $this->requiresConfirmation();

        $this->modalIcon('heroicon-o-academic-cap');

        $this->modalHeading('Generate jurusan');

        $this->modalDescription('Membuat data jurusan default sekolah. Data yang sudah ada (berdasarkan kode) tidak akan diduplikasi.');

        $this->modalSubmitActionLabel('Generate');

        $this->action(function (): void {
            $created = self::generate();

            Notification::make()
                ->success()
                ->title('Jurusan berhasil digenerate')
                ->body("{$created} jurusan baru ditambahkan.")
                ->send();
        });
    }

    public static function generate(): int
    {
        $created = 0;

        DB::transaction(function () use (&$created): void {
            foreach (self::defaultMajors() as $major) {
                $record = Major::query()->firstOrCreate(
                    ['code' => $major['code']],
                    ['name' => $major['name']],
                );

                if ($record->wasRecentlyCreated) {
                    $created++;
                }
            }
        });

        return $created;
    }

    /**
     * @return list<array{code: string, name: string}>
     */
    private static function defaultMajors(): array
    {
        return [
            ['code' => 'TO', 'name' => 'Teknik Otomotif'],
            ['code' => 'BSN', 'name' => 'Busana'],
            ['code' => 'TJKT', 'name' => 'Teknik Jaringan Komputer dan Telekomunikasi'],
            ['code' => 'MPLB', 'name' => 'Manajemen Perkantoran dan Layanan Bisnis'],
            ['code' => 'AKL', 'name' => 'Akuntansi dan Keuangan Lembaga'],
            ['code' => 'DKV', 'name' => 'Desain Komunikasi Visual'],
            ['code' => 'TSM', 'name' => 'Teknik Sepeda Motor'],
        ];
    }
}
