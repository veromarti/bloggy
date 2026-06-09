<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Tenant;
use App\Models\User;

class TenantUserService
{
    public function createTenantUser(array $data): array
    {
        $tenant = Tenant::firstOrCreate(['id' => $data['tenant_id']]);

        $tenant->domains()->firstOrCreate(['domain' => "{$data['tenant_id']}.localhost"]);

        tenancy()->initialize($tenant);

        try {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);
        } finally {
            tenancy()->end();
        }

        return [
            'tenant' => $tenant,
            'user' => $user,
        ];
    }
}
