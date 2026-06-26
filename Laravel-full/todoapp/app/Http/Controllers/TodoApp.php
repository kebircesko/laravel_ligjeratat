<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoApp extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todos = Todo::all();
        return view('todos.home',['todos'=>$todos]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('todos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'title' => 'required',
            'description' => 'required',
            ]);
        
            $data['title']= $request['title'];
            $data['description']= $request['description'];
            $data['completed']= ($request['completed'] == 1) ? 1 : 0;

            if(Todo::create($data)){
                return redirect()->route('home')->with('success','Todo Added Successfully');
            }
            else{
                return redirect()->back()->with('error','Failed to Add Todo');
            }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $todo = Todo::find($id);
        return view('todos.show',['todo'=>$todo]);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $todo = Todo::find($id);
        return view('todos.edit',['todo'=>$todo]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validate = $request->validate([
            'title' => 'required',
            'description' => 'required',
            ]);
            $todo = Todo::find($id);
            
            $data['title']= $request['title'];
            $data['description']= $request['description'];
            $data['completed']= ($request['completed'] == 1) ? 1 : 0;
            
            if($todo -> update($data)){
                return redirect()->route('home')->with('success','Todo Added Successfully');
            }
            else{
                return redirect()->back()->with('error','Failed to Add Todo');
            }
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
