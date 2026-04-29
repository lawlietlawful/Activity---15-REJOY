<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_id',
        'first_name',
        'last_name',
        'age',
        'course',
    ];

    public function userAccount()
    {
        return $this->hasOne(User::class, 'student_id', 'student_id');
    }
}
