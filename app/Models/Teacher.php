<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Teacher extends Model
{
    use HasFactory;

    // دي أهم حتة عشان لارفيل يرضى يخزن البيانات اللي زميلك هيبعتها
    protected $fillable = ['name', 'email', 'phone', 'school', 'work'];
}