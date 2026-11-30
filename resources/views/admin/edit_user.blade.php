@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h1 class="h3 mb-0"><i class="bi bi-person-gear"></i> Edit User</h1>
                <a href="{{ url('/admin/users') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Users
                </a>
            </div>

            @if($lastAdmin ?? false)
                <div class="alert alert-warning">
                    This is the last remaining admin. The role cannot be changed away from admin.
                </div>
            @endif

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form action="#" method="post" onsubmit="return false;">

                        <input type="hidden" name="id" value="{{ $user['id'] ?? '' }}">

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" id="username" class="form-control"
                                   maxlength="50" value="{{ $user['username'] ?? '' }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control"
                                   maxlength="100" value="{{ $user['email'] ?? '' }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select name="role" id="role" class="form-select">
                                <option value="user" @if(($user['role'] ?? '') === 'user') selected @endif>user</option>
                                <option value="admin" @if(($user['role'] ?? '') === 'admin') selected @endif>admin</option>
                            </select>
                        </div>

                        <hr class="my-4">

                        <h2 class="h6 text-uppercase text-muted mb-3">Reset Password</h2>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">
                                New Password <span class="text-muted">(optional)</span>
                            </label>
                            <input type="password" name="new_password" id="new_password" class="form-control"
                                   minlength="6" autocomplete="new-password">
                            <div class="form-text">Leave blank to keep the current password. Minimum 6 characters.</div>
                        </div>

                        <div class="mb-4">
                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                            <input type="password" name="confirm_password" id="confirm_password" class="form-control"
                                   autocomplete="new-password">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Save Changes
                            </button>
                            <a href="{{ url('/admin/users') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</main>
@endsection
