<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Blog Index</title>
</head>
<body class="container mt-5">

    <h1 class="mb-6 text-center">Blogs</h1>
@auth

<div class="mb-4 text-center">
    <form action="{{route('filtering')}}" method="POST" class="d-flex justify-content-center align-items-center gap-2">
        @csrf
        <select name="filter" class="form-select w-auto">
            <option value="All">All</option>
            @foreach ($categories as $category)
            <option value="{{$category->id}}">{{$category->name}}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>
</div>
@endauth
    <div class="mb-3 text-end">
        {{-- only admin can see this button --}}
        @if (auth()->user()->role === 'admin')
        <a href="{{ route('blogs.create') }}" class="btn btn-primary">+ Create New Blog</a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('delete'))
        <div class="alert alert-danger">{{ session('delete') }}</div>
    @endif

    <table class="table table-bordered table-striped shadow">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Content</th>
                <th>Image</th>
                <th>Operations</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($blogs as $blog)
            <tr>
                <td>{{ $blog->title }}</td>
                <td>{{ $blog->content }}</td>
                <td>
                    @if($blog->image)
                        <img src="{{ asset('storage/'.$blog->image) }}" alt="Blog Image" width="100" class="img-thumbnail">
                    @else
                        <span class="text-muted">No image</span>
                    @endif
                </td>
                <td>
                    @auth
                    <a href="{{ route('blogs.show',$blog) }}" class="btn btn-info btn-sm">Show</a>
                        {{-- only admin can see this button --}}
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('blogs.edit',$blog) }}" class="btn btn-warning btn-sm">Update</a>
                            <form action="{{ route('blogs.destroy',$blog) }}" method="POST" style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        @endif
                            {{-- only user can see this button --}}
                            @if (auth()->user()->role === 'user')
                                {{-- if user didnt have this blog in his favorites...show the add button --}}
                                @if (!auth()->user()->blogs()->where('blog_id',$blog->id)->exists())
                                    <form action="{{ route('addToFavorites', $blog->id) }}" method="POST" style="display:inline-block">
                                        @csrf
                                        <button type="submit" class="btn btn-info btn-sm">Add To Favorite</button>
                                    </form>
                                @endif
                                {{-- if user have this blog in his favorites...show the remove button --}}
                                @if (auth()->user()->blogs()->where('blog_id',$blog->id)->exists())
                                    <form action="{{ route('removeFromFavorite', $blog->id) }}" method="POST" style="display:inline-block">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm">Remove From Favorite</button>
                                    </form>
                                @endif
                            @endif
                    @endauth
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{-- only admin can see this button --}}
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('blogTrash') }}" class="btn btn-warning btn-sm">Trash</a>
    @endif
    {{-- only user can see this button --}}
    @if (auth()->user()->role === 'user')
        <a href="{{ route('favorites') }}" class="btn btn-primary">Favorites</a>
    @endif
    <a href="{{ route('categories.index') }}" class="btn btn-primary">Categories</a>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>

</body>
</html>
