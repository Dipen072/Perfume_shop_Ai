@extends('admin.layout.structure')

@section('title', 'Manage Categories - Aroma Essence')

@section('content')
    <div class="container-fluid py-4">
      
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      @if($errors->any())
          <div class="alert alert-danger alert-dismissible fade show">
              <ul class="mb-0">
                  @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                  @endforeach
              </ul>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
      @endif

      <div class="row g-4">
        <!-- Add Category Form -->
        <div class="col-lg-4">
          <div class="admin-card">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Add Category</h6>
            </div>
            <div class="admin-card-body">
              <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                  <label class="form-label small">Category Name *</label>
                  <input type="text" name="name" class="form-control rounded-0" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                  <label class="form-label small">Image</label>
                  <input type="file" name="image" class="form-control rounded-0">
                </div>
                <div class="mb-3">
                  <label class="form-label small">Description</label>
                  <textarea name="description" class="form-control rounded-0" rows="3">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="btn btn-premium w-100 py-2">Create Category</button>
              </form>
            </div>
          </div>
        </div>

        <!-- Categories Table -->
        <div class="col-lg-8">
          <div class="admin-card">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Active Categories</h6>
            </div>
            <div class="table-responsive">
              <table class="table table-align-middle">
                <thead>
                  <tr>
                    <th>Image</th>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($categories as $category)
                  <tr>
                    <td>
                      @if($category->image)
                        <img src="{{ asset('storage/'.$category->image) }}" alt="{{ $category->name }}" class="rounded" style="width:50px; height:50px; object-fit:cover;">
                      @else
                        <span class="text-muted text-xs">No image</span>
                      @endif
                    </td>
                    <td class="fw-bold font-headings text-gold">{{ $category->name }}</td>
                    <td><span class="text-xs text-muted d-block" style="max-width:300px;">{{ $category->description }}</span></td>
                    <td>
                      <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash-can"></i></button>
                      </form>
                    </td>
                  </tr>
                  @empty
                  <tr>
                      <td colspan="4" class="text-center py-4 text-muted">No categories found.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection
