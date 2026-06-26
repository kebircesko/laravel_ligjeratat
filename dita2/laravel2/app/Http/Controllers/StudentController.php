<?php
/*
    Pse te perdorim controllerat?
    - Per te organizuar kodin
    - Per te ndare logjiken e biznesit nga prezantimi
    - Per te lehtesuar testimin dhe mirembajtjen e kodit
    - Per te permiresuar sigurinë dhe kontrollin e aksesit
    - Per te lehtesuar rishfrytezimin e kodit
    - Per te permiresuar performancen dhe shkallueshmerine e aplikacionit
    - Per te permiresuar bashkepunimin dhe komunikimin ne ekip
   
    Per te krijuar nje controller te ri, mund te perdorim komandën:
    php artisan make:controller StudentController
*/
?>
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
 
  public function index() {
        $students = [
            [
                "emri" => "Ari",
                "mosha" => 32,
                "foto" => "https://i.pravatar.cc/100?img=1"
            ],
            [
                "emri" => "Art",
                "mosha" => 18,
                "foto" => "https://i.pravatar.cc/100?img=2"
            ],
            [
                "emri" => "Kebir",
                "mosha" => 30,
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

public function contact() {
    return "Kontakti 2026";
}
}

