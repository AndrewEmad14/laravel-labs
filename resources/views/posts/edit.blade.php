<x-app-layout>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Post</title>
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

    .card-header p {
      font-size: 11px;
      font-weight: 500;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: #888;
      margin-bottom: 10px;
    }

    .card-header h1 {
      font-family: 'DM Serif Display', serif;
      font-size: 32px;
      font-weight: 400;
      letter-spacing: -.5px;
    }

    .card-body {
      padding: 32px 36px;
      display: flex;
      flex-direction: column;
      gap: 22px;
    }

    .field {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    label {
      font-size: 11px;
      font-weight: 500;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: #aaa;
    }

    input[type="text"],
    textarea {
      font-family: 'DM Sans', sans-serif;
      font-size: 15px;
      color: #1a1a18;
      background: #faf9f7;
      border: 1px solid #e8e5df;
      border-radius: 8px;
      padding: 12px 16px;
      width: 100%;
      transition: border-color .15s, box-shadow .15s;
      outline: none;
      resize: none;
    }

    input[type="text"]:focus,
    textarea:focus {
      border-color: #1a1a18;
      box-shadow: 0 0 0 3px rgba(26,26,24,.07);
    }

    textarea { height: 140px; }

    .card-footer {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 8px;
      padding: 20px 36px;
      border-top: 1px solid #f0ede8;
      background: #faf9f7;
    }

    .btn-cancel {
      display: inline-flex;
      align-items: center;
      font-size: 13px;
      font-weight: 500;
      color: #888;
      text-decoration: none;
      padding: 8px 16px;
      border-radius: 8px;
      transition: color .15s;
    }

    .btn-cancel:hover { color: #1a1a18; }

    .btn-submit {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: #1a1a18;
      color: #f5f3ee;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px;
      font-weight: 500;
      padding: 10px 22px;
      border-radius: 100px;
      border: none;
      cursor: pointer;
      transition: background .2s, transform .15s;
    }

    .btn-submit:hover { background: #3a3a36; transform: translateY(-1px); }

    select {
      font-family: 'DM Sans', sans-serif;
      font-size: 15px;
      color: #1a1a18;
      background: #faf9f7;
      border: 1px solid #e8e5df;
      border-radius: 8px;
      padding: 12px 16px;
      width: 100%;
      outline: none;
      cursor: pointer;
      transition: border-color .15s, box-shadow .15s;
    }

    select:focus {
      border-color: #1a1a18;
      box-shadow: 0 0 0 3px rgba(26,26,24,.07);
    }
    .upload-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: #faf9f7;
        border: 2px dashed #e8e5df;
        border-radius: 8px;
        padding: 28px 16px;
        cursor: pointer;
        transition: border-color .15s, background .15s;
      }

      .upload-btn:hover {
        border-color: #1a1a18;
        background: #f5f3ee;
      }

      .upload-icon {
        font-size: 22px;
        color: #aaa;
      }

      .upload-text {
        font-size: 14px;
        font-weight: 500;
        color: #1a1a18;
      }

      .upload-hint {
        font-size: 11px;
        color: #bbb;
        letter-spacing: .04em;
      }
  </style>
</head>
<body>
  <div class="container">

    <a href="/posts/{{ $post['id'] }}" class="back">Back to post</a>

    <div class="card">
      <div class="card-header">
        <p>Post #{{ $post['id'] }}</p>
        <h1>Edit Post</h1>
      </div>

      <form action="{{ route('posts.update',$post)  }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="card-body">
          <div class="field">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" placeholder="Enter post title" value="{{ old('title', $post['title']) }}">
                @error('title')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
          </div>
          @if ($post->image)
            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" />
            @else
                <p>No image uploaded</p>
          @endif
          <div class="field">
            <label for="content">Content</label>
            <textarea id="content" name="content" placeholder="Write your post content here...">{{ old('content', $post['content']) }}</textarea>
              @error('content')
                <div class="alert alert-danger">{{ $message }}</div>
          @enderror
          </div>
          <div class="field">
            <label for="image">Image</label>
            <label for="image" class="upload-btn">
              <span class="upload-icon">↑</span>
              <span class="upload-text">Choose an image</span>
              <span class="upload-hint">PNG, JPG up to 10MB</span>
            </label>
            <input type="file" id="image" name="image" accept="image/*" style="display:none;" onchange="this.previousElementSibling.querySelector('.upload-text').textContent = this.files[0]?.name || 'Choose an image'">
            @error('image')
              <div class="alert alert-danger">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="card-footer">
          <a href={{ route('posts.index') }} class="btn-cancel">Cancel</a>
          <button type="submit" class="btn-submit">Save changes</button>
        </div>
      </form>
    </div>

  </div>
</body>
</html>
</x-app-layout>