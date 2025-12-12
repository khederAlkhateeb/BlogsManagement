<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Trash</title>
</head>
<body class="p-6">

    <h1 class="text-3xl font-bold mb-6 text-center">Trash Overview</h1>
        @if(session('restore'))
            <div class="alert alert-success">{{ session('restore') }}</div>
        @endif
        @if(session('delete'))
            <div class="alert alert-danger">{{ session('delete') }}</div>
        @endif
    <div class="flex gap-6">
        <div class="w-1/2">
            <h2 class="text-xl font-semibold mb-3">Blog Trash</h2>
            <table class="table table-bordered table-striped shadow w-full">
                <thead class="table-dark">
                    <tr>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Image</th>
                        <th>Operations</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($blogTrash as $blog)
                    <tr>
                        <td>{{ $blog->title }}</td>
                        <td>{{ $blog->content }}</td>
                        <td>
                            @if($blog->image)
                                <img src="{{ asset('storage/'.$blog->image) }}" width="80" class="img-thumbnail">
                            @else
                                <span class="text-muted">No image</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('blogs.restore',$blog->id) }}" class="btn btn-info btn-sm">Restore</a>

                            <form action="{{ route('blogs.forceDelete',$blog->id) }}" method="POST" style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"  onclick="return confirm('Are you sure you want to delete this blog?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="w-1/2">
            <h2 class="text-xl font-semibold mb-3">Category Trash</h2>

            <table class="table table-bordered table-striped shadow w-full">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Operations</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categoryTrash as $category)
                    <tr>
                        <td>{{ $category->name }}</td>

                        <td>
                            @if (auth()->user()->role === 'admin')
                            <a href="{{ route('categories.restore',$category->id) }}" class="btn btn-info btn-sm">Restore</a>

                            <form action="{{ route('categories.forceDelete',$category->id) }}" method="POST" style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"  onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
                            </form>
                            @endif
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
    @if ($goBackButton == 'blog')
        <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Go Back</a>
    @endif
    @if ($goBackButton == 'category')
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Go Back</a>
    @endif
</body>

</html>
