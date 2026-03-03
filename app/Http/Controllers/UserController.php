<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
{
    $data = User::select('users.*')
        ->leftJoin('model_has_roles', function ($join) {
            $join->on('users.id', '=', 'model_has_roles.model_id')
                ->where('model_has_roles.model_type', '=', 'App\Models\User');
        })
        ->leftJoin('roles', 'roles.id', '=', 'model_has_roles.role_id')
        ->orderByRaw("roles.name = 'admin' DESC") // نخلي admins أول
        ->orderBy('users.id', 'DESC')
        ->paginate(3);

    if ($request->ajax()) {
        return view('users.show_users', compact('data'));
    }

    return view('users.show_users', compact('data'));
}

    public function create()
    {
        $roles = Role::pluck('name', 'name')->all();
        return view('users.Add_user', compact('roles'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'civil_registry' => 'required',
            'phone' => 'required',
            'email' => 'required|email|unique:users,email',
            'status' => 'required',
            'password' => 'required|same:confirm-password',
            'roles_name' => 'required|array',
            'base_salary' => 'required|numeric|min:0',
        ], [
            'name.required' => 'حقل الاسم مطلوب',
            'civil_registry.required' => 'حقل السجل المدني مطلوب',
            'phone.required' => 'حقل الجوال مطلوب',
            'email.required' => 'حقل الايميل مطلوب',
            'email.email' => 'حقل الايميل غير صحيح',
            'email.unique' => 'حقل الايميل متكرر',
            'status.required' => 'حقل الحالة مطلوب',
            'password.required' => 'حقل كلمة المرور مطلوب',
            'password.same' => 'حقل كلمة المرور غير متطابق',
            'roles_name.required' => 'حقل الصلاحيات مطلوب',
            'base_salary.required' => 'حقل الراتب الأساسي مطلوب',
            'base_salary.numeric' => 'حقل الراتب يجب أن يكون رقم',
        ]);

        $input = $request->all();
        $input['password'] = Hash::make($input['password']);

        $user = User::create($input);
        $user->assignRole($request->input('roles_name'));

        return redirect()->route('users.index')
            ->with('success', 'تم اضافة المستخدم بنجاح');
    }

    public function show($id)
    {
        $user = User::find($id);
        return view('users.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::find($id);
        $roles = Role::pluck('name', 'name')->all();
        $userRole = $user->roles->pluck('name', 'name')->all();

        return view('users.edit', compact('user', 'roles', 'userRole'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'same:confirm-password',
            'roles_name' => 'required|array',
            'base_salary' => 'required|numeric|min:0',
        ], [
            'name.required' => 'حقل الاسم مطلوب',
            'email.required' => 'حقل الايميل مطلوب',
            'email.email' => 'حقل الايميل غير صحيح',
            'email.unique' => 'حقل الايميل متكرر',
            'password.same' => 'حقل كلمة المرور غير متطابق',
            'roles_name.required' => 'حقل الصلاحيات مطلوب',
            'base_salary.required' => 'حقل الراتب الأساسي مطلوب',
            'base_salary.numeric' => 'حقل الراتب يجب أن يكون رقم',
        ]);

        $user = User::find($id);
        $input = $request->all();

        if (!empty($input['password'])) {
            $input['password'] = Hash::make($input['password']);
        } else {
            unset($input['password']);
        }

        $user->update([
            'name' => $input['name'],
            'civil_registry' => $input['civil_registry'] ?? $user->civil_registry,
            'phone' => $input['phone'] ?? $user->phone,
            'email' => $input['email'],
            'status' => $input['status'] ?? $user->status,
            'base_salary' => $input['base_salary'],
            'password' => $input['password'] ?? $user->password,
        ]);

        // تحديث الصلاحيات
        DB::table('model_has_roles')->where('model_id', $id)->delete();
        $user->assignRole($request->input('roles_name'));
        $user->update(['roles_name' => $request->input('roles_name')]);

        return redirect()->route('users.index')
                         ->with('success', 'تم تحديث معلومات المستخدم بنجاح');
    }

    public function destroy(Request $request)
    {
        User::find($request->user_id)->delete();
        return redirect()->route('users.index')->with('success', 'تم حذف المستخدم بنجاح');
    }
}
