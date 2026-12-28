<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class Dashboard extends BaseDashboard
{
    protected function getHeaderActions(): array
    {
        return [
            Action::make('resetAllData')
                ->label('Reset Seluruh Data')
                ->color('danger')
                ->icon('heroicon-o-trash')
                ->outlined()
                ->visible(fn (): bool => auth()->user()?->hasRole('admin') ?? false)
                ->requiresConfirmation()
                ->modalIcon('heroicon-o-trash')
                ->modalHeading('Reset seluruh data')
                ->modalDescription('Seluruh data aplikasi akan dihapus permanen, kecuali akun user serta role & permission. Tindakan ini tidak dapat dibatalkan.')
                ->modalSubmitActionLabel('Ya, reset seluruh data')
                ->form([
                    TextInput::make('confirmation')
                        ->label('Ketik RESET untuk konfirmasi')
                        ->required()
                        ->in(['RESET'])
                        ->helperText('Tindakan ini menghapus semua data master, kelas, jadwal, absensi, tugas, dan nilai.'),
                ])
                ->action(function (): void {
                    $preserved = [
                        'users',
                        'profiles',
                        'roles',
                        'permissions',
                        'model_has_roles',
                        'model_has_permissions',
                        'role_has_permissions',
                        'migrations',
                        'password_reset_tokens',
                        'sessions',
                    ];

                    $orderedTables = [
                        'assignment_scores',
                        'attendances',
                        'attendance_sessions',
                        'assignments',
                        'assessment_components',
                        'schedules',
                        'class_enrollments',
                        'homeroom_assignments',
                        'teaching_assignments',
                        'school_classes',
                        'subjects',
                        'semesters',
                        'students',
                        'teachers',
                        'attendance_statuses',
                        'grade_levels',
                        'majors',
                        'academic_years',
                        'school_profiles',
                        'failed_import_rows',
                        'imports',
                        'exports',
                        'notifications',
                        'failed_jobs',
                        'job_batches',
                        'jobs',
                        'cache_locks',
                        'cache',
                    ];

                    $existingTables = collect(Schema::getTableListing())
                        ->map(fn (string $table): string => str_contains($table, '.')
                            ? (string) str($table)->afterLast('.')
                            : $table)
                        ->reject(fn (string $table): bool => in_array($table, $preserved, true)
                            || str_starts_with($table, 'sqlite_'))
                        ->values()
                        ->all();

                    $tables = collect($orderedTables)
                        ->filter(fn (string $table): bool => in_array($table, $existingTables, true))
                        ->merge(collect($existingTables)->diff($orderedTables)->values())
                        ->values()
                        ->all();

                    try {
                        Schema::disableForeignKeyConstraints();

                        DB::transaction(function () use ($tables): void {
                            foreach ($tables as $table) {
                                DB::table($table)->delete();
                            }
                        });

                        Notification::make()
                            ->success()
                            ->title('Seluruh data berhasil direset')
                            ->body('Data user, role, dan permission tetap dipertahankan.')
                            ->send();
                    } catch (Throwable $exception) {
                        report($exception);

                        Notification::make()
                            ->danger()
                            ->title('Reset data gagal')
                            ->body('Terjadi kesalahan saat mereset data. Silakan coba lagi.')
                            ->send();

                        $this->halt();
                    } finally {
                        Schema::enableForeignKeyConstraints();
                    }
                }),
        ];
    }
}
