<?php

namespace Tests\Unit;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_student()
    {
        $student = Student::createStudent([
            'matricule' => '1',
            'first_name' => 'SpongeBob',
            'last_name' => 'SquarePants',
            'email' => 'spongebob@example.com',
        ]);

        $this->assertInstanceOf(Student::class, $student);
        $this->assertEquals('1', $student->matricule);
    }

    public function test_update_student()
    {
        $student = Student::createStudent([
            'matricule' => '2',
            'first_name' => 'Patrick',
            'last_name' => 'Star',
            'email' => 'patrick@example.com',
        ]);

        $updatedStudent = Student::updateStudent($student->id, [
            'matricule' => '2',
            'first_name' => 'Pat',
            'last_name' => 'Star',
            'email' => 'pat@example.com',
        ]);

        $this->assertEquals('Pat', $updatedStudent->first_name);
    }

    public function test_delete_student()
    {
        $student = Student::createStudent([
            'matricule' => '3',
            'first_name' => 'Sandy',
            'last_name' => 'Cheeks',
            'email' => 'sandy@example.com',
        ]);

        $deleteResult = Student::deleteStudent($student->id);
        $this->assertTrue($deleteResult);
    }
}
