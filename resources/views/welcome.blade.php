<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])</head>
<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="text-center">

            <h1 class="mb-4">Welcome to Blog System</h1>

                <div class="d-flex justify-content-center gap-3">

                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary px-4">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-success px-4">Login</a>

                            <a href="{{ route('register') }}" class="btn btn-outline-primary px-4">Register</a>


                    @endauth

                </div>


        </div>
    </div>

</body>
</html>
