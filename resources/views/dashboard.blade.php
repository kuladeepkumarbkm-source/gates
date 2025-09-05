<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <h1 class="mb-3">Welcome, {{ Auth::user()->name }}</h1>
        @if (Gate::allows('isAdmin'))
            
        <a href="#" class="btn btn-success">Admin panel</a>

         @endif
        <a href="{{ route('profile.show') }}" class="btn btn-primary me-2">Profile</a>
        <a href="{{ route('post.show') }}" class="btn btn-warning">Post</a>
    </div>
</div>

        <div class="row mt-4">
            <div class="col-6">
                <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

