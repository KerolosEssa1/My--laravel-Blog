@extends('layouts.app')

@section('title', 'Login')

@section('content')
<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-4 text-center"><i class="bi bi-box-arrow-in-right"></i> Login</h1>

                    <form action="#" method="post" onsubmit="return false;">

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email"
                                   class="form-control"
                                   value="" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password"
                                   class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>

                    <p class="text-center mt-3 mb-0">
                        No account yet? <a href="{{ url('/register') }}">Register</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
