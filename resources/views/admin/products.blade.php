@extends('admin.layout.structure')

@section('title', 'Manage Products - Aroma Essence')

@section('content')
    <div class="container-fluid py-4">

      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold font-headings mb-0">Products Catalog</h5>
        <div class="d-flex gap-2">
          <a href="{{ route('admin.products.create') }}" class="btn btn-premium btn-sm"><i class="fa-solid fa-plus me-1"></i> Add Product</a>
        </div>
      </div>

      <!-- Filters & Search -->
      <div class="admin-card mb-4">
        <div class="admin-card-body p-3">
          <div class="row g-2 align-items-center">
            <div class="col-md-4">
              <input type="text" id="prod-search" class="form-control form-control-sm" placeholder="Search product name..." onkeyup="filterAdminProducts()">
            </div>
          </div>
        </div>
      </div>

      <!-- Listing Card -->
      <div class="admin-card">
        <div class="table-responsive">
          <table class="table table-align-middle">
            <thead>
              <tr>
                <th style="width: 40px;"><input type="checkbox" class="custom-checkbox-table"></th>
                <th>Product Details</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="admin-products-table-body">
              @forelse($products as $product)
              <tr id="prod-row-{{ $product->id }}">
                <td><input type="checkbox" class="custom-checkbox-table"></td>
                <td>
                  <div class="d-flex align-items-center gap-3">
                    @if($product->image)
                      <img src="{{ asset('storage/'.$product->image) }}" class="rounded" style="width:48px;height:48px;object-fit:cover;">
                    @else
                      <div class="rounded bg-light border d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
                        <i class="fa-regular fa-image text-muted"></i>
                      </div>
                    @endif
                    <div>
                      <h6 class="mb-0 fw-bold font-headings text-gold">{{ $product->name }}</h6>
                      <small class="text-muted">Slug: {{ $product->slug }}</small>
                    </div>
                  </div>
                </td>
                <td>{{ $product->category->name ?? 'N/A' }}</td>
                <td>₹{{ number_format($product->price, 2) }}</td>
                <td>{{ $product->stock_quantity }}</td>
                <td>
                  <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen-to-square"></i></a>
                  <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash-can"></i></button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center py-4 text-muted">No products found.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

  <!-- Quick Add Product Modal -->
  <div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content rounded-0 border-0">
        <div class="modal-header bg-navy text-white rounded-0">
          <h5 class="modal-title font-headings fw-bold">Create New Fragrance Form</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form onsubmit="handleAddProduct(event)">
          <div class="modal-body p-4">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label small">Product Name *</label>
                <input type="text" id="add-prod-name" class="form-control rounded-0" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small">SKU Code *</label>
                <input type="text" id="add-prod-sku" class="form-control rounded-0" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small">Category</label>
                <select id="add-prod-category" class="form-select rounded-0">
                  <option value="Oud & Woody">Oud & Woody</option>
                  <option value="Floral & Sweet">Floral & Sweet</option>
                  <option value="Fresh & Citrus">Fresh & Citrus</option>
                  <option value="Oriental & Spicy">Oriental & Spicy</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label small">Brand</label>
                <select id="add-prod-brand" class="form-select rounded-0">
                  <option value="Aroma Essence">Aroma Essence</option>
                  <option value="Chanel">Chanel</option>
                  <option value="Dior">Dior</option>
                  <option value="Creed">Creed</option>
                  <option value="Tom Ford">Tom Ford</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label small">Standard Price (₹) *</label>
                <input type="number" step="0.01" id="add-prod-price" class="form-control rounded-0" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small">Sale Price (₹)</label>
                <input type="number" step="0.01" id="add-prod-sale-price" class="form-control rounded-0">
              </div>
              <div class="col-md-6">
                <label class="form-label small">Inventory Count *</label>
                <input type="number" id="add-prod-stock" class="form-control rounded-0" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small">Product Image Upload</label>
                <div class="image-upload-dropzone p-3 small"><i class="fa-regular fa-image me-2"></i>Drag images here</div>
              </div>
              <div class="col-12">
                <label class="form-label small">Fragrance Description</label>
                <textarea id="add-prod-desc" class="form-control rounded-0" rows="3"></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary rounded-0 btn-sm" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-premium rounded-0 btn-sm">Add Product</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Quick Edit Product Modal -->
  <div class="modal fade" id="editProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content rounded-0 border-0">
        <div class="modal-header bg-navy text-white rounded-0">
          <h5 class="modal-title font-headings fw-bold">Edit Product Parameters</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form onsubmit="handleEditProduct(event)">
          <div class="modal-body p-4">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label small">Product Name *</label>
                <input type="text" id="edit-prod-name" class="form-control rounded-0" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small">SKU Code *</label>
                <input type="text" id="edit-prod-sku" class="form-control rounded-0" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small">Category</label>
                <select id="edit-prod-category" class="form-select rounded-0">
                  <option value="Oud & Woody">Oud & Woody</option>
                  <option value="Floral & Sweet">Floral & Sweet</option>
                  <option value="Fresh & Citrus">Fresh & Citrus</option>
                  <option value="Oriental & Spicy">Oriental & Spicy</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label small">Brand</label>
                <select id="edit-prod-brand" class="form-select rounded-0">
                  <option value="Aroma Essence">Aroma Essence</option>
                  <option value="Chanel">Chanel</option>
                  <option value="Dior">Dior</option>
                  <option value="Creed">Creed</option>
                  <option value="Tom Ford">Tom Ford</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label small">Standard Price (₹) *</label>
                <input type="number" step="0.01" id="edit-prod-price" class="form-control rounded-0" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small">Sale Price (₹)</label>
                <input type="number" step="0.01" id="edit-prod-sale-price" class="form-control rounded-0">
              </div>
              <div class="col-md-6">
                <label class="form-label small">Inventory Count *</label>
                <input type="number" id="edit-prod-stock" class="form-control rounded-0" required>
              </div>
              <div class="col-12">
                <label class="form-label small">Fragrance Description</label>
                <textarea id="edit-prod-desc" class="form-control rounded-0" rows="3"></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary rounded-0 btn-sm" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-premium rounded-0 btn-sm">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div class="modal fade" id="deleteConfirmModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-0 border-0">
        <div class="modal-header bg-danger text-white rounded-0">
          <h5 class="modal-title font-headings fw-bold">Confirm Deletion</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4 text-center">
          <i class="fa-solid fa-circle-exclamation text-danger fs-1 mb-3"></i>
          <h6>Are you absolutely sure you want to delete this product?</h6>
          <p class="text-xs text-muted mb-0">This action cannot be undone and will immediately withdraw the product from the storefront catalog.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary rounded-0 btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger rounded-0 btn-sm text-white" onclick="executeDeleteProduct()">Yes, Delete</button>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('extra_js')
  <!-- Search/Filter helper -->
  <script>
    function filterAdminProducts() {
      const search = document.getElementById("prod-search").value.trim().toLowerCase();
      const cat = document.getElementById("prod-cat-filter").value;
      const brand = document.getElementById("prod-brand-filter").value;

      const rows = document.querySelectorAll("#admin-products-table-body tr");
      rows.forEach(row => {
        if (row.id.startsWith("prod-row-")) {
          const cells = row.getElementsByTagName("td");
          const name = cells[1].innerText.toLowerCase();
          const pCat = cells[2].innerText;
          const pBrand = cells[3].innerText;

          const matchesSearch = name.includes(search);
          const matchesCat = cat === "" || pCat === cat;
          const matchesBrand = brand === "" || pBrand === brand;

          if (matchesSearch && matchesCat && matchesBrand) {
            row.classList.remove("d-none");
          } else {
            row.classList.add("d-none");
          }
        }
      });
    }
  </script>
@endsection
