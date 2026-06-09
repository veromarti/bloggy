<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreTenantUserRequest;
use App\Models\Tenant;
use App\Services\TenantUserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserTenantController extends Controller
{
    public function __construct(private readonly TenantUserService $tenantUserService)
    {
    }

    public function create(): View
    {
        return view('users.create', [
            'tenants' => Tenant::query()
                ->orderBy('id')
                ->get(['id']),
        ]);
    }

    public function store(StoreTenantUserRequest $request): RedirectResponse
    {
        $result = $this->tenantUserService->createTenantUser($request->validated());

        return back()->with('success', "User {$result['user']->email} created for tenant {$result['tenant']->id}.");
    }
}
