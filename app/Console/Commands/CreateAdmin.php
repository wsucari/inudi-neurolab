<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'neurolab:create-admin';

    protected $description = 'Crear administrador de INUDI NeuroLab';

    public function handle(): int
    {
        $this->info('========================================');
        $this->info(' INUDI NeuroLab - Crear administrador');
        $this->info('========================================');

        $data = [
            'first_names' => $this->ask('Nombres'),
            'last_names' => $this->ask('Apellidos'),
            'document_number' => trim((string) $this->ask('DNI o ID')),
            'email' => strtolower(trim((string) $this->ask('Correo electronico'))),
            'password' => $this->secret('Contrasena (minimo 8 caracteres)'),
            'password_confirmation' => $this->secret('Repita la contrasena'),
        ];

        $validator = Validator::make($data, [
            'first_names' => 'required|string|max:150',
            'last_names' => 'required|string|max:150',
            'document_number' => 'required|string|max:50|unique:users,document_number',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['bail', 'required', 'string', 'min:8', 'confirmed', function ($attribute, $value, $fail) {
                if (strlen($value) > 72) $fail('La contraseña supera los 72 bytes.');
            }],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = new User();

        $user->name = $data['first_names'].' '.$data['last_names'];
        $user->first_names = $data['first_names'];
        $user->last_names = $data['last_names'];
        $user->document_type = 'ID';
        $user->document_number = $data['document_number'];
        $user->email = $data['email'];
        $user->password = Hash::make($data['password']);
        $user->role = 'admin';
        $user->status = 'active';
        $user->institution = 'INUDI Peru';
        $user->approved_at = now();

        $user->save();

        $this->info('Administrador creado correctamente.');

        $this->table(
            ['ID', 'Nombre', 'Correo', 'Rol', 'Estado'],
            [[
                $user->id,
                $user->name,
                $user->email,
                $user->role,
                $user->status,
            ]]
        );

        return self::SUCCESS;
    }
}
