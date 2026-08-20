<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', User::class);
        $query = User::query()->with('roles:name')->withCount('posts')->latest();
        if (request()->filled('search')) {
            $term = request('search');
            $query->where(fn ($q) => $q->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%"));
        }
        if (request()->filled('role')) $query->role(request('role'));
        if (request()->filled('status')) $query->where('is_active', request('status') === 'active');

        return Inertia::render('Admin/Users/Index', [
            'users' => $query->paginate(12)->withQueryString(),
            'filters' => request()->only(['search', 'role', 'status']),
            'roles' => Role::orderBy('name')->pluck('name'),
        ]);
    }

    public function create()
    {
        $this->authorize('create', User::class);
        return Inertia::render('Admin/Users/Create', ['roles' => Role::orderBy('name')->pluck('name')]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $role = $data['role']; unset($data['role']);
        $member = User::create($data);
        $member->assignRole($role);
        return to_route('admin.users.index')->with('success', 'Team member created.');
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);
        return Inertia::render('Admin/Users/Edit', ['member' => $user->load('roles:name'), 'roles' => Role::orderBy('name')->pluck('name')]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        if ($user->is(auth()->user()) && ! $request->boolean('is_active')) abort(422, 'You cannot deactivate your own account.');
        $data = $request->validated();
        $role = $data['role']; unset($data['role']);
        if (blank($data['password'] ?? null)) unset($data['password']);
        $user->update($data);
        $user->syncRoles([$role]);
        return to_route('admin.users.index')->with('success', 'Team member updated.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);
        abort_if($user->is(auth()->user()), 422, 'You cannot delete your own account.');
        $user->delete();
        return to_route('admin.users.index')->with('success', 'Team member deleted.');
    }
}
