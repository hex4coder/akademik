<?php

namespace App\Filament\Actions;

use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Checkbox;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use Throwable;

class DeleteTeacherBulkAction extends DeleteBulkAction
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->schema([
            Checkbox::make('deleteUserAccount')
                ->label('Hapus akun login terkait')
                ->default(false)
                ->helperText('Akun user pada guru yang dipilih akan ikut dihapus sementara bila Anda memiliki izin menghapus User.')
                ->visible(fn (): bool => auth()->user()?->can('Delete:User') === true),
        ]);

        $this->action(function (DeleteTeacherBulkAction $action, array $data): void {
            $action->process(static function (DeleteTeacherBulkAction $action, EloquentCollection|Collection|LazyCollection $records) use ($data): void {
                $deleteUserAccount = (bool) ($data['deleteUserAccount'] ?? false);
                $isFirstException = true;

                $records->each(static function (Model $record) use ($action, $deleteUserAccount, &$isFirstException): void {
                    try {
                        DeleteTeacherAction::deleteTeacher($record, $deleteUserAccount);
                    } catch (Throwable $exception) {
                        $action->reportBulkProcessingFailure();

                        if ($isFirstException) {
                            report($exception);

                            $isFirstException = false;
                        }
                    }
                });
            });
        });
    }
}
