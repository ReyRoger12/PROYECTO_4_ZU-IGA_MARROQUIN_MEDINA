<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdministrator extends Command
{
    protected $signature = 'app:crear-admin';

    protected $description = 'Crea una cuenta de administrador';

    public function handle(): int
    {
        $validator = Validator::make([
            'name' => trim((string) $this->ask('Nombre')),
            'username' => strtolower(trim((string) $this->ask('Usuario'))),
            'email' => strtolower(trim((string) $this->ask('Correo'))),
            'password' => $this->secret('Contraseña'),
            'password_confirmation' => $this->secret('Confirma la contraseña'),
            'role' => Role::Administrator->value,
            'is_buyer' => false,
            'is_seller' => false,
        ], UserRequest::rulesFor(), UserRequest::fieldMessages());

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        User::create($validator->validated());
        $this->info('Cuenta de administrador creada.');

        return self::SUCCESS;
    }
}
