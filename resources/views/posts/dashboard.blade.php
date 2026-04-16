<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>

<body>
    <h1>Dashboard</h1>

    <p>Welcome, {{ auth()->user()->name }}</p>

    <a href="{{ route('posts.index') }}">View All Posts</a>
    <a href="{{ route('posts.create') }}">Create Post</a>

    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit">Logout</button>
    </form>

    @if (session('success'))
    <p>{{ session('success') }}</p>
    @endif

    <hr>

    @forelse ($posts as $post)
    <div>
        <h2>{{ $post->title }}</h2>
        <p>{{ $post->body }}</p>
        <small>By: {{ $post->user->name }}</small>

        @if ($post->user_id === auth()->id())
        <div>
            <a href="{{ route('posts.edit', $post) }}">Edit</a>

            <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </div>
        @endif
    </div>
    <hr>
    @empty
    <p>No posts found.</p>
    @endforelse
</body>

</html>