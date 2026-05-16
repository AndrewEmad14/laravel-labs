<?php

namespace App\Http\Controllers;



use App\Models\Post;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Requests\StorePostRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use App\Http\Resources\PostResource;

class PostController extends Controller
{


    public function index()
    {   
        $posts = Post::with('author')->paginate(10);
        return PostResource::collection($posts);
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
            // Store the image if uploaded
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
          
            $validated['image'] = $path;
        }

        Post::create(array_merge($validated, [
            'author_id' => $request->user()->id,
        ]));

        return redirect()->route('posts.index');
       
    }

    public function edit(Post $post)
    {
        Gate::authorize('update', $post);
        $available_users = User::all();
        return view('posts.edit',['post'=>$post,'users'=>$available_users]);
    }

    public function update(UpdatePostRequest $request,Post $post)
    {
         Gate::authorize('update', $post);
        $validated = $request->validated();
        if ($request->hasFile('image')) {
      
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $validated['image'] = $request->file('image')->store('images', 'public');
        }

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
        Gate::authorize('update', $post);
        $post->restore();
        return redirect()->route('posts.trash');
    }

    public function addComment(Request $request, Post $post)
    {
        $validatedData = $request->validate([
            'content' => 'required|string',
        ]);

        $post->comments()->create([
            'content' => $validatedData['content'],
        ]);

        return redirect()->route('posts.show', $post)->with('success', 'Comment added successfully');
    }

    public function likePost(Post $post)
    {
        if($post->isLikedBy(Auth::user()))
        {
            $post->likes()->where('author_id', Auth::user()->id)->delete();
        }else
        {
            $post->likes()->create(['author_id' => Auth::user()->id]);

        }
        return redirect()->route('posts.show', $post);
    }
    public function likeComment(Post $post,Comment $comment)
    {
        if($comment->isLikedBy(Auth::user()))
        {
            $comment->likes()->where('author_id', Auth::user()->id)->delete();
        }else
        {
            $comment->likes()->create(['author_id' => Auth::user()->id]);

        }
        return redirect()->route('posts.show', $post)->with('success', 'Post liked successfully');
    
    }
    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);
        $post->delete();
        return redirect()->route('posts.index');
    }
}