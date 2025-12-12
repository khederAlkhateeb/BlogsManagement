<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Category Index</title>
</head>
<body class="container mt-5">
    <h1 class="mb-4 text-center">Categories</h1>

    <div class="mb-3 text-end">
        @if (auth()->user()->role === 'admin')
        <a href="{{ route('categories.create') }}" class="btn btn-primary">+ Create New Category</a>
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
                <th>Name</th>
                <th>Operations</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>
                    @auth
                    <a href="{{ route('categories.show',$category) }}" class="btn btn-info btn-sm">Show</a>
                    @if (auth()->user()->role === 'admin')
                    <a href="{{ route('categories.edit',$category) }}" class="btn btn-warning btn-sm">Update</a>
                    <form action="{{ route('categories.destroy',$category) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                    @endif
                    @endauth
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if (auth()->user()->role === 'admin')
    <a href="{{ route('categoryTrash') }}" class="btn btn-warning btn-sm">Trash</a>
    @endif
    <a href="{{ route('blogs.index') }}" class="btn btn-primary">Blogs</a>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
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
    <title>Categoryindex</title>
</head>
<body>
    <table border="1">
        <tr>
            <th>Name</th>
            <th>Operations</th>
        </tr>
        @foreach ($categories as $category)
        <tr>
            <td>{{ $category->name }}</td>
            <td>
                <a href="{{route('categories.show',$category)}}"><button>Show</button></a>
                <form action="{{route('categories.destroy',$category)}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <input type="submit" value="DELETE">
                </form>
                <a href="{{route('categories.edit',$category)}}"><button>UPDATE</button></a>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html> --}}
