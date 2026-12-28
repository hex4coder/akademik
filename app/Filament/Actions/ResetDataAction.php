<?php

namespace App\Filament\Actions;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class ResetDataAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'resetData';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Reset Data');

        $this->color('danger');

        $this->icon('heroicon-o-trash');

        $this->outlined();

        $this->requiresConfirmation();

        $this->modalIcon('heroicon-o-trash');

        $this->modalHeading('Reset data');

        $this->modalDescription('Semua data pada menu ini akan dihapus permanen. Data yang masih dipakai oleh data lain tidak dapat direset. Tindakan ini tidak dapat dibatalkan.');

        $this->modalSubmitActionLabel('Ya, reset data');

        $this->successNotificationTitle('Data berhasil direset.');

        $this->action(function (): void {
            $model = $this->getModel();

            try {
                DB::transaction(function () use ($model): void {
                    $query = $model::query();

                    if (in_array(SoftDeletes::class, class_uses_recursive($model), true)) {
                        $query->withTrashed()->forceDelete();

                        return;
                    }

                    $query->delete();
                });

                $this->success();
            } catch (QueryException) {
                Notification::make()
                    ->danger()
                    ->title('Data tidak dapat direset')
                    ->body('Sebagian data masih digunakan oleh data lain. Hapus atau lepaskan data terkait terlebih dahulu.')
                    ->send();

                $this->failure();
            }
        });
    }
}
