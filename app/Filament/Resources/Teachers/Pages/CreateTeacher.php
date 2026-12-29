<?php

namespace App\Filament\Resources\Teachers\Pages;

use App\Filament\Resources\Teachers\TeacherResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class CreateTeacher extends CreateRecord
{
    protected static string $resource = TeacherResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data): Model {
            $user = User::withTrashed()->where('email', $data['email'])->first();

            $payload = [
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ];

            if ($user) {
                if ($user->trashed()) {
                    $user->restore();
                }

                $user->fill($payload);
                $user->save();
            } else {
                $user = User::query()->create($payload);
            }

            $role = Role::firstOrCreate([
                'name' => 'guru',
                'guard_name' => 'web',
            ]);

            $user->assignRole($role);

            return static::getModel()::query()->create([
                'name' => $data['name'],
                'nip' => $data['nip'],
                'user_id' => $user->id,
            ]);
        });
    }
}
