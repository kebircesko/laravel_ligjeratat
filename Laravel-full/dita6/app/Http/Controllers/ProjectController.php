<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $blog =DB::table('blogs')->get();
        // return $blog;

        $blogs = Blog::get();
        return view('blog.home',['blogs'=>$blogs]);
    }

    public function about()
    {
        return view('blog.about');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('blog.contact');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request ->validate([
            'title'=>'required',
        ]);
        $data['title'] = $request['title'];
        $data['post'] = $request['post'];

        if(Blog::create($data)){
            return redirect()->route('home');
        }
        else{
            return redirect()->back();
        }

    }

    /**
     * Display the specified resource.
     */
    public function blog()
    {
        return view('blog.blog');
    }
    public function show(string $id)
    {
        $blog = Blog::find($id);
        return view('blog.show', ['blog' => $blog]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
