<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $this->authorize('manageRoles', User::class);
        return Inertia::render('Admin/Roles/Index', [
            'roles' => Role::with('permissions:name')->withCount('users')->orderBy('name')->get(),
        ]);
    }
}
