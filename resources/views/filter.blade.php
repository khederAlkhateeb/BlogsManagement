<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Blog Filter</title>
</head>
<body class="container mt-5">

    <h1 class="mb-5 text-center">Filtered Blogs</h1>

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
                    <a href="{{ route('blogs.show',$blog) }}" class="btn btn-info btn-sm">Show</a>
                    @if (auth()->user()->role === 'admin')
                    <a href="{{ route('blogs.edit',$blog) }}" class="btn btn-warning btn-sm">Update</a>
                    <form action="{{ route('blogs.destroy',$blog) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Go Back</a>
</body>
</html>
