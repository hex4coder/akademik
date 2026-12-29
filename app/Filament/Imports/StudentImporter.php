<?php

namespace App\Filament\Imports;

use App\Models\Student;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;
use Illuminate\Validation\Rule;

class StudentImporter extends Importer
{
    protected static ?string $model = Student::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('nis')
                ->label('NIS')
                ->example('123456')
                ->requiredMapping()
                ->rules(fn (?Student $record): array => [
                    'required',
                    'max:30',
                    Rule::unique(Student::class, 'nis')->ignore($record),
                ]),
            ImportColumn::make('name')
                ->label('Nama Siswa')
                ->example('Budi Santoso')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('gender')
                ->label('Jenis Kelamin')
                ->example('L')
                ->helperText('Isi L untuk laki-laki atau P untuk perempuan.')
                ->rules(['nullable', Rule::in(['L', 'P', 'male', 'female', 'laki-laki', 'perempuan'])])
                ->castStateUsing(function (?string $state): ?string {
                    return match (strtolower(trim((string) $state))) {
                        'l', 'male', 'laki-laki' => 'L',
                        'p', 'female', 'perempuan' => 'P',
                        '', null => null,
                        default => trim((string) $state),
                    };
                }),
            ImportColumn::make('date_of_birth')
                ->label('Tanggal Lahir')
                ->example('2008-07-01')
                ->rules(['nullable', 'date']),
            ImportColumn::make('email')
                ->label('Email')
                ->example('siswa@example.com')
                ->rules(fn (?Student $record): array => [
                    'nullable',
                    'email',
                    Rule::unique(Student::class, 'email')->ignore($record),
                ]),
            ImportColumn::make('phone')
                ->label('Telepon')
                ->example('081234567890')
                ->rules(['nullable', 'max:255']),
            ImportColumn::make('status')
                ->label('Status')
                ->example('active')
                ->helperText('Isi active, graduated, atau transferred. Kosong = active.')
                ->rules(['nullable', Rule::in(['active', 'graduated', 'transferred', 'aktif', 'lulus', 'pindah'])])
                ->castStateUsing(function (?string $state): string {
                    return match (strtolower(trim((string) $state))) {
                        'graduated', 'lulus' => 'graduated',
                        'transferred', 'pindah' => 'transferred',
                        'active', 'aktif', '', null => 'active',
                        default => trim((string) $state),
                    };
                }),
        ];
    }

    public function resolveRecord(): ?Student
    {
        $nis = $this->data['nis'] ?? null;

        if (blank($nis)) {
            return new Student;
        }

        return Student::query()->firstOrNew([
            'nis' => $nis,
        ]);
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Import siswa selesai. '.Number::format($import->successful_rows).' baris berhasil diimport.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' '.Number::format($failedRowsCount).' baris gagal diimport.';
        }

        return $body;
    }
}
