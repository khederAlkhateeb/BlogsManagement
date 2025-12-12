<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Category Show</title>
</head>
<body class="container mt-5">
    <h1 class="mb-4 text-center">Category Details</h1>

    <table class="table table-bordered table-striped shadow">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Blogs</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $category->name }}</td>
                <td>
                    @foreach ($category->blogs->take(3) as $blog)
                        <span class="badge bg-primary">{{ $blog->title }}</span>
                    @endforeach
                    @if($category->blogs->count() > 3)
                        <span class="badge bg-secondary">+{{ $category->blogs->count() - 3 }}</span>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <div class="text-center mt-3">
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Go Back</a>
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
    <title>CategoryShow</title>
</head>
<body>
    <table border="1">
        <tr>
            <th>Name</th>
            <th>Operations</th>
        </tr>
        <tr>
            <td>{{ $category->name }}</td>
            <td>
                <form action="{{route('categories.destroy',$category)}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <input type="submit" value="DELETE">
                </form>
                <a href="{{route('categories.edit',$category)}}"><button>UPDATE</button></a>
            </td>
        </tr>
    </table>
    <a href="{{url()->previous()}}"><button>GO Back</button></a>
</body>
</html> --}}
