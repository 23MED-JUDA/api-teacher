<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teacher; // بنقول للمدير يستخدم مخزن المعلمين

class TeacherController extends Controller
{
    public function store(Request $request)
    {
        // 1. التأكد من البيانات (Validation)
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:teachers',
            'phone' => 'required',
            'school'=> 'required',
            'work'  => 'required',
        ]);

        // 2. حفظ البيانات في قاعدة البيانات
        $teacher = Teacher::create([
            'name'   => $request->name,
            'email'  => $request->email,
            'phone'  => $request->phone,
            'school' => $request->school,
            'work'   => $request->work,
        ]);

        // 3. الرد على زميلك (الفرونت آند) إن كله تمام
        return response()->json([
            'message' => 'تم حفظ بيانات المعلم بنجاح!',
            'data'    => $teacher
        ], 201);
    }
}