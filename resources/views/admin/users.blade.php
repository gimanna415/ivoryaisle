@extends('layouts.admin')

@section('title', 'Manage Users')

@push('styles')
    <style>
        :root {
            --primary-black: #1a1a1a;
            --secondary-black: #2d2d2d;
            --light-black: #3a3a3a;
            --dark-gray: #4a4a4a;
            --medium-gray: #6c6c6c;
            --light-gray: #e0e0e0;
            --off-white: #f8f9fa;
            --pure-white: #ffffff;
            --accent-color: #000000;
            --border-color: #dee2e6;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: center;
            padding: 1rem 0;
        }

        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-item .page-link {
            font-family: 'Montserrat', sans-serif;
            color: var(--primary-black);
            background-color: var(--pure-white);
            border: 1px solid var(--border-color);
            padding: 0.5rem 0.75rem;
            transition: all 0.2s ease;
        }

        .pagination .page-item .page-link:hover {
            color: var(--pure-white);
            background-color: var(--primary-black);
            border-color: var(--primary-black);
        }

        .pagination .page-item.active .page-link {
            color: var(--pure-white);
            background-color: var(--primary-black);
            border-color: var(--primary-black);
        }

        .pagination .page-item.disabled .page-link {
            color: var(--medium-gray);
            background-color: var(--off-white);
            border-color: var(--border-color);
        }

        .pagination-info {
            font-family: 'Montserrat', sans-serif;
            color: var(--medium-gray);
            font-size: 0.9rem;
            text-align: center;
            margin-top: 0.5rem;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--off-white);
            color: var(--primary-black);
        }

        .section-title,
        .card-header h5,
        .badge,
        .user-detail-title,
        .stat-number {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        .card {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background-color: var(--pure-white);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
        }

        .card-header {
            background-color: var(--primary-black) !important;
            color: var(--pure-white) !important;
            border-bottom: 1px solid var(--border-color);
            font-weight: 600;
            padding: 1rem 1.25rem;
            border-radius: 8px 8px 0 0 !important;
            font-family: 'Playfair Display', serif;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background-color: var(--primary-black);
            color: var(--pure-white);
            border-bottom: 2px solid var(--accent-color);
            font-weight: 600;
            padding: 1rem;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            font-family: 'Playfair Display', serif;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-top: 1px solid var(--border-color);
            color: var(--secondary-black);
            font-family: 'Montserrat', sans-serif;
        }

        .table tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.03);
        }

        .btn {
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
            border-radius: 4px;
            transition: all 0.2s ease;
            padding: 0.5rem 1rem;
        }

        .btn-warning {
            background-color: var(--primary-black);
            border-color: var(--primary-black);
            color: var(--pure-white);
        }

        .btn-warning:hover {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            color: var(--pure-white);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-outline-secondary {
            border-color: var(--medium-gray);
            color: var(--medium-gray);
        }

        .btn-outline-secondary:hover {
            background-color: var(--medium-gray);
            border-color: var(--medium-gray);
            color: var(--pure-white);
        }

        .btn-outline-primary,
        .btn-outline-warning,
        .btn-outline-danger {
            border-width: 1px;
        }

        .btn-outline-primary:hover,
        .btn-outline-warning:hover,
        .btn-outline-danger:hover {
            transform: translateY(-1px);
        }

        .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
            border-radius: 4px;
            font-family: 'Playfair Display', serif;
        }

        .badge-admin {
            background-color: var(--primary-black) !important;
        }

        .badge-user {
            background-color: var(--medium-gray) !important;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--border-color);
            border-radius: 4px;
            padding: 0.5rem 0.75rem;
            font-family: 'Montserrat', sans-serif;
            color: var(--primary-black);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-black);
            box-shadow: 0 0 0 0.25rem rgba(26, 26, 26, 0.1);
        }

        .form-label {
            font-weight: 500;
            color: var(--primary-black);
            margin-bottom: 0.5rem;
            font-family: 'Playfair Display', serif;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            color: var(--primary-black);
            border-bottom: 2px solid var(--accent-color);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
        }

        h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            color: var(--primary-black);
        }

        .text-center.py-4 {
            padding: 3rem 1rem;
            background-color: var(--off-white);
        }

        .text-muted {
            color: var(--medium-gray) !important;
            font-family: 'Montserrat', sans-serif;
        }

        .btn-create {
            background-color: var(--pure-white);
            color: var(--primary-black);
            border: 2px solid var(--primary-black);
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        .btn-create:hover {
            background-color: var(--primary-black);
            color: var(--pure-white);
            border: 2px solid var(--primary-black);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .user-detail-title {
            font-family: 'Playfair Display', serif;
            color: var(--primary-black);
            border-bottom: 1px solid var(--light-gray);
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
        }

        .user-detail-text {
            font-family: 'Montserrat', sans-serif;
            color: var(--secondary-black);
            line-height: 1.6;
        }

        .form-text {
            font-family: 'Montserrat', sans-serif;
            font-size: 0.875rem;
            color: var(--medium-gray);
        }

        .alert {
            font-family: 'Montserrat', sans-serif;
        }

        .alert h5 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 0.5rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-black);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            margin-right: 10px;
        }

        .user-name-with-avatar {
            display: flex;
            align-items: center;
        }

        .user-stats p {
            font-family: 'Montserrat', sans-serif;
            margin-bottom: 0.5rem;
        }

        .user-stats strong {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            h2 {
                font-size: 1.5rem;
            }
            
            .card-header h5 {
                font-size: 1.1rem;
            }
            
            .btn-create, .btn-warning {
                padding: 0.4rem 0.8rem;
                font-size: 0.9rem;
            }
            
            .table-responsive {
                border: none;
            }
            
            .pagination {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .page-item {
                margin-bottom: 0.25rem;
            }
        }
    </style>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Manage Users</h2>
        <a href="{{ route('admin.users.create') }}" class="btn btn-create">
            <i class="bi bi-plus-lg me-2"></i>Add New User
        </a>
    </div>

    @if(isset($formType) && $formType == 'create')
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Add New User</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name"
                                value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                                value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone"
                                value="{{ old('phone') }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role *</label>
                            <select class="form-select @error('role') is-invalid @enderror" name="role" required>
                                <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password *</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" name="password"
                                required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirm Password *</label>
                            <input type="password" class="form-control" name="password_confirmation" required>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-create">
                            <i class="bi bi-save me-2"></i>Save User
                        </button>

                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if(isset($formType) && $formType == 'edit' && isset($user))
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Edit User: {{ $user->name }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name"
                                value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                                value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone"
                                value="{{ old('phone', $user->phone) }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role *</label>
                            <select class="form-select @error('role') is-invalid @enderror" name="role" required>
                                <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">New Password (Optional)</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" name="password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Leave empty to keep current password</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" name="password_confirmation">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save me-2"></i>Update User
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if(isset($formType) && $formType == 'show' && isset($user))
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0" style="color: white;">User Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="user-detail-title">Basic Information</h6>
                        <div class="user-detail-text">
                            <p><strong>ID:</strong> {{ $user->id }}</p>
                            <p><strong>Name:</strong> {{ $user->name }}</p>
                            <p><strong>Email:</strong> {{ $user->email }}</p>
                            <p><strong>Phone:</strong> {{ $user->phone ?? '-' }}</p>
                            <p><strong>Role:</strong>
                                @if($user->role == 'admin')
                                    <span class="badge badge-admin">Admin</span>
                                @else
                                    <span class="badge badge-user">User</span>
                                @endif
                            </p>
                            <p><strong>Email Verified:</strong>
                                @if($user->email_verified_at)
                                    <span class="badge badge-admin">Verified</span>
                                @else
                                    <span class="badge badge-user">Not Verified</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="user-detail-title">Avatar</h6>
                        <div class="d-flex align-items-center mb-4">
                            <div class="user-avatar" style="width: 80px; height: 80px; font-size: 2rem;">
                                {{ strtoupper($user->name[0]) }}
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-1">{{ $user->name }}</h5>
                                <p class="text-muted mb-0">{{ $user->email }}</p>
                            </div>
                        </div>

                        <div class="user-stats">
                            <h6 class="user-detail-title">Statistics</h6>
                            <p><strong>Total Bookings:</strong> {{ $user->bookings_count ?? 0 }}</p>
                            <p><strong>Member Since:</strong> {{ $user->created_at->format('d M Y') }}</p>
                            <p><strong>Last Updated:</strong> {{ $user->updated_at->format('d M Y') }}</p>
                            <p><strong>Last Login:</strong> {{ $user->last_login_at ? $user->last_login_at->format('d M Y H:i') : 'Never' }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Back to List
                    </a>
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning ms-2">
                        <i class="bi bi-pencil-square me-2"></i>Edit
                    </a>
                    @if($user->id !== auth()->id())
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Delete this user?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger ms-2">
                                <i class="bi bi-trash me-2"></i>Delete
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if(!isset($formType) || $formType == 'index')
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Member Since</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>
                                        <div class="user-name-with-avatar">
                                            <div class="user-avatar">{{ strtoupper($user->name[0]) }}</div>
                                            <div>
                                                <strong style="font-family: 'Playfair Display', serif;">{{ $user->name }}</strong><br>
                                                <small class="text-muted">{{ $user->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone ?? '-' }}</td>
                                    <td>
                                        @if($user->role === 'admin')
                                            <span class="badge badge-admin">Admin</span>
                                        @else
                                            <span class="badge badge-user">User</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->created_at->format('d M Y') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-outline-primary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-outline-warning">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            @if($user->id !== auth()->id())
                                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                                    onsubmit="return confirm('Delete this user?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bi bi-people fs-1 mb-3" style="color: var(--light-gray);"></i>
                                        <h5 style="color: var(--primary-black);">No Users Found</h5>
                                        <p class="text-muted">Add your first user to get started</p>
                                        <a href="{{ route('admin.users.create') }}" class="btn btn-warning mt-2">
                                            <i class="bi bi-plus-lg me-2"></i>Add User
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                    <div class="card-footer">
                        <div class="pagination-wrapper">
                            {{ $users->links('vendor.pagination.bootstrap-5') }}
                        </div>
                        
                        <div class="pagination-info">
                            Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} results
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const phoneInputs = document.querySelectorAll('input[name="phone"]');
        
        phoneInputs.forEach(function(input) {
            input.addEventListener('input', function(e) {
                e.target.value = e.target.value.replace(/[^\d+()-]/g, '');
            });
        });
        
        const deleteForms = document.querySelectorAll('form[action*="destroy"]');
        deleteForms.forEach(function(form) {
            form.addEventListener('submit', function(e) {
                if (this.querySelector('button[type="submit"]').hasAttribute('disabled')) {
                    e.preventDefault();
                    return false;
                }
                
                this.querySelector('button[type="submit"]').setAttribute('disabled', 'disabled');
                this.querySelector('button[type="submit"]').innerHTML = '<i class="bi bi-trash me-2"></i>Deleting...';
            });
        });
    });
</script>
@endpush