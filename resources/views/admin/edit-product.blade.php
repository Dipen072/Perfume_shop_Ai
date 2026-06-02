@extends('admin.layout.structure')

@section('title', 'Edit Product - Aroma Essence')

@section('content')
    <div class="container-fluid py-4">
      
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

      <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('admin.products.index') }}" class="btn btn-light"><i class="fa-solid fa-arrow-left"></i></a>
        <h5 class="fw-bold font-headings mb-0">Modify Fragrance Details</h5>
      </div>

      <div class="row">
        <div class="col-lg-8 mx-auto">
          <div class="admin-card">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Product Details</h6>
            </div>
            <div class="admin-card-body">
              <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control rounded-0" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small">Category *</label>
                    <select name="category_id" class="form-select rounded-0" required>
                      <option value="">Select Category</option>
                      @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ (old('category_id', $product->category_id) == $category->id) ? 'selected' : '' }}>
                          {{ $category->name }}
                        </option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small">Price (₹) *</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="form-control rounded-0" required>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small">Sale Price (₹)</label>
                    <input type="number" step="0.01" name="discount_price" value="{{ old('discount_price', $product->discount_price) }}" class="form-control rounded-0">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small">Stock Volume *</label>
                    <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" class="form-control rounded-0" required>
                  </div>
                  
                  <div class="col-12">
                    <label class="form-label small">Product Image</label>
                    @if($product->image)
                      <div class="mb-2">
                        <img src="{{ asset('storage/'.$product->image) }}" style="height:80px; width:auto; border-radius:4px;">
                      </div>
                    @endif
                    <input type="file" name="image" class="form-control rounded-0">
                    <small class="text-muted">Leave blank to keep existing image</small>
                  </div>

                  <div class="col-12">
                    <label class="form-label small">Fragrance Description</label>
                    <textarea name="description" class="form-control rounded-0" rows="5">{{ old('description', $product->description) }}</textarea>
                  </div>
                  
                  <div class="col-12 mt-4">
                    <button class="btn btn-premium w-100 py-3" type="submit">Save Changes</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection
