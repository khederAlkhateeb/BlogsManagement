<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Create Category</title>
</head>
<body class="container mt-5">
    <h1 class="mb-4 text-center">Create New Category</h1>

    <form action="{{ route('categories.store') }}" method="POST" class="card p-4 shadow">
        @csrf
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter category name">
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-primary">Create</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Go Back</a>
        </div>
    </form>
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
    <title>Create Category</title>
</head>
<body>
    <h1>Create New Category</h1>
    <form action="{{route('categories.store')}}" method="POST">
        @csrf
        <div>
            <label for="">Name</label>
            <input type="text" name="name">
        </div>
        <div>
            <input type="submit" value="Create">
        </div>
    </form>
</body>
</html> --}}
