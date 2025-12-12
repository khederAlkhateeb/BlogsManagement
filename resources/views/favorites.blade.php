<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Favorites</title>

    </head>

<body class="container py-5">

    <h1 class="text-center mb-4">Favorite Blogs</h1>

    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white">
            <h4 class="m-0">Your Favorites</h4>
        </div>

        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center">Blog Title</th>
                        <th class="text-center">Operation</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($favs as $fav)
                        <tr>
                            <td class="text-center fw-semibold">{{ $fav->title }}</td>

                            <td class="text-center">
                                <form action="{{ route('removeFromFavorite', $fav->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Remove
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center py-3 text-muted">
                                No favorites added yet...!
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('blogs.index') }}" class="btn btn-secondary px-4">Go Back</a>
    </div>

</body>
</html>
