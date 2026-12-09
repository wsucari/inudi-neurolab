<?php
namespace App\Services\Neurolab;

final class AuditPolicy
{
    // Solo nombres de rutas conocidos; nunca URL, parametros o cuerpos.
    public static function records(?string $route, string $method): bool
    {
        if (!$route || strlen($route)>120 || !preg_match('/^[a-zA-Z0-9_.-]+$/D', $route)) return false;
        if (in_array($route, ['login.store','logout','register.store','activation.store','password.email','password.update','verification.send','verification.verify'], true)) return true;
        if (!preg_match('/^(admin|teacher|student|labs|atlas)\./', $route)) return false;
        return in_array($method, ['GET','HEAD','POST','PATCH','PUT','DELETE'], true);
    }
    public static function role(?string $role): ?string
    {
        return in_array($role,['admin','teacher','student'],true) ? $role : null;
    }
}
