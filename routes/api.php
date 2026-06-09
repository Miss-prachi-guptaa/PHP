<?php
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::post('/students', function (Request $request) {

    return Student::create([
        'name' => $request->name,
        'email' => $request->email
    ]);

});