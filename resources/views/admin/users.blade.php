@extends('layouts.app')

@section('title', 'Users')

@section('content')
<main class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 mb-1"><i class="bi bi-people"></i> Users</h1>
            <p class="text-muted mb-0">{{ count($users ?? []) }} registered users</p>
        </div>
        <a href="{{ url('/admin') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Dashboard
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users ?? [] as $u)
                        <tr>
                            <td>{{ $u['id'] }}</td>
                            <td>
                                {{ $u['username'] }}
                                @if((int) ($u['id'] ?? 0) === (int) ($me ?? -1))
                                    <span class="badge bg-secondary">you</span>
                                @endif
                            </td>
                            <td>{{ $u['email'] }}</td>
                            <td>
                                @if(($u['role'] ?? '') === 'admin')
                                    <span class="badge bg-warning text-dark">admin</span>
                                @else
                                    <span class="badge bg-light text-dark border">user</span>
                                @endif
                            </td>
                            <td>{{ $u['created_at'] }}</td>
                            <td class="text-end">
                                <a
                                    href="{{ url('/admin/users/' . $u['id'] . '/edit') }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                @if((int) ($u['id'] ?? 0) !== (int) ($me ?? -1) && !(($u['role'] ?? '') === 'admin' && (int) ($adminCount ?? 0) <= 1))
                                    <form
                                        action="#"
                                        method="post"
                                        class="d-inline"
                                        onsubmit="return confirm('Delete this user? This cannot be undone.') && false;">

                                        <input type="hidden" name="id" value="{{ $u['id'] }}">

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="btn btn-sm btn-outline-danger" disabled
                                            title="This account is protected">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</main>
@endsection
