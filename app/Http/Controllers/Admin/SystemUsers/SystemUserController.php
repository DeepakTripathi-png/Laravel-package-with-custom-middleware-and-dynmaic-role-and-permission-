<?php

namespace App\Http\Controllers\Admin\SystemUsers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades as Facades;
use Yajra\DataTables\DataTables;
use App\Traits\MediaTrait;
use App\Models as Models;
use Crypt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\RolePrivilege;


class SystemUserController extends Controller
{
    use MediaTrait;

    public function index(){
        return view('Admin.System-users.system-user');
    }

    public function create(Request $request){
        
         $roles = Models\Role::where('status','active')->orderBy('name')->get();
    
        return view('Admin.System-users.add-system-user', compact('roles'));
    }

    

  


    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string',
            'email'  => 'required|email',
            'role'   => 'required|exists:roles,id',
            'mobile' => 'nullable|numeric',
            'profile_image_path' => 'nullable|max:2048',
            'password' => $request->id ? 'nullable' : 'required|min:8',
        ]);

        // dd($request->all());

        /* =========================
            USER DATA
        ========================== */

        $userData = [
            'role'           => 'admin',
            'is_system_user' => true,
            'mobile'         => $request->mobile,
            'email'          => $request->email,
            'role_id'       => $request->role, // ✅ IMPORTANT
        ];

        if ($request->id) {
            // 🔁 UPDATE CASE

            if (
                Models\User::where('id', '!=', $request->id)
                    ->where('email', $request->email)
                    ->exists()
            ) {
                return back()->with('error', 'This email is already taken');
            }

            $user = Models\User::findOrFail($request->id);
            $user->update($userData);

            $userId = $user->id;

        } else {
            // ➕ CREATE CASE

            if (Models\User::where('email', $request->email)->exists()) {
                return back()->with('error', 'This email is already taken');
            }

            $userData['password'] = Hash::make($request->password);

            $user = Models\User::create($userData);
            $userId = $user->id;

            // auto code generate
            $user->update([
                'code' => 'RCO' . date('dmY') . $userId
            ]);
        }

        /* =========================
            ADMIN DATA (ROLE ID HERE)
        ========================== */

        $adminData = [
            'user_id' => $userId,
            'role_id' => $request->role, // ✅ IMPORTANT
            'name'    => $request->name,
            'address' => $request->address,
        ];

        if ($request->hasFile('profile_image_path')) {
            $adminData = array_merge(
                $adminData,
                $this->uploadFiles($request->file(), 'images/visuals')
            );
        }

        Models\Admin::updateOrCreate(
            ['user_id' => $userId],
            $adminData
        );

        return redirect('admin/system-user')
            ->with('success', $request->id
                ? 'User Updated Successfully'
                : 'User Added Successfully'
            );
    }







    // public function data_table(Request $request)
    // {
    //     $systemUsers = Models\User::where('role', 'admin')
    //         ->where('is_system_user', true)
    //         ->with([
    //             'admin:id,user_id,role_id,name,address,profile_image_path,profile_image_name',
    //             'admin.roleRelation:id,name'
    //         ])
    //         ->select('id', 'mobile', 'email', 'status')
    //         ->latest()
    //         ->get();

    

    //     if ($request->ajax()) {
    //         return DataTables::of($systemUsers)
    //             ->addIndexColumn()

    //             ->addColumn('name', fn ($row) => $row->admin->name ?? '')

    //             ->addColumn('role', fn ($row) => $row->admin->roleRelation->name ?? '')

    //             ->addColumn('mobile', fn ($row) => $row->mobile ?? '')

    //             ->addColumn('email', fn ($row) => $row->email ?? '')

    //             ->addColumn('status', function ($row) {
    //                 return $row->status === 'active'
    //                     ? '<i class="fa fa-toggle-on text-success"></i>'
    //                     : '<i class="fa fa-toggle-off text-danger"></i>';
    //             })

    //             ->addColumn('action', function ($row) {
    //                 return '
    //                     <a href="'.url('admin/system-user/edit/'.$row->id).'" class="btn btn-sm btn-info">
    //                         <i class="fa fa-edit"></i>
    //                     </a>
    //                 ';
    //             })

    //             ->rawColumns(['status', 'action'])
    //             ->make(true);
    //     }
    // }

public function data_table(Request $request)
{
    $systemUsers = Models\User::where('role', 'admin')

        ->where('is_system_user', true)
        ->with([
            'admin:id,user_id,role_id,name,address',
            'admin.roleRelation:id,name'
        ])
        ->select('id', 'mobile', 'email', 'status')
        ->orderBy('id', 'DESC')
        ->get();

    if ($request->ajax()) {
        return DataTables::of($systemUsers)
            ->addIndexColumn()

            ->addColumn('name', fn ($row) => $row->admin->name ?? '')

            ->addColumn('role', fn ($row) => $row->admin->roleRelation->name ?? '')

            ->addColumn('mobile', fn ($row) => $row->mobile ?? '')

            ->addColumn('email', fn ($row) => $row->email ?? '')

            /* =========================
                STATUS TOGGLE (PERMISSION CHECK)
            ========================== */
            ->addColumn('status', function ($row) {

                if (!auth()->guard('admin')->user()->hasPermission('user.status_change')) {
                    return '-';
                }else{
                   if ($row->status === 'active') {
                    return '
                        <a href="javascript:void(0)"
                           data-id="'.$row->id.'"
                           data-model="App\Models\User"
                           data-action="active_inactive"
                           data-flash="Status Changed Successfully!"
                           class="change-status">
                           <i class="fa fa-toggle-on tgle-on status_button"
                              aria-hidden="true"
                              title="Change status"></i>
                        </a>';
                }

                return '
                    <a href="javascript:void(0)"
                       data-id="'.$row->id.'"
                       data-model="App\Models\User"
                       data-action="active_inactive"
                       data-flash="Status Changed Successfully!"
                       class="change-status">
                       <i class="fa fa-toggle-off tgle-off status_button"
                          aria-hidden="true"
                          title="Change status"></i>
                    </a>';
                }

                
            })

            /* =========================
                ACTION BUTTONS (EDIT + DELETE)
                WITH PERMISSION CHECK
            ========================== */
            ->addColumn('action', function ($row) {

                $btn = '';

                if (auth()->guard('admin')->user()->hasPermission('user.edit')) {
                    $btn .= '
                        <button class="border-0 bg-white">
                            <a href="'.url('admin/system-user/edit/'.$row->id).'"
                               class="btn btn-table-view"
                               title="Edit">
                                <i class="fa-regular fa-edit"></i>
                            </a>
                        </button>';
                }

                if (auth()->guard('admin')->user()->hasPermission('user.delete')) {
                    $btn .= '
                        <button class="border-0 bg-white">
                            <a href="javascript:void(0);"
                               data-id="'.$row->id.'"
                               data-model="App\Models\User"
                               data-action="delete"
                               data-flash="System User Deleted Successfully!"
                               class="btn data-table-delete-btn btn-table-delete"
                               title="Delete">
                                <i class="fa-solid fa-trash-can"></i>
                            </a>
                        </button>';
                }

                return $btn ?: '-';
            })

            ->rawColumns(['status', 'action'])
            ->make(true);
    }
}





    public function edit($id){
        try {
            $all_roles = Models\RolePrivilege::where('status', 'active')->orderBy('id', 'DESC')->get();
            $user = Models\User::find($id);
            $roles = Models\Role::where('status','active')->orderBy('name')->get();
            return view('Admin.System-users.add-system-user', compact('all_roles', 'user','roles'));
        } 
        catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect('admin/system-user')->with('error', 'Access Denied !');
        }
    }

    public function check_user_exist(Request $request){
        if(!empty($request->user_id)){
            if(Admin::where('id', '!=', $request->user_id)->where('status', '!=', 'delete')->where('email', $request->email)->exists()){
                return "true";
            } else {
                return "false";
            }
        } else {
            if(Admin::where('status', '!=', 'delete')->where('email', $request->email)->exists()){
                return "true";
            } else {
                return "false";
            }
        } 
    }

    
}
