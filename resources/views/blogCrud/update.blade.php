<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Update Blog</title>
</head>
<body class="container mt-5">
    <h1 class="mb-4 text-center">Update Blog</h1>

    <form action="{{ route('blogs.update',$blog) }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" value="{{ $blog->title }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="4">{{ $blog->content }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Image</label>
            @if($blog->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/'.$blog->image) }}" alt="Blog Image" width="120" class="img-thumbnail">
                </div>
            @endif
            <input type="file" name="image" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Categories</label>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 mt-2">
                @foreach ($categories as $category)
                    <label class="flex items-center gap-2 p-2 border rounded cursor-pointer">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                            {{ $blog->categories->contains($category->id) ? 'checked' : '' }}>
                        <span>{{ $category->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Go Back</a>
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
    <title>Update Blog</title>
</head>
<body>
    <h1>Update Blog</h1>
    <form action="{{route('blogs.update',$blog)}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div>
            <label for="">title</label>
            <input type="text" name="title" value="{{$blog['title']}}">
        </div>
        <div>
            <label for="">content</label>
            <input type="text" name="content" value="{{$blog['content']}}">
        </div>
        <div>
            <label for="">image</label>
            <input type="file" name="image" value="{{$blog['image']}}">
        </div>
        <div>
            <input type="submit" value="Update">
        </div>
    </form>
    <a href="{{url()->previous() }}"><button>GO Back</button></a>
</body>
</html> --}}
