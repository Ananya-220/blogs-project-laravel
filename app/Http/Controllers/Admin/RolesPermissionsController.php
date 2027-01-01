<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesPermissionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();

        return view('admin.role.index-page', compact('roles', 'permissions'));
    }

    public function getPermissions(Role $role)
    {
        $allPermissions = Permission::all();

        $permissions = [];

        foreach ($allPermissions as $permission) {

            $parts = explode(' ', $permission->name);

            $module = last($parts);

            $permissions[$module][] = $permission;
        }

        return view('admin.role.assign-permissions', compact('role', 'permissions'));
    }

    public function updatePermissions(Request $request, Role $role)
    {
        $permissionIds = $request->permissions ?? [];

        $permissions = Permission::whereIn('id', $permissionIds)->get();

        $role->syncPermissions($permissions);

        return back()->with('success', 'Permissions updated successfully.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.role.create-role');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
        ]);

        Role::create([
            'name' => $request->name,
        ]);

        session()->flash('success', 'Role created successfully.');

        return response()->json([
            'status' => true,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        return view('admin.role.index-page');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        return view('admin.role.edit-role', compact('role'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
        ]);

        $role->update([
            'name' => $request->name,
        ]);

        session()->flash('success', 'Role updated successfully.');

        return response()->json([
            'status' => true,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        $role->delete();

        session()->flash('success', 'Role deleted successfully.');

        return response()->json([
            'status' => true,
        ]);
    }

    public function destroyModal(Role $role)
    {
        return view('admin.role.delete-role', compact('role'));
    }
}
