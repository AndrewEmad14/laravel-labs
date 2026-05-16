<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Requests\StorePostRequest;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use App\Http\Resources\PostResource;
class PostController extends Controller
{
      public function index()
    {   
        $posts = Post::with('author')->paginate(10); //before the query runs
        return PostResource::collection($posts);
    } 
  
    public function show(Post $post)
    {
        $post->load('author');  //eager loading after fetch
        return new PostResource($post);
    }
    public function store(StorePostRequest $request)
    {
       
        $validated = $request->validated();
        $post = $request->user()->posts()->create($validated);
        $post->load('author');  //eager loading after fetch

        return (new PostResource($post))
            ->response()
            ->setStatusCode(201);
    }
}
