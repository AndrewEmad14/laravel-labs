<x-app-layout>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $post->title }}</title>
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

    /* ── Card ── */
    .card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 1px 3px rgba(0,0,0,.07), 0 4px 16px rgba(0,0,0,.04);
      overflow: hidden;
      margin-bottom: 24px;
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

    .card-body { padding: 32px 36px; }

    .post-content {
      font-size: 16px;
      line-height: 1.8;
      color: #444;
      margin-bottom: 36px;
    }

    .meta {
      display: flex;
      gap: 32px;
      flex-wrap: wrap;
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
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      padding: 16px 36px;
      border-top: 1px solid #f0ede8;
      background: #faf9f7;
    }

    .card-footer-actions { display: flex; gap: 8px; }

    /* ── Buttons ── */
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      text-decoration: none;
      font-family: 'DM Sans', sans-serif;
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
    .btn-like   { background: #fde8f5; color: #b0336a; }

    /* ── Section title ── */
    .section-title {
      font-size: 11px;
      font-weight: 500;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: #aaa;
      margin-bottom: 16px;
      padding-bottom: 8px;
      border-bottom: 1px solid #f0ede8;
    }

    /* ── Comments ── */
    .comments-body { padding: 28px 36px; }

    .comment {
      padding: 16px 0;
      border-bottom: 1px solid #f0ede8;
    }

    .comment:last-child { border-bottom: none; }

    .comment-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 8px;
    }

    .comment-author {
      font-size: 13px;
      font-weight: 500;
      color: #1a1a18;
    }

    .comment-date {
      font-size: 11px;
      color: #bbb;
    }

    .comment-content {
      font-size: 14px;
      line-height: 1.7;
      color: #555;
      margin-bottom: 10px;
    }

    .comment-footer {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .btn-like-sm {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      font-family: 'DM Sans', sans-serif;
      font-size: 12px;
      font-weight: 500;
      padding: 4px 10px;
      border-radius: 6px;
      border: none;
      cursor: pointer;
      background: #fde8f5;
      color: #b0336a;
      transition: opacity .15s;
    }

    .btn-like-sm:hover { opacity: .75; }

    .like-count-sm {
      font-size: 12px;
      color: #bbb;
    }

    .no-comments {
      text-align: center;
      padding: 32px 0;
      color: #bbb;
      font-size: 14px;
    }

    /* ── Add comment ── */
    .add-comment-body { padding: 28px 36px 0; }

    textarea {
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      color: #1a1a18;
      background: #faf9f7;
      border: 1px solid #e8e5df;
      border-radius: 8px;
      padding: 12px 16px;
      width: 100%;
      height: 100px;
      resize: none;
      outline: none;
      transition: border-color .15s, box-shadow .15s;
    }

    textarea:focus {
      border-color: #1a1a18;
      box-shadow: 0 0 0 3px rgba(26,26,24,.07);
    }

    .add-comment-footer {
      display: flex;
      justify-content: flex-end;
      padding: 14px 36px;
      border-top: 1px solid #f0ede8;
      background: #faf9f7;
      margin-top: 16px;
    }

    .btn-submit {
      background: #1a1a18;
      color: #f5f3ee;
      border-radius: 100px;
      padding: 10px 22px;
    }

    .btn-submit:hover { background: #3a3a36; }
  </style>
</head>
<body>
  <div class="container">

    <a href="{{ route('posts.index') }}" class="back">All posts</a>
     
    {{-- ── Post card ── --}}
    <div class="card">
      <div class="card-header">
        <div class="post-id">Post #{{ $post->id }}</div>
        <h1 class="post-title">{{ $post->title }}</h1>
      </div>
        
      <div class="card-body">
         @if ($post->image)
        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" />
        @else
            <p>No image uploaded</p>
        @endif
   
        <p class="post-content">{{ $post->content }}</p>
        <div class="meta">
          <div class="meta-item">
            <label>Written by</label>
            <span>{{ $post->author->name ?? $post->author_id }}</span>
          </div>
          <div class="meta-item">
            <label>Published</label>
            <span>{{ \Carbon\Carbon::parse($post->created_at)->toRfc7231String() }}</span>
          </div>
          <div class="meta-item">
            <label>Comments</label>
            <span>{{ $post->comments->count() }}</span>
          </div>
          <div class="meta-item">
            <label>Likes</label>
            <span>{{ $post->likes->count() }}</span>
          </div>
        </div>
      </div>

      <div class="card-footer">
        {{-- Like post --}}
        <form action="{{ route('posts.likepost',$post) }}" method="POST">
          @csrf
          <input type="hidden" name="likeable_type" value="App\Models\Post">
          <input type="hidden" name="likeable_id" value="{{ $post->id }}">
          <button type="submit" class="btn btn-like">♥ Like &nbsp;<span style="color:#dbb; font-weight:400;">{{ $post->likes->count() }}</span></button>
        </form>

        <div class="card-footer-actions">
          <a href="{{ route('posts.edit', $post) }}" class="btn btn-edit">Edit post</a>
          <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this post? This action can be undone later.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-delete">Delete</button>
          </form>
        </div>
      </div>
    </div>

    {{-- ── Comments list ── --}}
    <div class="card">
      <div class="comments-body">
        <div class="section-title">{{ $post->comments->count() }} Comments</div>

        @forelse ($post->comments as $comment)
          <div class="comment">
            <div class="comment-header">
              <span class="comment-author">{{ $comment->author->name ?? $comment->author_id }}</span>
              <span class="comment-date">{{ \Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}</span>
            </div>
            <p class="comment-content">{{ $comment->content }}</p>
            <div class="comment-footer">
              <form action="{{ route('posts.likecomment',[$post,$comment]) }}" method="POST">
                @csrf
                <input type="hidden" name="likeable_type" value="App\Models\Comment">
                <input type="hidden" name="likeable_id" value="{{ $comment->id }}">
                <button type="submit" class="btn-like-sm">♥ Like</button>
              </form>
              <span class="like-count-sm">{{ $comment->likes->count() }} likes</span>
            </div>
          </div>
        @empty
          <div class="no-comments">No comments yet. Be the first to comment!</div>
        @endforelse
      </div>
    </div>

    {{-- ── Add comment ── --}}
    <div class="card">
      <form action="{{ route('posts.comments.store',$post) }}" method="POST">
        @csrf
        <input type="hidden" name="post_id" value="{{ $post->id }}">
        <div class="add-comment-body">
          <div class="section-title">Leave a comment</div>
          <textarea name="content" placeholder="Write your comment here...">{{ old('content') }}</textarea>
        </div>
        <div class="add-comment-footer">
          <button type="submit" class="btn btn-submit">Post comment</button>
        </div>
      </form>
    </div>

  </div>
</body>
</html>
</x-app-layout>