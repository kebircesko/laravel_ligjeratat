<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentResourceController extends Controller
{
    /**
     * Shfaq listën e studentëve
     */
    public function index()
    {
        // Merr studentët nga session (nëse nuk ka, kthen array bosh)
        $students = session('students', []);

        // Dërgon të dhënat te view students/index
        return view('students.index', compact('students'));
    }

    /**
     * Shfaq formën për krijimin e një studenti të ri
     */
    public function create()
    {
        // Kthen view për formën create
        return view('students.create');
    }

    /**
     * Ruan një student të ri në session
     */
    public function store(Request $request)
    {
        // Merr studentët ekzistues nga session
        $students = session('students', []);

        // Shton studentin e ri në array
        $students[] = [
            'id' => count($students) + 1, // krijon ID automatik
            'emri' => $request->emri,     // merr emrin nga forma
            'mosha' => $request->mosha     // merr moshën nga forma
        ];

        // Ruan përsëri studentët në session
        session(['students' => $students]);

        // Ridrejton përdoruesin te lista e studentëve
        return redirect('/students-crud');
    }

    /**
     * Shfaq një student të vetëm sipas ID
     */
    public function show(string $id)
    {
        // Merr studentët nga session
        $students = session('students', []);

        // Gjen studentin që ka ID-në e kërkuar
        $student = collect($students)->firstWhere('id', $id);

        // Dërgon studentin te view show
        return view('students.show', compact('student'));
    }

    /**
     * Shfaq formën për editim (ende bosh)
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Përditëson të dhënat e studentit (ende bosh)
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Fshin një student (ende bosh)
     */
    public function destroy(string $id)
    {
        //
    }
}