<?php

namespace App\Filament\Resources\Teachers\Pages;

use App\Filament\Actions\DeleteTeacherAction;
use App\Filament\Resources\Teachers\TeacherResource;
use App\Models\User;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class EditTeacher extends EditRecord
{
    protected static string $resource = TeacherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteTeacherAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['email'] = $this->record->user?->email;
        $data['password'] = null;

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data): Model {
            $user = $record->user;

            if (! $user) {
                $user = User::withTrashed()->where('email', $data['email'])->first();
            }

            $payload = [
                'name' => $data['name'],
                'email' => $data['email'],
            ];

            if (filled($data['password'] ?? null)) {
                $payload['password'] = $data['password'];
            }

            if ($user) {
                if ($user->trashed()) {
                    $user->restore();
                }

                $user->fill($payload);
                $user->save();
            } else {
                $user = User::query()->create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $data['password'] ?? $data['nip'],
                ]);
            }

            $role = Role::firstOrCreate([
                'name' => 'guru',
                'guard_name' => 'web',
            ]);

            $user->assignRole($role);

            $record->update([
                'name' => $data['name'],
                'nip' => $data['nip'],
                'user_id' => $user->id,
            ]);

            return $record;
        });
    }
}
