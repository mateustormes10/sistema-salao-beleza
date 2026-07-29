<?php
namespace App\Middleware;

use App\Core\Auth;

class SuperAdminMiddleware
{
    public function handle(array $params): bool
    {
        Auth::startSession();
        if (!Auth::checkSuper()) {
            flash('error', 'Acesso restrito.');
            redirect('superadmin/login');
            return false;
        }
        return true;
    }
}
