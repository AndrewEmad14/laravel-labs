<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $post['title'] }}</title>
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
      max-width: 700px;
      margin: 0 auto;
    }

    .back {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      font-weight: 500;
      color: #888;
      text-decoration: none;
      margin-bottom: 36px;
      transition: color .15s;
    }

    .back:hover { color: #1a1a18; }
    .back::before { content: '←'; font-size: 15px; }

    .card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 1px 3px rgba(0,0,0,.07), 0 4px 16px rgba(0,0,0,.04);
      overflow: hidden;
    }

    .card-header {
      background: #1a1a18;
      color: #f5f3ee;
      padding: 32px 36px;
    }

    .post-id {
      font-size: 11px;
      font-weight: 500;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: #888;
      margin-bottom: 10px;
    }

    .post-title {
      font-family: 'DM Serif Display', serif;
      font-size: 32px;
      font-weight: 400;
      line-height: 1.2;
      letter-spacing: -.5px;
    }

    .card-body {
      padding: 32px 36px;
    }

    .post-content {
      font-size: 16px;
      line-height: 1.8;
      color: #444;
      margin-bottom: 36px;
    }

    .meta {
      display: flex;
      gap: 32px;
      padding-top: 24px;
      border-top: 1px solid #f0ede8;
    }

    .meta-item label {
      display: block;
      font-size: 11px;
      font-weight: 500;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: #aaa;
      margin-bottom: 4px;
    }

    .meta-item span {
      font-size: 14px;
      font-weight: 500;
      color: #1a1a18;
    }

    .card-footer {
      display: flex;
      gap: 8px;
      padding: 20px 36px;
      border-top: 1px solid #f0ede8;
      background: #faf9f7;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      padding: 8px 16px;
      border-radius: 8px;
      border: none;
      cursor: pointer;
      transition: opacity .15s, transform .15s;
    }

    .btn:hover { opacity: .8; transform: translateY(-1px); }

    .btn-edit   { background: #fef3cd; color: #a0600a; }
    .btn-delete { background: #fde8e8; color: #c0392b; }
  </style>
</head>
<body>
  <div class="container">

    <a href="/posts" class="back">All posts</a>

    <div class="card">
      <div class="card-header">
        <div class="post-id">Post #{{ $post['id'] }}</div>
        <h1 class="post-title">{{ $post['title'] }}</h1>
      </div>

      <div class="card-body">
        <p class="post-content">{{ $post['content'] }}</p>

        <div class="meta">
          <div class="meta-item">
            <label>Written by</label>
            <span>{{ $post['author_id'] }}</span>
          </div>
          <div class="meta-item">
            <label>Published</label>
            <span>{{ \Carbon\Carbon::parse($post['created_at'])->toRfc7231String(); }}</span>
          </div>
        </div>
      </div>

      <div class="card-footer">
        <a href=href={{route('posts.edit', $post)}} class="btn btn-edit">Edit post</a>
        <form action="/posts/{{ $post['id'] }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this post? This action can be undone later ');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete">
                    Delete 
                </button>
        </form>
      </div>
    </div>

  </div>
</body>
</html>
