<?php
/* php artisan make:controller StudentController */
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller

    {
 
  public function index() {
        $students = [
            [
                "emri" => "Arti",
                "mosha" => 32,
                "foto" => "https://i.pravatar.cc/100?img=1"
            ],
            [
                "emri" => "Dua",
                "mosha" => 26,
                "foto" => "https://i.pravatar.cc/100?img=2"
            ],
            [
                "emri" => "Besi",
                "mosha" => 23,
                "foto" => "https://i.pravatar.cc/100?img=3"
            ] 
        ];
              // view -> resources/views/students.blade.php
        return view('students', compact('students'));
    }
// compact('students') → e dërgon variablën në view
    public function show($id) {
        return "Studenti me ID: " . $id;
    }

    public function about() {
    return "Kjo eshte faqja About";
}
}
