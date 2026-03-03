<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserProfileController extends Controller
{
    // عرض صفحة الملف الشخصي
    public function index()
    {
        $user = Auth::user(); // استرجاع المستخدم الحالي
        $entity = null;
        $manager = $user->manager; // المدير المباشر

        if ($user->entity_type && $user->entity_id) {
            $entityClass = 'App\\Models\\' . $user->entity_type;
            if (class_exists($entityClass)) {
                $entity = $entityClass::find($user->entity_id);
            }
        }

        return view('users.profile', compact('user', 'entity', 'manager'));
    }

    // تحديث بيانات المستخدم
    public function updateUserDetails(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string'],
            'email'    => ['required', 'email'],
            'phone'    => ['required', 'digits:10'],
            'password' => ['nullable', 'string', 'min:6'], // اختياري إذا المستخدم أراد تغييره
        ]);

        $user = Auth::user();

        // تحديث الاسم والبريد الإلكتروني
        $user->name = $request->name;
        $user->email = $request->email;

        // تحديث الرقم السري إن وُجد
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password); // تشفير الرقم السري
        }

        $user->save();

        // تحديث رقم الهاتف في user_details
        $user->userDetail()->updateOrCreate(
            ['user_id' => $user->id],
            ['phone' => $request->phone]
        );

        return redirect()->back()->with('message', 'تم التحديث بنجاح');
    }
}
