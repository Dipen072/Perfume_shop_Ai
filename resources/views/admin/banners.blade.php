@extends('admin.layout.structure')

@section('title', 'Manage Banners - Aroma Essence')

@section('content')
    <div class="container-fluid py-4">
      <h5 class="fw-bold font-headings mb-4">Marketing Hero Banners</h5>
      
      <div class="row g-4">
        <!-- Banner 1 -->
        <div class="col-md-6">
          <div class="admin-card">
            <div class="position-relative" style="height:150px; overflow:hidden;">
              <img src="https://images.unsplash.com/photo-1547887537-6158d64c35b3?auto=format&fit=crop&w=600&q=80" alt="Banner 1" class="w-100 h-100" style="object-fit:cover;">
            </div>
            <div class="admin-card-body p-3">
              <h6 class="fw-bold font-headings mb-1">Slide 1: Oud Noir Royal</h6>
              <span class="text-xs text-muted d-block mb-3">Subtitle: Bespoke Fragrances</span>
              <button class="btn btn-sm btn-gold py-1 px-3" onclick="showToast('Banner saved!', 'success')">Save Config</button>
            </div>
          </div>
        </div>

        <!-- Banner 2 -->
        <div class="col-md-6">
          <div class="admin-card">
            <div class="position-relative" style="height:150px; overflow:hidden;">
              <img src="https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=600&q=80" alt="Banner 2" class="w-100 h-100" style="object-fit:cover;">
            </div>
            <div class="admin-card-body p-3">
              <h6 class="fw-bold font-headings mb-1">Slide 2: Bleu Intense</h6>
              <span class="text-xs text-muted d-block mb-3">Subtitle: The Fresh Collection</span>
              <button class="btn btn-sm btn-gold py-1 px-3" onclick="showToast('Banner saved!', 'success')">Save Config</button>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection
