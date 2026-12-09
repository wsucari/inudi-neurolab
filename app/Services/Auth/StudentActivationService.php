<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * Servicio de activación de estudiantes.
 *
 * Genera enlaces temporales y permite establecer
 * la contraseña inicial de una cuenta estudiantil.
 */
class StudentActivationService
{
    /**
     * Generar un token con una vigencia de 48 horas.
     */
    public function generate(User $student, int $adminId): string
    {
        abort_unless(
            $student->role === 'student' &&
            $student->status === 'pending',
            403
        );

        // Generar 32 bytes aleatorios criptográficamente seguros.
        $token = bin2hex(random_bytes(32));

        // Almacenar únicamente el hash del token.
        DB::table('student_activation_tokens')->updateOrInsert(
            ['user_id' => $student->id],
            [
                'token_hash' => hash('sha256', $token),
                'expires_at' => now()->addHours(48),
                'used_at' => null,
                'created_by' => $adminId,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // El token original se utilizará únicamente en el enlace.
        return $token;
    }

    /**
     * Consultar un token válido y no utilizado.
     */
    public function findValid(string $token): ?object
    {
        if (!preg_match('/^[a-f0-9]{64}$/D', $token)) {
            return null;
        }

        return DB::table('student_activation_tokens')
            ->join(
                'users',
                'users.id',
                '=',
                'student_activation_tokens.user_id'
            )
            ->where(
                'student_activation_tokens.token_hash',
                hash('sha256', $token)
            )
            ->whereNull('student_activation_tokens.used_at')
            ->where('student_activation_tokens.expires_at', '>', now())
            ->where('users.role', 'student')
            ->where('users.status', 'pending')
            ->select(
                'student_activation_tokens.id',
                'student_activation_tokens.user_id',
                'users.first_names'
            )
            ->first();
    }

    /**
     * Activar una cuenta y establecer su contraseña.
     *
     * La operación se realiza mediante una transacción
     * para evitar activaciones incompletas.
     */
    public function activate(string $token, string $password): void
    {
        $passwordHash = Hash::make($password);

        DB::transaction(function () use ($token, $passwordHash) {

            $record = $this->findValid($token);

            if (!$record) {
                throw ValidationException::withMessages([
                    'token' => 'El enlace es inválido, utilizado o ha vencido.',
                ]);
            }

            // Consumir el token de forma condicionada.
            $consumed = DB::table('student_activation_tokens')
                ->where('id', $record->id)
                ->where('token_hash', hash('sha256', $token))
                ->whereNull('used_at')
                ->where('expires_at', '>', now())
                ->update([
                    'used_at' => now(),
                    'updated_at' => now(),
                ]);

            if ($consumed !== 1) {
                throw ValidationException::withMessages([
                    'token' => 'El enlace ya no se encuentra disponible.',
                ]);
            }

            // Activar exclusivamente una cuenta estudiantil pendiente.
            $updated = DB::table('users')
                ->where('id', $record->user_id)
                ->where('role', 'student')
                ->where('status', 'pending')
                ->update([
                    'password' => $passwordHash,
                    'status' => 'active',
                    'email_verified_at' => now(),
                    'remember_token' => null,
                    'updated_at' => now(),
                ]);

            if ($updated !== 1) {
                throw ValidationException::withMessages([
                    'token' => 'La cuenta no puede ser activada.',
                ]);
            }
        }, 3);
    }
}
