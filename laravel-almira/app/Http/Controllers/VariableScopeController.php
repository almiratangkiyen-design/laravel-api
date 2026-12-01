<?php 

namespace App\Http\Controllers; 

use Illuminate\Http\Request; 

class VariableScopeController extends Controller 
{ 
    
    private $school = "Mindoro State University"; 

    
    public function localVariable() 
    { 
        $student = "John"; 
        $message = "Welcome, $student!"; 

        return response()->json([ 
            "student" => $student, 
            "message" => $message 
        ]); 
    } 

    
    public function globalVariable() 
    { 
        return response()->json([ 
            "school" => $this->school 
        ]); 
    } 

    
    public function welcome() 
    { 
        return response()->json([ 
            "message" => "Welcome to " . $this->school 
        ]); 
    } 

    
    public function greet($name) 
    { 
        return response()->json([ 
            "message" => "Hello, $name!" 
        ]); 
    } 
}