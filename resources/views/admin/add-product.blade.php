@extends('admin.layout.structure')

@section('title', 'Add Product - Aroma Essence')

@section('content')
    <div class="container-fluid py-4">
      <div class="d-flex align-items-center gap-2 mb-4">
        <a href="/admin/products" class="btn btn-light"><i class="fa-solid fa-arrow-left"></i></a>
        <h5 class="fw-bold font-headings mb-0">Create New Scent Formulation</h5>
      </div>

      <div class="row">
        <div class="col-lg-8 mx-auto">
          <div class="admin-card">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Product Details</h6>
            </div>
            <div class="admin-card-body">
              <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control rounded-0"
                      placeholder="e.g. Royal Oud Seduction" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small">Category *</label>
                    <select name="category_id" class="form-select rounded-0" required>
                      <option value="">Select Category</option>
                      @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small">Retail Price (₹) *</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price') }}" class="form-control rounded-0"
                      placeholder="100.00" required>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small">Sale Price (₹)</label>
                    <input type="number" step="0.01" name="discount_price" value="{{ old('discount_price') }}" class="form-control rounded-0"
                      placeholder="80.00">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small">Stock Volume *</label>
                    <input type="number" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" class="form-control rounded-0" placeholder="50" required>
                  </div>

                  <div class="col-12">
                    <label class="form-label small">Product Image</label>
                    <input type="file" name="image" class="form-control rounded-0">
                  </div>

                  <div class="col-12">
                    <label class="form-label small">Fragrance Description</label>
                    <textarea name="description" class="form-control rounded-0" rows="5"
                      placeholder="Narrate the scent experience...">{{ old('description') }}</textarea>
                  </div>

                  <div class="col-12 mt-4">
                    <button class="btn btn-premium w-100 py-3" type="submit">Publish Product</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection