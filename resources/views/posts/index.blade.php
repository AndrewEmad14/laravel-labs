<x-app-layout>
   
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Posts</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@400;500&display=swap');

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'DM Sans', sans-serif;
      background: #f5f3ee;
      color: #1a1a18;
      min-height: 100vh;
      padding: 48px 24px;
    }

    .container {
      max-width: 900px;
      margin: 0 auto;
    }

    header {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      margin-bottom: 36px;
      padding-bottom: 24px;
      border-bottom: 2px solid #1a1a18;
    }

    h1 {
      font-family: 'DM Serif Display', serif;
      font-size: 42px;
      font-weight: 400;
      line-height: 1;
      letter-spacing: -1px;
    }

    h1 span {
      display: block;
      font-family: 'DM Sans', sans-serif;
      font-size: 12px;
      font-weight: 500;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: #888;
      margin-bottom: 6px;
    }

    .btn-create {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #1a1a18;
      color: #f5f3ee;
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      padding: 10px 20px;
      border-radius: 100px;
      letter-spacing: .02em;
      transition: background .2s, transform .15s;
    }

    .btn-create:hover { background: #3a3a36; transform: translateY(-1px); }

    .btn-create::before { content: '+'; font-size: 18px; line-height: 1; }
    .btn-trash {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #28743f;
      color: #f5f3ee;
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      padding: 10px 20px;
      border-radius: 100px;
      letter-spacing: .02em;
      transition: background .2s, transform .15s;
    }

    .btn-trash:hover { background: #3a3a36; transform: translateY(-1px); }

    .btn-trash::before { content: '+'; font-size: 18px; line-height: 1; }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 1px 3px rgba(0,0,0,.07), 0 4px 16px rgba(0,0,0,.04);
    }

    thead tr {
      background: #1a1a18;
      color: #f5f3ee;
    }

    thead th {
      padding: 14px 20px;
      text-align: left;
      font-size: 11px;
      font-weight: 500;
      letter-spacing: .1em;
      text-transform: uppercase;
    }

    thead th:last-child { text-align: right; }

    tbody tr {
      border-bottom: 1px solid #f0ede8;
      transition: background .15s;
    }

    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: #faf9f7; }

    td {
      padding: 16px 20px;
      font-size: 14px;
      vertical-align: middle;
    }

    .td-id {
      color: #aaa;
      font-size: 12px;
      font-weight: 500;
      width: 48px;
    }

    .td-title { font-weight: 500; }

    .td-content {
      color: #666;
      max-width: 320px;
    }

    .td-actions {
      text-align: right;
      white-space: nowrap;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      text-decoration: none;
      font-size: 12px;
      font-weight: 500;
      padding: 6px 12px;
      border-radius: 6px;
      border: none;
      cursor: pointer;
      transition: opacity .15s, transform .15s;
      margin-left: 4px;
    }

    .btn:hover { opacity: .8; transform: translateY(-1px); }

    .btn-view    { background: #e8f0fe; color: #2553c9; }
    .btn-edit    { background: #fef3cd; color: #a0600a; }
    .btn-delete  { background: #fde8e8; color: #c0392b; }

    .empty {
      text-align: center;
      padding: 64px 20px;
      color: #aaa;
    }

    .empty p { font-size: 15px; margin-top: 8px; }
  </style>
</head>
<body>
  <div class="container">

    <header>
      <h1><span>All entries</span>Posts</h1>
      <a href="/posts/create" class="btn-create">Create post</a>
      <a href="/posts/trash" class="btn-trash">Trash Bin</a>

    </header>

    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Title</th>
          <th>Slug-Title</th>
          <th>Created by</th>
          <th>Created At</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>

        @foreach ($posts as $post)
        <tr>
          <td class="td-id">{{ $post->id }}</td>
          <td class="td-title">{{ $post->title }}</td>
          <td class="td-title">{{ $post->slug }}</td>
          <td class="td-content">{{ $post->author_id }}</td>
          <td class="td-content">{{ \Carbon\Carbon::parse($post->created_at)->toRfc7231String(); }}</td>
          <td class="td-actions">
            <a href={{route('posts.show', $post)}} class="btn btn-view">View</a>
            @can('update', $post)
                <a href="{{ route('posts.edit', $post) }}" class="btn btn-edit">Edit</a>
            @endcan
            @can('update', $post)
            <form action={{ route('posts.destroy',$post)  }} method="POST" style="display: inline;"  onsubmit="return confirm('Are you sure you want to delete this post? This action can be undone later ');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete">
                    Delete 
                </button>
            </form>
            @endcan
          </td>
        </tr>
        @endforeach

      </tbody>
    </table>
    <div class="mt-7 gap-5 p-5 flex justify-center gap-4">
            {{ $posts->links() }}
    </div>
  
  </div>
</body>
</html>
</x-app-layout>
   