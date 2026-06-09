<?php
use App\Models\Student;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/insert', function () {

    Student::create([
        'name' => 'Rahul',
        'email' => 'rahul@gmail.com'
    ]);

    return "Data Inserted";
});

Route::get('/students', function () {

    $students = Student::all();

    return $students;
});

Route::get('/update', function () {

    $student = Student::find(1);

    $student->name = "Prachi Gupta";

    $student->save();

    return "Updated";
});

Route::get('/delete', function () {

    $student = Student::find(1);

    $student->delete();

    return "Deleted";
});


Route::get('/students', [StudentController::class, 'index']);