<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserRolePermissionController extends Controller
{
    public function index()
    {
        $users = User::all();
        $roles = Role::all();
        $permissions = Permission::all();
        
        return view('user-role-permission.index', compact('users', 'roles', 'permissions'));
    }

    public function assignRole(Request $request)
    {
        $user = User::find($request->user_id);
        $user->syncRoles($request->roles);

        return redirect()->back()->with('success', 'Roles updated successfully.');
    }

    public function assignPermissionToRole(Request $request)
    {
        $role = Role::findById($request->role_id);
        $role->syncPermissions($request->permissions);

        return redirect()->back()->with('success', 'Permissions updated successfully.');
    }

    public function createRole(Request $request)
    {
        Role::create(['name' => $request->role_name]);

        return redirect()->back()->with('success', 'Role created successfully.');
    }

    public function deleteRole($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return redirect()->back()->with('success', 'Role deleted successfully.');
    }

    public function createPermission(Request $request)
    {
        Permission::create(['name' => $request->permission_name]);

        return redirect()->back()->with('success', 'Permission created successfully.');
    }

    public function deletePermission($id)
    {
        $permission = Permission::findOrFail($id);
        $permission->delete();

        return redirect()->back()->with('success', 'Permission deleted successfully.');
    }
}
