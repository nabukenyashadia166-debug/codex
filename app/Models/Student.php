<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'student_number', 'first_name', 'last_name',
        'email', 'phone', 'gender', 'course_of_study', 'programme',
    ];

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }
}