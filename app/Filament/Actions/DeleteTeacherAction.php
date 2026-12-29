<?php

namespace App\Filament\Actions;

use App\Models\Teacher;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Checkbox;
use Illuminate\Support\Facades\DB;

class DeleteTeacherAction extends DeleteAction
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->schema([
            Checkbox::make('deleteUserAccount')
                ->label('Hapus akun login terkait')
                ->default(false)
                ->helperText('Akun user guru akan dihapus sementara sehingga tidak dapat login. Akun masih dapat dipulihkan dari menu Data User.')
                ->visible(fn (Teacher $record): bool => $record->user !== null && auth()->user()?->can('delete', $record->user) === true),
        ]);

        $this->action(function (Teacher $record, array $data): void {
            self::deleteTeacher($record, (bool) ($data['deleteUserAccount'] ?? false));

            $this->success();
        });
    }

    public static function deleteTeacher(Teacher $teacher, bool $deleteUserAccount): void
    {
        DB::transaction(function () use ($teacher, $deleteUserAccount): void {
            $user = $deleteUserAccount ? $teacher->user : null;

            if ($user !== null && ! auth()->user()?->can('delete', $user)) {
                $user = null;
            }

            $teacher->delete();

            $user?->delete();
        });
    }
}
