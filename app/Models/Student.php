<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;

class Student extends Model
{
    use HasFactory;

    protected $table = 'students';
    protected $fillable = ['matricule', 'first_name', 'last_name', 'email'];

    public static function getAllStudents()
    {
        return self::orderBy('matricule')->get();
    }

    public static function createStudent(array $data)
    {
        $validator = Validator::make($data, [
            'matricule' => 'required|unique:students',
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:students'
        ]);

        if ($validator->fails()) {
            return $validator->errors();
        }

        return self::create($validator->validated());
    }

    public static function updateStudent($id, array $data)
    {
        $student = self::find($id);
        if (!$student) {
            return null;
        }

        $validator = Validator::make($data, [
            'matricule' => 'required|unique:students,matricule,' . $student->id,
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:students,email,' . $student->id
        ]);

        if ($validator->fails()) {
            return $validator->errors();
        }

        $student->update($validator->validated());
        return $student;
    }

    public static function deleteStudent($id)
    {
        $student = self::find($id);
        if ($student) {
            $student->delete();
            return true;
        }
        return false;
    }

    public function attendances()
{
    return $this->hasMany(Attendance::class);
}
}
