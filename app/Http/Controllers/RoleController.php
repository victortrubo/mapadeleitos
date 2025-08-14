<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    /**
     * Display a listing of roles
     */
    public function index(Request $request)
    {
        $query = Role::withCount(['users', 'permissions'])
            ->when($request->search, function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('display_name', 'like', "%{$request->search}%");
            })
            ->when($request->has('active'), function ($q) use ($request) {
                $q->where('active', $request->boolean('active'));
            });

        $roles = $query->orderBy('name')->paginate(20)->withQueryString();

        return view('roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new role
     */
    public function create()
    {
        $permissions = Permission::active()->get()->groupBy('category');
        
        return view('roles.create', compact('permissions'));
    }

    /**
     * Store a newly created role
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:roles|regex:/^[a-z_]+$/',
            'display_name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
            'active' => 'boolean',
        ]);

        $roleData = $request->only(['name', 'display_name', 'description']);
        $roleData['active'] = $request->boolean('active', true);

        $role = Role::create($roleData);
        
        if ($request->has('permissions')) {
            $role->permissions()->sync($request->permissions);
        }

        return redirect()->route('roles.index')->with('success', 'Role criada com sucesso!');
    }

    /**
     * Display the specified role
     */
    public function show(Role $role)
    {
        $role->load(['permissions' => function($query) {
            $query->orderBy('category')->orderBy('display_name');
        }, 'users' => function($query) {
            $query->orderBy('name')->limit(10);
        }]);

        $permissionsByCategory = $role->permissions->groupBy('category');
        $totalUsers = $role->users()->count();

        return view('roles.show', compact('role', 'permissionsByCategory', 'totalUsers'));
    }

    /**
     * Show the form for editing the specified role
     */
    public function edit(Role $role)
    {
        $permissions = Permission::active()->get()->groupBy('category');
        $role->load('permissions');
        
        return view('roles.edit', compact('role', 'permissions'));
    }

    /**
     * Update the specified role
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:50', 'regex:/^[a-z_]+$/', Rule::unique('roles')->ignore($role->id)],
            'display_name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
            'active' => 'boolean',
        ]);

        $roleData = $request->only(['name', 'display_name', 'description']);
        $roleData['active'] = $request->boolean('active', true);

        $role->update($roleData);
        
        // Sync permissions
        if ($request->has('permissions')) {
            $role->permissions()->sync($request->permissions);
        } else {
            $role->permissions()->detach();
        }

        return redirect()->route('roles.show', $role)->with('success', 'Role atualizada com sucesso!');
    }

    /**
     * Remove the specified role from storage
     */
    public function destroy(Role $role)
    {
        // Check if role has users
        if ($role->users()->count() > 0) {
            return redirect()->route('roles.index')
                ->with('error', 'Não é possível excluir uma role que possui usuários associados!');
        }

        // Don't allow deleting system roles
        $systemRoles = ['super_admin', 'admin'];
        if (in_array($role->name, $systemRoles)) {
            return redirect()->route('roles.index')
                ->with('error', 'Não é possível excluir roles do sistema!');
        }

        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role excluída com sucesso!');
    }

    /**
     * Toggle role active status
     */
    public function toggleStatus(Role $role)
    {
        // Don't allow deactivating system roles
        $systemRoles = ['super_admin', 'admin'];
        if (in_array($role->name, $systemRoles) && $role->active) {
            return response()->json(['error' => 'Não é possível desativar roles do sistema!'], 400);
        }

        $role->update(['active' => !$role->active]);

        return response()->json([
            'success' => true,
            'message' => $role->active ? 'Role ativada com sucesso!' : 'Role desativada com sucesso!',
            'status' => $role->active
        ]);
    }

    /**
     * Show permissions management page
     */
    public function permissions()
    {
        $permissions = Permission::orderBy('category')->orderBy('name')->paginate(50);
        $categories = Permission::select('category')->distinct()->orderBy('category')->pluck('category');

        return view('roles.permissions', compact('permissions', 'categories'));
    }

    /**
     * Get roles for API/AJAX requests
     */
    public function apiIndex(Request $request)
    {
        $query = Role::active()->select(['id', 'name', 'display_name']);

        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('display_name', 'like', "%{$request->search}%");
        }

        $roles = $query->orderBy('display_name')->limit(50)->get();

        return response()->json($roles);
    }

    /**
     * Get permissions grouped by category (API)
     */
    public function getPermissions()
    {
        $permissions = Permission::active()->get()->groupBy('category');
        
        return response()->json($permissions->map(function($categoryPermissions, $category) {
            return [
                'category' => $category,
                'display_name' => ucfirst(str_replace('_', ' ', $category)),
                'permissions' => $categoryPermissions->map(function($permission) {
                    return [
                        'id' => $permission->id,
                        'name' => $permission->name,
                        'display_name' => $permission->display_name,
                        'description' => $permission->description
                    ];
                })
            ];
        })->values());
    }

    /**
     * Duplicate a role
     */
    public function duplicate(Role $role)
    {
        $newRole = $role->replicate();
        $newRole->name = $role->name . '_copy';
        $newRole->display_name = $role->display_name . ' (Cópia)';
        $newRole->save();

        // Copy permissions
        $newRole->permissions()->sync($role->permissions->pluck('id'));

        return redirect()->route('roles.edit', $newRole)
            ->with('success', 'Role duplicada com sucesso! Edite os detalhes conforme necessário.');
    }

    /**
     * Get role statistics (API)
     */
    public function getStats()
    {
        $stats = [
            'total_roles' => Role::count(),
            'active_roles' => Role::where('active', true)->count(),
            'total_permissions' => Permission::count(),
            'users_with_roles' => \App\Models\User::whereHas('roles')->count(),
            'roles_usage' => Role::withCount('users')->get()->map(function($role) {
                return [
                    'name' => $role->display_name,
                    'users_count' => $role->users_count,
                    'color' => $role->badge_color
                ];
            })
        ];

        return response()->json($stats);
    }
}