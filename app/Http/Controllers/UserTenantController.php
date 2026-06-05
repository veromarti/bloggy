<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserTenantController extends Controller
{
    public function create(): View
    {
        return view('users.create', [
            'tenants' => Tenant::query()
                ->orderBy('id')
                ->get(['id']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tenant_id' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $tenant = Tenant::firstOrCreate(['id' => $data['tenant_id']]);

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

        return back()->with('success', "User {$user->email} created for tenant {$tenant->id}.");
    }
}
