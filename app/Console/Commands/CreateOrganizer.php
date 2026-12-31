<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CreateOrganizer extends Command
{
    protected $signature = 'app:create-organizer';

    protected $description =
        'Crea una cuenta autorizada para administrar excursiones';

    public function handle(): int
    {
        $name = $this->ask('Nombre completo');

        $email = strtolower(trim(
            (string) $this->ask('Correo electrónico')
        ));

        $role = $this->choice(
            'Rol del usuario',
            ['admin', 'organizer'],
            1
        );

        $password = $this->secret('Contraseña');

        $confirmation = $this->secret(
            'Confirma la contraseña'
        );

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'role' => ['required', Rule::enum(UserRole::class)],
            'password' => [
                'required',
                'confirmed',
                Password::min(12)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = new User;

        $user->name = $name;
        $user->email = $email;
        $user->password = $password;
        $user->role = UserRole::from($role);
        $user->is_active = true;

        $user->save();

        $this->info('Usuario creado correctamente.');

        $this->table(
            ['Campo', 'Valor'],
            [
                ['ID', $user->id],
                ['Nombre', $user->name],
                ['Correo', $user->email],
                ['Rol', $user->role->label()],
                ['Estado', 'Activo'],
            ]
        );

        return self::SUCCESS;
    }
}
