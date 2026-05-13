<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;






class PostController extends Controller
{

    public static $posts = [
    [
        'id' => 1, 
        'title' => 'First Post', 
        'content' => 'This is the first post.',
        'created_by' => 'John Doe',
        'created_at' => '2026-05-10 10:00:00'
    ],
    [
        'id' => 2, 
        'title' => 'Second Post', 
        'content' => 'This is the second post.',
        'created_by' => 'Jane Smith',
        'created_at' => '2026-05-11 11:30:00'
    ],
    [
        'id' => 3, 
        'title' => 'Third Post', 
        'content' => 'This is the third post.',
        'created_by' => 'Michael Green',
        'created_at' => '2026-05-12 09:15:00'
    ],
    [
        'id' => 4, 
        'title' => 'Getting Started with Laravel', 
        'content' => 'Learn how to set up your first Laravel development environment.',
        'created_by' => 'Taylor Otwell',
        'created_at' => '2026-05-12 14:00:00'
    ],
    [
        'id' => 5, 
        'title' => 'Mastering Routing and Controllers', 
        'content' => 'A deep dive into RESTful resource routing and controller logic.',
        'created_by' => 'Sarah Connor',
        'created_at' => '2026-05-12 16:45:00'
    ],
    [
        'id' => 6, 
        'title' => 'Understanding Eloquent ORM', 
        'content' => 'How to map your database tables directly to object-oriented models.',
        'created_by' => 'David Larousse',
        'created_at' => '2026-05-13 08:00:00'
    ],
    [
        'id' => 7, 
        'title' => 'Blade Templating Engine Tips', 
        'content' => 'Best practices for writing clean, reusable HTML views using layout files.',
        'created_by' => 'Emily Watson',
        'created_at' => '2026-05-13 10:30:00'
    ],
    [
        'id' => 8, 
        'title' => 'Database Migrations Explained', 
        'content' => 'Version control for your database schemas using PHP instead of pure SQL.',
        'created_by' => 'Alex Mercer',
        'created_at' => '2026-05-13 11:15:00'
    ],
    [
        'id' => 9, 
        'title' => 'Form Validation Strategies', 
        'content' => 'Keep your application secure by validating incoming HTTP request data.',
        'created_by' => 'Jessica Alba',
        'created_at' => '2026-05-13 13:20:00'
    ],
    [
        'id' => 10, 
        'title' => 'Fixing common SQLite Errors', 
        'content' => 'Resolving missing table exceptions, locked database files, and missing drivers.',
        'created_by' => 'Robert Tables',
        'created_at' => '2026-05-13 14:05:00'
    ],
    [
        'id' => 11, 
        'title' => 'An Introduction to Middleware', 
        'content' => 'Filtering incoming HTTP requests before they reach your controller logic.',
        'created_by' => 'Clara Oswald',
        'created_at' => '2026-05-13 15:50:00'
    ],
    [
        'id' => 12, 
        'title' => 'Authentication and Security', 
        'content' => 'Implementing secure login systems and protecting routes from guests.',
        'created_by' => 'Bruce Wayne',
        'created_at' => '2026-05-13 17:10:00'
    ],
    [
        'id' => 13, 
        'title' => 'Deploying Your Application', 
        'content' => 'A complete guide to moving your project from local environment to live server.',
        'created_by' => 'Linus Torvalds',
        'created_at' => '2026-05-13 18:30:00'
    ]
];

    public function index()
    {   
      
        if (!session()->has('posts')) {
            session()->put('posts', self::$posts);
        }
        $posts = session()->get('posts');

        return view('posts.index', ['posts' => $posts] );
    }

    public function show(int $id)
    {
        if (!session()->has('posts')) {
            session()->put('posts', self::$posts);
        }
        $posts = session()->get('posts');
        $post = array_find($posts, fn($post) => $post['id'] === $id);
        if($post != null ){
            return view('posts.show',['post'=>$post]);
        }else{
            abort(404, 'Post not found'); // message is not showing?
        }
    }
    public function create()
    {
        return view('posts.create');
    }
    public function store(Request $request)
    {   
        if (!session()->has('posts')) {
            session()->put('posts', self::$posts);
        }
        $posts = session()->get('posts');
        $time_stamp = time();
        $last_key = array_key_last($posts);
        $id = $last_key !== null ? ($posts[$last_key]["id"] + 1):0;
        $created_at= date('Y-m-d H:i:s', $time_stamp);
          $request->merge([
        'id' => $id,
        'created_at' => $created_at
        ]);
        $posts[]=$request->all();
        session()->put('posts',$posts);
        return redirect()->route('posts.index');
    }




    public function edit(int $id)
    {
        if (!session()->has('posts')) {
            session()->put('posts', self::$posts);
        }
        $posts = session()->get('posts');
        $post = array_find($posts, fn($post) => $post['id'] === $id);
        if($post != null ){
            return view('posts.edit',['post'=>$post]);
        }
      
        abort(404, 'Post not found'); // message is not showing?
        
    }
    public function update(Request $request,string $id)
    {
        if (!session()->has('posts')) {
            session()->put('posts', self::$posts);
        }
        $posts = session()->get('posts');
        $found = false;
        foreach($posts as &$post){
            if($post["id"]==$id){
                $post["title"] = $request->input('title');
                $post["content"] = $request->input('content');
                $post["created_by"] = $request->input('created_by');
                $found = true;
                break;
            }
        }
        session()->put('posts',$posts);
        if($found){
            return redirect()->route('posts.index');
        }
        
        abort(404, 'Post not found'); // message is not showing?
    }

    public function destroy(int $id)
    {
         if (!session()->has('posts')) {
            session()->put('posts', self::$posts);
        }
        $posts = session()->get('posts');
        $updated_posts = array_filter($posts,fn($post) => $post["id"]!== $id );
        session()->put('posts',$updated_posts);
        return redirect()->route('posts.index');
    }
}