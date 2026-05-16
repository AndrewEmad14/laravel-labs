<x-app-layout>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trash Bin</title>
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

    .btn-back {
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

    .btn-back:hover { background: #3a3a36; transform: translateY(-1px); }
    .btn-back::before { content: '←'; font-size: 15px; line-height: 1; }

    .btn-restore-all {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #28743f;
      color: #f5f3ee;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px;
      font-weight: 500;
      padding: 10px 20px;
      border-radius: 100px;
      letter-spacing: .02em;
      border: none;
      cursor: pointer;
      transition: background .2s, transform .15s;
    }

    .btn-restore-all:hover { background: #1e5a30; transform: translateY(-1px); }
    .btn-restore-all::before { content: '↺'; font-size: 16px; line-height: 1; }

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

    .btn-restore { background: #e6f4ea; color: #28743f; }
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
      <h1><span>Deleted entries</span>Trash Bin</h1>
      <div style="display: flex; gap: 10px; align-items: center;">
        <a href="{{ route('posts.index') }}" class="btn-back">All posts</a>
        <form action="{{ route('posts.restoreAll') }}" method="POST" onsubmit="return confirm('Are you sure you want to restore all posts?');">
          @csrf
          @method('PUT')
          <button type="submit" class="btn-restore-all">Restore all</button>
        </form>
      </div>
    </header>

    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Title</th>
          <th>Slug</th>
          <th>Created by</th>
          <th>Deleted at</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>

        @foreach ($posts as $post)
         @can('restore', $post)
        <tr>
          <td class="td-id">{{ $post->id }}</td>
          <td class="td-title">{{ $post->title }}</td>
          <td class="td-title">{{ $post->slug }}</td>
          <td class="td-content">{{ $post->author_id }}</td>
          <td class="td-content">{{ \Carbon\Carbon::parse($post->deleted_at)->toRfc7231String() }}</td>
          <td class="td-actions">
            <form action="{{ route('posts.restore', $post) }}" method="POST" style="display: inline;">
              @csrf
              @method('PUT')
              <button type="submit" class="btn btn-restore">Restore</button>
            </form>
           
          </td>
        </tr>
         @endcan
        @endforeach

      </tbody>
    </table>

    <div class="mt-7 p-5 flex justify-center">
      {{ $posts->links() }}
    </div>

  </div>
</body>
</html>
</x-app-layout>