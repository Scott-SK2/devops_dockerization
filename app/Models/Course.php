<?php
// app/Models/Course.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['course_code', 'course_name', 'description'];

    // Relationship with Lesson
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }
}
