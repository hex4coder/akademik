<?php

namespace App\Filament\Imports;

use App\Models\Teacher;
use App\Models\User;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Number;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class TeacherImporter extends Importer
{
    protected static ?string $model = Teacher::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('name')
                ->label('Nama Guru')
                ->example('Budi Santoso, S.Pd.')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('nip')
                ->label('NIP')
                ->example('198001012024211001')
                ->requiredMapping()
                ->rules(fn (?Teacher $record): array => [
                    'required',
                    'max:30',
                    Rule::unique(Teacher::class, 'nip')->ignore($record),
                ]),
            ImportColumn::make('email')
                ->label('Email Login')
                ->example('budi@guru.smk.belajar.id')
                ->requiredMapping()
                ->fillRecordUsing(fn (): null => null)
                ->rules(fn (?Teacher $record): array => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique(User::class, 'email')->ignore($record?->user_id)->withoutTrashed(),
                ]),
            ImportColumn::make('password')
                ->label('Password')
                ->example('198001012024211001')
                ->helperText('Opsional. Jika kosong, password default memakai NIP.')
                ->fillRecordUsing(fn (): null => null)
                ->rules(['nullable', 'min:3']),
        ];
    }

    public function resolveRecord(): ?Teacher
    {
        $nip = trim((string) ($this->data['nip'] ?? ''));

        if ($nip === '') {
            return new Teacher;
        }

        return Teacher::query()->firstOrNew([
            'nip' => $nip,
        ]);
    }

    public function saveRecord(): void
    {
        DB::transaction(function (): void {
            $name = trim((string) ($this->data['name'] ?? ''));
            $nip = trim((string) ($this->data['nip'] ?? ''));
            $email = trim((string) ($this->data['email'] ?? ''));
            $password = trim((string) ($this->data['password'] ?? ''));

            $user = $this->record->exists ? $this->record->user : null;

            if (! $user && $email !== '') {
                $user = User::withTrashed()->where('email', $email)->first();

                if ($user && ! $user->trashed() && $user->teacher && $user->teacher->id !== $this->record->id) {
                    $user = null;
                }
            }

            $payload = [
                'name' => $name,
                'email' => $email,
            ];

            if ($password !== '') {
                $payload['password'] = $password;
            }

            if ($user) {
                if ($user->trashed()) {
                    $user->restore();
                }

                $user->fill($payload);

                if (blank($user->password)) {
                    $user->password = $password !== '' ? $password : $nip;
                }

                $user->save();
            } else {
                $user = User::query()->create([
                    'name' => $name,
                    'email' => $email,
                    'password' => $password !== '' ? $password : $nip,
                ]);
            }

            $role = Role::firstOrCreate([
                'name' => 'guru',
                'guard_name' => 'web',
            ]);

            $user->assignRole($role);

            $this->record->name = $name;
            $this->record->nip = $nip;
            $this->record->user_id = $user->id;
            $this->record->save();
        });
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Import guru selesai. '.Number::format($import->successful_rows).' baris berhasil diimport.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' '.Number::format($failedRowsCount).' baris gagal diimport.';
        }

        return $body;
    }
}
