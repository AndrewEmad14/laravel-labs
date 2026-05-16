<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post;

use App\Http\Requests\UpdatePostRequest;
use App\Http\Requests\StorePostRequest;
use App\Models\User;
class PostController extends Controller
{

  

    public function index()
    {   
        $posts = Post::paginate(10);
        return view('posts.index', ['posts' => $posts] );
    }

    public function show(Post $post)
    {
        return view('posts.show',['post'=>$post]);
    }
    public function create()
    {
        $available_users = User::all();
        return view('posts.create',['users'=>$available_users]);
    }
    public function store(StorePostRequest $request)
    {   
        $validated = $request->validated();
        Post::create($validated);
        return redirect()->route('posts.index');
    }

    public function edit(Post $post)
    {
        $available_users = User::all();
        return view('posts.edit',['post'=>$post,'users'=>$available_users]);
    }

    public function update(UpdatePostRequest $request,Post $post)
    {
        $validated = $request->validated();
        $post->update($validated);
        return redirect()->route('posts.index');
        
    }
    public function trash()
    {   
        $posts = Post::onlyTrashed()->paginate(10);
        return view('posts.trash', ['posts' => $posts] );
    }
    public function restoreAll()
    {
        Post::onlyTrashed()->restore();
        return redirect()->route('posts.trash');
    }
     public function restore(Post $post)
    {
        $post->restore();
        return redirect()->route('posts.trash');
    }


    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index');
    }
}