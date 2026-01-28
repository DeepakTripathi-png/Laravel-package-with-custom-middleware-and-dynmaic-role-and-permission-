<?php

namespace App\Http\Controllers\Admin\SystemUsers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class RolesPrivilegesController extends Controller
{
    /* =========================
        LIST PAGE
    ========================== */
    public function index()
    {
        return view('Admin.System-users.roles-privileges');
    }

    /* =========================
        DATATABLE
    ========================== */
    public function data_table(Request $request)
    {
        $roles = Role::with('permissions')->orderBy('id', 'DESC');

        return DataTables::of($roles)
            ->addIndexColumn()

            ->addColumn('permissions', function ($role) {
                return '<div class="scrollable-cell">'
                    . $role->permissions->pluck('key_name')->implode(', ')
                    . '</div>';
            })

            ->addColumn('action', function ($role) {

                // 🔥 SAME DESIGN AS OLD RolePrivilege TABLE
                $actionBtn = '<div class="d-flex align-items-center gap-1">';

                if (auth()->guard('admin')->user()->hasPermission('role.edit')) {
                    $actionBtn .= '
                        <button class="border-0 bg-white">
                            <a href="'.url('admin/roles-privileges/edit/'.$role->id).'"
                            class="btn btn-table-view"
                            title="Edit">
                                <i class="fa-regular fa-edit"></i>
                            </a>
                        </button>';
                }

                if (auth()->guard('admin')->user()->hasPermission('role.delete')) {
                    $actionBtn .= '
                        <button class="border-0 bg-white">
                            <a href="javascript:void(0)"
                            data-id="'.$role->id.'"
                            data-model="App\Models\Role"
                            data-action="delete"
                            data-flash="Role deleted successfully!"
                            class="btn data-table-delete-btn btn-table-delete delete-role"
                            title="Delete">
                                <i class="fa-solid fa-trash-can"></i>
                            </a>
                        </button>';
                }

                $actionBtn .= '</div>';

                return $actionBtn;
            })

            ->rawColumns(['permissions', 'action'])
            ->make(true);
    }



    /* =========================
        CREATE
    ========================== */
    public function create()
    {
        $permissions = Permission::orderBy('group_name')
            ->get()
            ->groupBy('group_name');

        return view('Admin.System-users.add-roles-privileges', compact('permissions'));
    }

    /* =========================
        STORE + UPDATE
    ========================== */
    public function store(Request $request)
    {
        $id = $request->id;

        $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
            'permissions' => 'required|array'
        ]);

        DB::transaction(function () use ($request, $id) {

            if ($id) {
                $role = Role::findOrFail($id);
                $role->update(['name' => $request->name]);
            } else {
                $role = Role::create([
                    'name' => $request->name,
                    'status' => 'active'
                ]);
            }

            $role->permissions()->sync($request->permissions);
        });

        return redirect('admin/roles-privileges')
            ->with('success', $id ? 'Role updated successfully' : 'Role created successfully');
    }

    /* =========================
        EDIT
    ========================== */
    public function edit($id)
    {
        $role = Role::with('permissions')->findOrFail($id);

        $permissions = Permission::orderBy('group_name')
            ->get()
            ->groupBy('group_name');

        $assignedPermissions = $role->permissions->pluck('id')->toArray();

        return view(
            'Admin.System-users.add-roles-privileges',
            compact('role', 'permissions', 'assignedPermissions')
        );
    }

    /* =========================
        DELETE
    ========================== */
    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        // Prevent deleting Admin role
        if ($role->id == 1) {
            return response()->json([
                'status' => false,
                'message' => 'Admin role cannot be deleted'
            ]);
        }

        DB::transaction(function () use ($role) {
            $role->permissions()->detach(); // pivot clean
            $role->delete();
        });

        return response()->json([
            'status' => true,
            'message' => 'Role deleted successfully'
        ]);
    }
}
