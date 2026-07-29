<?php
namespace App\Middleware;

use App\Core\Tenant;

class TenantMiddleware
{
    public function handle(array $params): bool
    {
        if (empty($params['slug'])) {
            return false;
        }
        Tenant::requireTenant($params['slug']);
        return true;
    }
}
