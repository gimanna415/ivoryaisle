@extends('layouts.admin')

@section('title', 'Manage Venues')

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

    .bg-success {
        background-color: var(--primary-black) !important;
    }

    .bg-danger {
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

    .img-thumbnail,
    .img-fluid {
        border: 1px solid var(--border-color);
        border-radius: 4px;
    }

    .text-center.py-4 {
        padding: 3rem 1rem;
        background-color: var(--off-white);
    }

    .text-muted {
        color: var(--medium-gray) !important;
        font-family: 'Montserrat', sans-serif;
    }

    .badge.bg-success {
        background-color: var(--primary-black) !important;
    }

    .badge.bg-danger {
        background-color: var(--medium-gray) !important;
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

    .venue-detail-title {
        font-family: 'Playfair Display', serif;
        color: var(--primary-black);
        border-bottom: 1px solid var(--light-gray);
        padding-bottom: 0.5rem;
        margin-bottom: 1rem;
    }

    .venue-detail-text {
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

    .modal-title {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
    }

    .modal-body {
        font-family: 'Montserrat', sans-serif;
    }

    .btn-group .btn i {
        font-family: 'Montserrat', sans-serif;
    }

    .venue-image-caption {
        font-family: 'Montserrat', sans-serif;
        font-size: 0.875rem;
        color: var(--medium-gray);
        margin-top: 0.5rem;
    }

    .venue-stats p {
        font-family: 'Montserrat', sans-serif;
        margin-bottom: 0.5rem;
    }

    .venue-stats strong {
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
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Manage Venues</h2>
        <a href="{{ route('admin.venues.create') }}" class="btn btn-create">
            <i class="bi bi-plus-lg me-2"></i>Add New Venue
        </a>
    </div>

    @if(isset($formType) && $formType == 'create')
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Add New Venue</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.venues.store') }}" method="POST" enctype="multipart/form-data">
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
                            <label class="form-label">Location *</label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror" name="location"
                                value="{{ old('location') }}" required>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Capacity *</label>
                            <input type="number" class="form-control @error('capacity') is-invalid @enderror" name="capacity"
                                value="{{ old('capacity') }}" min="1" required>
                            @error('capacity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Price (Rp) *</label>
                            <input type="text" class="form-control @error('price') is-invalid @enderror" name="price"
                                value="{{ old('price') }}" placeholder="Contoh: 5000000" required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Masukkan angka tanpa titik atau koma</div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status *</label>
                            <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                                <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="unavailable" {{ old('status') == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Description *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" name="description"
                                rows="3" required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Image *</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" name="image"
                                accept="image/*" required>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Upload venue image (JPG, PNG, max 2MB)</div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-create">
                            <i class="bi bi-save me-2"></i>Save Venue
                        </button>

                        <a href="{{ route('admin.venues.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if(isset($formType) && $formType == 'edit' && isset($venue))
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Edit Venue: {{ $venue->name }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.venues.update', $venue->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name"
                                value="{{ old('name', $venue->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Location *</label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror" name="location"
                                value="{{ old('location', $venue->location) }}" required>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Capacity *</label>
                            <input type="number" class="form-control @error('capacity') is-invalid @enderror" name="capacity"
                                value="{{ old('capacity', $venue->capacity) }}" min="1" required>
                            @error('capacity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Price (Rp) *</label>
                            <input type="text" class="form-control @error('price') is-invalid @enderror" name="price"
                                value="{{ old('price', $venue->price) }}" placeholder="Contoh: 5000000" required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Masukkan angka tanpa titik atau koma</div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status *</label>
                            <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                                <option value="available" {{ $venue->status == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="unavailable" {{ $venue->status == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Description *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" name="description"
                                rows="3" required>{{ old('description', $venue->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Current Image</label><br>
                            @if($venue->image)
                                <img src="{{ asset('storage/' . $venue->image) }}" alt="{{ $venue->name }}"
                                    class="img-thumbnail mb-2" style="max-height: 150px;">
                            @endif

                            <label class="form-label">Change Image (Optional)</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" name="image"
                                accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Leave empty to keep current image</div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save me-2"></i>Update Venue
                        </button>
                        <a href="{{ route('admin.venues.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if(isset($formType) && $formType == 'show' && isset($venue))
        <div class="card mb-4">
            <div class="card-header">
<h5 class="mb-0" style="color: white;">Venue Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="venue-detail-title">Basic Information</h6>
                        <div class="venue-detail-text">
                            <p><strong>Name:</strong> {{ $venue->name }}</p>
                            <p><strong>Location:</strong> {{ $venue->location }}</p>
                            <p><strong>Capacity:</strong> {{ $venue->capacity }} people</p>
                            <p><strong>Price:</strong> Rp {{ number_format($venue->price, 0, ',', '.') }}</p>
                            <p><strong>Status:</strong>
                                @if($venue->status == 'available')
                                    <span class="badge" style="background-color: var(--primary-black);">Available</span>
                                @else
                                    <span class="badge" style="background-color: var(--medium-gray);">Unavailable</span>
                                @endif
                            </p>
                            <p><strong>Description:</strong><br>{{ $venue->description }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="venue-detail-title">Image</h6>
                        @if($venue->image)
                            <img src="{{ asset('storage/' . $venue->image) }}" alt="{{ $venue->name }}" class="img-fluid rounded">
                        @else
                            <div class="text-center py-5 bg-light rounded">
                                <i class="bi bi-image display-4 text-muted"></i>
                                <p class="mt-2">No Image</p>
                            </div>
                        @endif

                        <div class="mt-4 venue-stats">
                            <h6 class="venue-detail-title">Statistics</h6>
                            <p><strong>Total Bookings:</strong> {{ $venue->bookings_count ?? 0 }}</p>
                            <p><strong>Created:</strong> {{ $venue->created_at->format('d M Y') }}</p>
                            <p><strong>Last Updated:</strong> {{ $venue->updated_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top">
                    <a href="{{ route('admin.venues.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Back to List
                    </a>
                    <a href="{{ route('admin.venues.edit', $venue->id) }}" class="btn btn-warning ms-2">
                        <i class="bi bi-pencil-square me-2"></i>Edit
                    </a>
                    <form action="{{ route('admin.venues.destroy', $venue->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Delete this venue?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger ms-2">
                            <i class="bi bi-trash me-2"></i>Delete
                        </button>
                    </form>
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
                                <th>Name</th>
                                <th>Location</th>
                                <th>Price</th>
                                <th>Capacity</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($venues as $venue)
                                <tr>
                                    <td>{{ $venue->id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($venue->image)
                                                <img src="{{ asset('storage/' . $venue->image) }}" alt="{{ $venue->name }}"
                                                    class="rounded me-2"
                                                    style="width: 50px; height: 50px; object-fit: cover; border: 1px solid var(--border-color);">
                                            @endif
                                            <div>
                                                <strong style="font-family: 'Playfair Display', serif;">{{ $venue->name }}</strong><br>
                                                <small class="text-muted">{{ Str::limit($venue->description, 30) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $venue->location }}</td>
                                    <td>Rp {{ number_format($venue->price, 0, ',', '.') }}</td>
                                    <td>{{ $venue->capacity }}</td>
                                    <td>
                                        @if($venue->status == 'available')
                                            <span class="badge" style="background-color: var(--primary-black);">Available</span>
                                        @else
                                            <span class="badge" style="background-color: var(--medium-gray);">Unavailable</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.venues.show', $venue->id) }}" class="btn btn-outline-primary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.venues.edit', $venue->id) }}" class="btn btn-outline-warning">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('admin.venues.destroy', $venue->id) }}" method="POST"
                                                onsubmit="return confirm('Delete this venue?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bi bi-building fs-1 mb-3" style="color: var(--light-gray);"></i>
                                        <h5 style="color: var(--primary-black);">No Venues Found</h5>
                                        <p class="text-muted">Add your first venue to get started</p>
                                        <a href="{{ route('admin.venues.create') }}" class="btn btn-warning mt-2">
                                            <i class="bi bi-plus-lg me-2"></i>Add Venue
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($venues->hasPages())
                    <div class="card-footer">
                        <div class="pagination-wrapper">
                            {{ $venues->links('vendor.pagination.bootstrap-5') }}
                        </div>
                        
                        <div class="pagination-info">
                            Showing {{ $venues->firstItem() }} to {{ $venues->lastItem() }} of {{ $venues->total() }} results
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
        const priceInputs = document.querySelectorAll('input[name="price"]');
        
        priceInputs.forEach(function(input) {
            input.addEventListener('blur', function(e) {
                let value = e.target.value.replace(/[^\d]/g, '');
                if (value) {
                    value = parseInt(value).toLocaleString('id-ID');
                }
                e.target.value = value;
            });
            
            input.addEventListener('focus', function(e) {
                let value = e.target.value.replace(/\./g, '');
                e.target.value = value;
            });
            
            input.addEventListener('input', function(e) {
                e.target.value = e.target.value.replace(/[^\d]/g, '');
                
                if (e.target.value.length > 3) {
                    const formatted = parseInt(e.target.value).toLocaleString('id-ID');
                    e.target.setAttribute('data-preview', 'Rp ' + formatted);
                } else {
                    e.target.removeAttribute('data-preview');
                }
            });
        });
        
        priceInputs.forEach(function(input) {
            if (input.value) {
                let value = input.value.replace(/[^\d]/g, '');
                if (value) {
                    input.value = parseInt(value).toLocaleString('id-ID');
                }
            }
        });
    });
    
    document.addEventListener('DOMContentLoaded', function() {
        const forms = document.querySelectorAll('form');
        forms.forEach(function(form) {
            form.addEventListener('submit', function(e) {
                const priceInput = form.querySelector('input[name="price"]');
                if (priceInput) {
                    let value = priceInput.value.replace(/\./g, '');
                    if (!value || isNaN(value) || parseInt(value) <= 0) {
                        e.preventDefault();
                        alert('Please enter a valid price (minimum 1)');
                        priceInput.focus();
                        return false;
                    }
                    priceInput.value = value;
                }
            });
        });
    });
</script>
@endpush