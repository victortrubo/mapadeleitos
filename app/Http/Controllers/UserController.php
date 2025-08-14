<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Unit;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Middleware is handled in routes for Laravel 12

    /**
     * Display a listing of users
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Build query with filters
        $query = User::with(['roles', 'unit'])
            ->when($request->search, function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('cpf', 'like', "%{$request->search}%");
            })
            ->when($request->role, function ($q) use ($request) {
                $q->whereHas('roles', function($roleQuery) use ($request) {
                    $roleQuery->where('name', $request->role);
                });
            })
            ->when($request->unit_id, function ($q) use ($request) {
                $q->where('unit_id', $request->unit_id);
            })
            ->when($request->status === 'active', function ($q) {
                $q->where('active', true);
            })
            ->when($request->status === 'inactive', function ($q) {
                $q->where('active', false);
            })
            ->when($request->department, function ($q) use ($request) {
                $q->where('department', $request->department);
            });

        // Filter by user access permissions
        if (!$user->hasAnyRole(['super_admin', 'admin'])) {
            $query->where('unit_id', $user->unit_id);
        }

        $users = $query->orderBy('name')->paginate(20)->withQueryString();
        
        // Get filter options
        $roles = Role::active()->orderBy('display_name')->get();
        $units = $user->hasAnyRole(['super_admin', 'admin']) 
            ? Unit::active()->orderBy('name')->get() 
            : Unit::where('id', $user->unit_id)->get();
        
        $departments = User::select('department')
            ->whereNotNull('department')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        return view('users.index', compact('users', 'roles', 'units', 'departments'));
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        $user = auth()->user();
        
        $roles = Role::active()->orderBy('display_name')->get();
        $units = $user->hasAnyRole(['super_admin', 'admin']) 
            ? Unit::active()->orderBy('name')->get() 
            : Unit::where('id', $user->unit_id)->get();

        return view('users.create', compact('roles', 'units'));
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'cpf' => 'required|string|max:14|unique:users,cpf',
            'phone' => 'nullable|string|max:20',
            'crm' => 'nullable|string|max:20|unique:users,crm',
            'coren' => 'nullable|string|max:20|unique:users,coren',
            'department' => 'nullable|string|max:100',
            'unit_id' => 'required|exists:units,id',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,id',
            'active' => 'boolean',
        ], [
            'cpf.unique' => 'Este CPF já está cadastrado no sistema.',
            'cpf.required' => 'O CPF é obrigatório.',
            'name.required' => 'O nome é obrigatório.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.unique' => 'Este e-mail já está cadastrado no sistema.',
            'password.required' => 'A senha é obrigatória.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'A confirmação da senha não confere.',
            'unit_id.required' => 'A unidade é obrigatória.',
            'roles.required' => 'Pelo menos uma role deve ser selecionada.',
        ]);

        // Limpar CPF (remover máscara)
        $validated['cpf'] = preg_replace('/\D/', '', $validated['cpf']);

        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'cpf' => $validated['cpf'],
            'phone' => $validated['phone'],
            'crm' => $validated['crm'],
            'coren' => $validated['coren'],
            'department' => $validated['department'],
            'unit_id' => $validated['unit_id'],
            'password' => Hash::make($validated['password']),
            'active' => $request->boolean('active', true),
        ];

        $user = User::create($userData);
        
        // Assign roles
        $user->roles()->sync($request->roles);

        return redirect()->route('users.index')->with('success', 'Usuário criado com sucesso!');
    }

    /**
     * Display the specified user
     */
    public function show(User $user)
    {
        $currentUser = auth()->user();
        
        // Check access permission
        if (!$currentUser->hasAnyRole(['super_admin', 'admin']) && $currentUser->id !== $user->id) {
            if ($currentUser->unit_id !== $user->unit_id) {
                abort(403, 'Acesso negado a este usuário.');
            }
        }

        $user->load(['roles.permissions', 'unit']);

        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user
     */
    public function edit(User $user)
    {
        $currentUser = auth()->user();
        
        // Check access permission
        if (!$currentUser->hasAnyRole(['super_admin', 'admin']) && $currentUser->id !== $user->id) {
            if ($currentUser->unit_id !== $user->unit_id) {
                abort(403, 'Acesso negado a este usuário.');
            }
        }

        $roles = Role::active()->orderBy('display_name')->get();
        $units = $currentUser->hasAnyRole(['super_admin', 'admin']) 
            ? Unit::active()->orderBy('name')->get() 
            : Unit::where('id', $currentUser->unit_id)->get();

        return view('users.edit', compact('user', 'roles', 'units'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, User $user)
    {
        $currentUser = auth()->user();
        
        // Check access permission
        if (!$currentUser->hasAnyRole(['super_admin', 'admin']) && $currentUser->id !== $user->id) {
            if ($currentUser->unit_id !== $user->unit_id) {
                abort(403, 'Acesso negado a este usuário.');
            }
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'cpf' => ['required', 'string', 'max:14', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'crm' => ['nullable', 'string', 'max:20', Rule::unique('users')->ignore($user->id)],
            'coren' => ['nullable', 'string', 'max:20', Rule::unique('users')->ignore($user->id)],
            'department' => 'nullable|string|max:100',
            'unit_id' => 'required|exists:units,id',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,id',
            'active' => 'boolean',
        ], [
            'cpf.unique' => 'Este CPF já está cadastrado no sistema.',
            'cpf.required' => 'O CPF é obrigatório.',
            'name.required' => 'O nome é obrigatório.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.unique' => 'Este e-mail já está cadastrado no sistema.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'A confirmação da senha não confere.',
            'unit_id.required' => 'A unidade é obrigatória.',
            'roles.required' => 'Pelo menos uma role deve ser selecionada.',
        ]);

        // Limpar CPF (remover máscara)
        $validated['cpf'] = preg_replace('/\D/', '', $validated['cpf']);

        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'cpf' => $validated['cpf'],
            'phone' => $validated['phone'],
            'crm' => $validated['crm'],
            'coren' => $validated['coren'],
            'department' => $validated['department'],
            'unit_id' => $validated['unit_id'],
            'active' => $request->boolean('active', true),
        ];
        
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($validated['password']);
        }

        $user->update($userData);
        
        // Update roles (only if current user has permission)
        if ($currentUser->hasAnyRole(['super_admin', 'admin'])) {
            $user->roles()->sync($request->roles);
        }

        return redirect()->route('users.show', $user)->with('success', 'Usuário atualizado com sucesso!');
    }

    /**
     * Remove the specified user from storage (soft delete)
     */
    public function destroy(User $user)
    {
        $currentUser = auth()->user();
        
        // Check if user has permission to delete users
        if (!$currentUser->can('users.delete')) {
            abort(403, 'Você não tem permissão para excluir usuários.');
        }
        
        // Don't allow deleting own account
        if ($currentUser->id === $user->id) {
            return redirect()->route('users.index')
                ->with('error', 'Você não pode excluir sua própria conta!');
        }
        
        // Only allow deleting inactive users for non-admin users
        if (!$currentUser->hasAnyRole(['super_admin', 'admin']) && $user->active) {
            return redirect()->route('users.index')
                ->with('error', 'Você só pode excluir usuários inativos. Desative o usuário primeiro.');
        }
        
        // For unit-based users, only allow deleting users from same unit
        if (!$currentUser->hasAnyRole(['super_admin', 'admin'])) {
            if ($user->unit_id !== $currentUser->unit_id) {
                abort(403, 'Você só pode excluir usuários da sua unidade.');
            }
        }
        
        // Soft delete by deactivating the user (for safety)
        // Only super_admin can do hard delete if needed in the future
        $user->update(['active' => false]);
        
        return redirect()->route('users.index')
            ->with('success', "Usuário '{$user->name}' foi desativado com sucesso!");
    }

    /**
     * Toggle user active status
     */
    public function toggleStatus(User $user)
    {
        $currentUser = auth()->user();
        
        if (!$currentUser->hasAnyRole(['super_admin', 'admin'])) {
            abort(403, 'Acesso negado.');
        }
        
        if ($currentUser->id === $user->id) {
            return response()->json(['error' => 'Você não pode alterar o status da sua própria conta!'], 400);
        }

        $user->update(['active' => !$user->active]);

        return response()->json([
            'success' => true,
            'message' => $user->active ? 'Usuário ativado com sucesso!' : 'Usuário desativado com sucesso!',
            'status' => $user->active
        ]);
    }

    /**
     * Show role management interface
     */
    public function manageRoles()
    {
        $roles = Role::with('permissions')->paginate(10);
        return view('users.roles', compact('roles'));
    }

    /**
     * Reset user password
     */
    public function resetPassword(User $user)
    {
        if ($user->id === auth()->id()) {
            return response()->json(['error' => 'Você não pode redefinir sua própria senha!'], 400);
        }

        // Generate temporary password
        $temporaryPassword = 'temp' . rand(1000, 9999) . '!';
        
        $user->update([
            'password' => Hash::make($temporaryPassword)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Senha redefinida com sucesso!',
            'temporary_password' => $temporaryPassword
        ]);
    }

    /**
     * Show user profile page
     */
    public function profile()
    {
        $user = auth()->user();
        $user->load(['roles.permissions', 'unit']);

        return view('users.profile', compact('user'));
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'current_password' => 'required_with:password',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Verify current password if new password is provided
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'A senha atual está incorreta.']);
            }
        }

        $userData = $request->only(['name', 'email', 'phone']);
        
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);

        return redirect()->route('users.profile')->with('success', 'Perfil atualizado com sucesso!');
    }

    /**
     * Get users for API/AJAX requests
     */
    public function apiIndex(Request $request)
    {
        $user = auth()->user();
        
        $query = User::with(['roles', 'unit'])
            ->select(['id', 'name', 'email', 'unit_id', 'active']);

        // Filter by user access permissions
        if (!$user->hasAnyRole(['super_admin', 'admin'])) {
            $query->where('unit_id', $user->unit_id);
        }

        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
        }

        if ($request->unit_id) {
            $query->where('unit_id', $request->unit_id);
        }

        $users = $query->active()->limit(50)->get();

        return response()->json($users);
    }
}