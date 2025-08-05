<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Migration for students table
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('matricule')->unique();  // Unique student ID
            $table->string('first_name');          // First name
            $table->string('last_name');           // Last name
            $table->string('email')->unique();     // Email address
            $table->timestamps();
        });


        // Migration for courses table
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('course_code')->unique(); // Unique course code
            $table->string('course_name');           // Course name
            $table->text('description')->nullable(); // Course description (optional)
            $table->timestamps();
        });

        // // Migration for student_attendances table
        // Schema::create('student_attendances', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('student_id')->constrained()->onDelete('cascade'); // Foreign key to students table
        //     $table->foreignId('course_id')->constrained()->onDelete('cascade');  // Foreign key to courses table
        //     $table->date('date');                                                // Date of the class/session
        //     $table->string('status');                                            // Attendance status
        //     $table->timestamps();
        // });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
