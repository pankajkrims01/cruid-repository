<!DOCTYPE html>
<html>
<head>
    <title>Posts</title>
</head>
<body>
<h1>All Posts</h1>

<form action="{{ route('posts.store') }}" method="POST">
    @csrf
    <input type="text" name="title" placeholder="Title">
    <textarea name="content" placeholder="Content"></textarea>
    <input type="hidden" name="user_id" value="1">
    <button type="submit">Add Post</button>
</form>

<hr>

@foreach ($posts as $post)
    <div>
        <h3>{{ $post->title }}</h3>
        <p>{{ $post->content }}</p>

        <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </div>
@endforeach

</body>
</html>
