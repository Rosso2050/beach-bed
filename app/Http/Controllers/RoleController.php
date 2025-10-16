<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{
    /**
     * Display a listing of the roles.
     */
    public function index()
    {
        $roles = collect(User::ROLES)->map(function($displayName, $key) {
            $userCount = User::where('role', $key)->count();
            return [
                'name' => $key,
                'display_name' => $displayName,
                'users_count' => $userCount,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        });

        return view('roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new role.
     */
    public function create()
    {
        return response()->json([
            'success' => true,
            'message' => 'نموذج إنشاء دور جديد'
        ]);
    }

    /**
     * Store a newly created role in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:roles,name',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'permissions' => 'array',
            'permissions.*' => 'string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ في البيانات المدخلة',
                'errors' => $validator->errors()
            ], 422);
        }

        // For this simple implementation, we'll just return success
        // In a real application, you would create the role in the database
        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء الدور بنجاح',
            'data' => [
                'name' => $request->name,
                'display_name' => $request->display_name,
                'description' => $request->description,
                'permissions' => $request->permissions ?? [],
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ], 201);
    }

    /**
     * Display the specified role.
     */
    public function show(string $role)
    {
        if (!array_key_exists($role, User::ROLES)) {
            return redirect()->route('roles.index')->with('error', 'الدور غير موجود');
        }

        $userCount = User::where('role', $role)->count();
        $users = User::where('role', $role)->select('id', 'name', 'email', 'is_active', 'created_at')->get();

        $roleData = (object) [
            'name' => $role,
            'display_name' => User::ROLES[$role],
            'description' => 'دور ' . User::ROLES[$role] . ' في النظام',
            'users_count' => $userCount,
            'users' => $users,
            'permissions' => $this->getRolePermissions($role),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        return view('roles.show', ['role' => $roleData]);
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(string $role)
    {
        if (!array_key_exists($role, User::ROLES)) {
            return redirect()->route('roles.index')->with('error', 'الدور غير موجود');
        }

        // Create a role object with necessary properties
        $roleData = (object) [
            'key' => $role,
            'name' => User::ROLES[$role],
            'level' => $this->getRoleLevel($role),
            'permissions' => $this->getRolePermissions($role)
        ];

        return view('roles.edit', ['role' => $roleData, 'roleKey' => $role]);
    }

    /**
     * Update the specified role in storage.
     */
    public function update(Request $request, string $role)
    {
        if (!array_key_exists($role, User::ROLES)) {
            return redirect()->route('roles.index')->with('error', 'الدور غير موجود');
        }

        $validator = Validator::make($request->all(), [
            'permissions' => 'array',
            'permissions.*' => 'array',
            'permissions.*.*' => 'string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'خطأ في البيانات المدخلة');
        }

        // Store permissions in session or cache for this demo
        // In a real application, you would store this in database
        $permissions = $request->input('permissions', []);
        session()->put("role_permissions_{$role}", $permissions);

        return redirect()->route('roles.index')
            ->with('success', 'تم تحديث صلاحيات الدور بنجاح');
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy(string $role): JsonResponse
    {
        if (!array_key_exists($role, User::ROLES)) {
            return response()->json([
                'success' => false,
                'message' => 'الدور غير موجود'
            ], 404);
        }

        if ($role === 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف دور المدير'
            ], 403);
        }

        $userCount = User::where('role', $role)->count();
        if ($userCount > 0) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف الدور لوجود مستخدمين مرتبطين به'
            ], 422);
        }

        // For this simple implementation, we'll just return success
        // In a real application, you would delete the role from the database
        return response()->json([
            'success' => true,
            'message' => 'تم حذف الدور بنجاح'
        ]);
    }

    /**
     * Update role status.
     */
    public function updateStatus(Request $request, string $role): JsonResponse
    {
        if (!array_key_exists($role, User::ROLES)) {
            return response()->json([
                'success' => false,
                'message' => 'الدور غير موجود'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ في البيانات المدخلة',
                'errors' => $validator->errors()
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث حالة الدور بنجاح',
            'data' => [
                'name' => $role,
                'is_active' => $request->is_active,
                'updated_at' => now(),
            ]
        ]);
    }

    /**
     * Get role level based on role type.
     */
    public function getRoleLevel(string $role): int
    {
        $levels = [
            'admin' => 5,
            'manager' => 4,
            'accountant' => 3,
            'employee' => 2,
            'viewer' => 1,
        ];

        return $levels[$role] ?? 1;
    }

    /**
     * Get role permissions based on role type.
     */
    public function getRolePermissions(string $role): array
    {
        // Check if permissions are stored in session first
        $sessionPermissions = session()->get("role_permissions_{$role}");
        if ($sessionPermissions) {
            return $sessionPermissions;
        }

        // Default permissions based on role
        $permissions = [
            'admin' => [
                'clients' => ['view', 'create', 'edit', 'delete'],
                'orders' => ['view', 'create', 'edit', 'delete'],
                'worker_hours' => ['view', 'create', 'edit', 'delete'],
                'users' => ['view', 'create', 'edit', 'delete'],
                'system' => ['dashboard', 'reports', 'settings', 'backup'],
            ],
            'manager' => [
                'clients' => ['view', 'create', 'edit'],
                'orders' => ['view', 'create', 'edit'],
                'worker_hours' => ['view', 'create', 'edit'],
                'users' => ['view'],
                'system' => ['dashboard', 'reports'],
            ],
            'employee' => [
                'clients' => ['view'],
                'orders' => ['view', 'create'],
                'worker_hours' => ['view', 'create'],
                'users' => [],
                'system' => ['dashboard'],
            ],
            'accountant' => [
                'clients' => ['view'],
                'orders' => ['view'],
                'worker_hours' => ['view'],
                'users' => [],
                'system' => ['dashboard', 'reports'],
            ],
        ];

        return $permissions[$role] ?? [];
    }
}