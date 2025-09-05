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
    <div class="row justify-content-center">
        <div class="col-md-6">

            {{-- Card --}}
            <div class="card shadow-lg rounded-4">
                <div class="green">
                    <h4>Login</h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('login') }}" method="POST">
                        @csrf

                        {{-- Email --}}
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required autofocus>
                        </div>

                        {{-- Password --}}
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
{{-- 
                        Remember me
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label for="remember" class="form-check-label">Remember me</label>
                        </div> --}}

                        <button type="submit" class="btn btn-success w-100">Login</button>
                        <a href="/" class="btn btn-secondary">Back</a>
                    </form>
                </div>

                {{-- <div class="card-footer text-center">
                    <small>Don’t have an account? <a href="{{ url('/register') }}">Register here</a></small>
                </div> --}}
            </div>
            {{-- End Card --}}

        </div>
    </div>
</div>

</body>
</html>
