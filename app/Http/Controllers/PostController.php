<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post;

use Illuminate\Support\Facades\DB;

use App\Models\User;
class PostController extends Controller
{

    private function convert_to_array($object){
        return json_decode(json_encode($object), true);
    }


    public function index()
    {   

        // Post::factory()->count(10)->create();
     
       //  DB::table('posts')->get(); //will not work with soft delete
        $posts = Post::paginate(10);
  
        return view('posts.index', ['posts' => $posts] );
    }

    public function show(int $id)
    {
        $post = Post::find($id);
        if($post != null ){
            return view('posts.show',['post'=>$post]);
        }else{
            abort(404, 'Post not found'); // message is not showing?
        }
    }
    public function create()
    {
        $available_users = User::all();
        return view('posts.create',['users'=>$available_users]);
    }
    public function store(Request $request)
    {   

        Post::create([
            'title' => $request['title'],
            'content' => $request['content'],
            'author_id'=>$request['author_id']
        ]);
        return redirect()->route('posts.index');
    }

    public function edit(int $id)
    {
        
        $post = Post::findOrFail($id);
        $available_users = User::all();
        return view('posts.edit',['post'=>$post,'users'=>$available_users]);
        
      
    
        
    }
    public function update(Request $request,Post $post)
    {
        $post->update($request->all());
        return redirect()->route('posts.index');
        
    }
    public function restore()
    {
        Post::onlyTrashed()->restore();
        return redirect()->route('posts.index');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index');
    }
}