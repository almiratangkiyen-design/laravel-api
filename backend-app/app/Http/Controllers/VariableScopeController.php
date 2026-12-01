<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VariableScopeController extends Controller
{
    // 1. LOCAL VARIABLE
    public function localVariable()
    {
        $student = "John";
        $message = "Hello, " . $student;

        return response()->json([
            'student' => $student,
            'message' => $message
        ]);
    }

    // 2. CLASS PROPERTY (GLOBAL VARIABLE IN THE ACTIVITY)
    private $school = "Mindoro State University";

    public function globalVariable()
    {
        return response()->json([
            'school' => $this->school
        ]);
    }

    public function welcome()
    {
        return response()->json([
            'message' => 'Welcome to ' . $this->school
        ]);
    }

    // 3. FUNCTION PARAMETER
    public function greet($name)
    {
        return response()->json([
            'message' => 'Hello, ' . $name . '!'
        ]);
    }
}