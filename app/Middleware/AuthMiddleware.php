<?php
namespace App\Middleware;

use App\Core\Auth;

class AuthMiddleware
{
    public function handle(array $params): bool
    {
        Auth::startSession();
        if (!Auth::check()) {
            $slug = $params['slug'] ?? null;
            flash('error', 'Faça login para continuar.');
            redirect($slug ? $slug . '/equipe' : 'entrar');
            return false;
        }
        return true;
    }
}
