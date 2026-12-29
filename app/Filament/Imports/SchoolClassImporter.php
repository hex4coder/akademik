<?php

namespace App\Filament\Imports;

use App\Models\AcademicYear;
use App\Models\GradeLevel;
use App\Models\Major;
use App\Models\SchoolClass;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class SchoolClassImporter extends Importer
{
    protected static ?string $model = SchoolClass::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('academicYear')
                ->label('Tahun Ajaran')
                ->example('2026/2027')
                ->requiredMapping()
                ->relationship(resolveUsing: 'name')
                ->rules(['required']),
            ImportColumn::make('gradeLevel')
                ->label('Tingkat Kelas')
                ->example('X')
                ->requiredMapping()
                ->relationship(resolveUsing: 'name')
                ->rules(['required']),
            ImportColumn::make('major')
                ->label('Jurusan')
                ->example('TJKT')
                ->helperText('Isi kode atau nama jurusan.')
                ->requiredMapping()
                ->fillRecordUsing(function (SchoolClass $record, ?string $state): void {
                    if (blank($state)) {
                        return;
                    }

                    $value = trim((string) $state);

                    $record->major_id = Major::query()
                        ->where('code', $value)
                        ->orWhere('name', $value)
                        ->value('id');
                })
                ->rules([
                    'required',
                    function (string $attribute, $value, \Closure $fail): void {
                        if (blank($value)) {
                            return;
                        }

                        $value = trim((string) $value);

                        $exists = Major::query()
                            ->where('code', $value)
                            ->orWhere('name', $value)
                            ->exists();

                        if (! $exists) {
                            $fail("Jurusan [{$value}] tidak ditemukan.");
                        }
                    },
                ]),
            ImportColumn::make('group_number')
                ->label('Kelompok')
                ->example('1')
                ->requiredMapping()
                ->numeric()
                ->rules(['required', 'integer', 'min:1', 'max:99']),
            ImportColumn::make('name')
                ->label('Nama Kelas')
                ->example('X TJKT 1')
                ->helperText('Opsional. Jika kosong akan diisi otomatis dari tingkat, jurusan, dan kelompok.')
                ->rules(['nullable', 'max:100']),
        ];
    }

    public function resolveRecord(): ?SchoolClass
    {
        $academicYearName = trim((string) ($this->data['academicYear'] ?? ''));
        $gradeLevelName = trim((string) ($this->data['gradeLevel'] ?? ''));
        $majorValue = trim((string) ($this->data['major'] ?? ''));
        $groupNumber = $this->data['group_number'] ?? null;

        $academicYearId = AcademicYear::query()->where('name', $academicYearName)->value('id');
        $gradeLevelId = GradeLevel::query()->where('name', $gradeLevelName)->value('id');
        $majorId = Major::query()
            ->where('code', $majorValue)
            ->orWhere('name', $majorValue)
            ->value('id');

        if ($academicYearId && $gradeLevelId && $majorId && filled($groupNumber)) {
            return SchoolClass::query()->firstOrNew([
                'academic_year_id' => $academicYearId,
                'grade_level_id' => $gradeLevelId,
                'major_id' => $majorId,
                'group_number' => $groupNumber,
            ]);
        }

        return new SchoolClass;
    }

    protected function beforeSave(): void
    {
        if (blank($this->record->name)) {
            $grade = GradeLevel::find($this->record->grade_level_id)?->name;
            $major = Major::find($this->record->major_id)?->code;
            $group = $this->record->group_number ?: 1;

            $this->record->name = trim("{$grade} {$major} {$group}");
        }
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Import kelas selesai. '.Number::format($import->successful_rows).' baris berhasil diimport.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' '.Number::format($failedRowsCount).' baris gagal diimport.';
        }

        return $body;
    }
}
