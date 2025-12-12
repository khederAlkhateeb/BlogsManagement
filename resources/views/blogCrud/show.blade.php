<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>BlogShow</title>
</head>
<body class="container mt-5">
    <h1 class="mb-4 text-center">Blog Details</h1>

    <table class="table table-bordered table-striped shadow">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Content</th>
                <th>Image</th>
                <th>Categories</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $blog->title }}</td>
                <td>{{ $blog->content }}</td>
                <td>
                    @if($blog->image)
                        <img src="{{ asset('storage/'.$blog->image) }}" alt="Blog Image" width="120" class="img-thumbnail">
                    @else
                        <span class="text-muted">No image</span>
                    @endif
                </td>
                <td>
                    @foreach ($blog->categories->take(3) as $category)
                        <span class="badge bg-primary">{{ $category->name }}</span>
                    @endforeach
                    {{-- simple way to controle the overflow... --}}
                    @if($blog->categories->count() > 3)
                        <span class="badge bg-secondary">+{{ $blog->categories->count() - 3 }}</span>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <div class="text-center mt-3">
    {{-- @if ($goBackButton == 'blog') --}}
        <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Go Back</a>
    {{-- @endif --}}
    {{-- @if ($goBackButton == 'filter')
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Go Back</a>
    @endif --}}
    </div>
</body>
</html>
{{-- before using bootstrap: --}}
{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href=@vite('resources/css/app.css')
    <title>BlogShow</title>
</head>
<body>
    <table border="1">
        <tr>
            <th>Title</th>
            <th>Content</th>
            <th>Image</th>
            <th>Operations</th>
        </tr>
        <tr>
            <td>{{ $blog->title }}</td>
            <td>{{ $blog->content }}</td>
            <td>{{ $blog->image }}</td>
            <td>
                <form action="{{route('blogs.destroy',$blog)}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <input type="submit" value="DELETE">
                </form>
                <a href="{{route('blogs.edit',$blog)}}"><button>UPDATE</button></a>
            </td>
        </tr>
    </table>
    <a href="{{url()->previous() }}"><button>GO Back</button></a>
</body>
</html> --}}
