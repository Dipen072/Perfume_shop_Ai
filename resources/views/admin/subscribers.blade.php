@extends('admin.layout.structure')

@section('title', 'Manage Subscribers - Aroma Essence')

@section('content')
    <div class="container-fluid py-4">
      <h5 class="fw-bold font-headings mb-4">Newsletter Subscribers</h5>

      <div class="admin-card">
        <div class="table-responsive">
          <table class="table table-align-middle">
            <thead>
              <tr>
                <th>Subscriber Email</th>
                <th>Status</th>
                <th>Joined Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="subscribers-table-body">
              <tr>
                <td><strong class="font-headings text-gold">clara@gmail.com</strong></td>
                <td><span class="badge bg-success text-xs">Active</span></td>
                <td><span class="text-xs text-muted">2026-05-18</span></td>
                <td><button class="btn btn-sm btn-outline-danger" onclick="showToast('Subscriber removed.', 'warning')"><i class="fa-solid fa-trash-can"></i></button></td>
              </tr>
              <tr>
                <td><strong class="font-headings text-gold">thomas.k@yahoo.com</strong></td>
                <td><span class="badge bg-success text-xs">Active</span></td>
                <td><span class="text-xs text-muted">2026-05-20</span></td>
                <td><button class="btn btn-sm btn-outline-danger" onclick="showToast('Subscriber removed.', 'warning')"><i class="fa-solid fa-trash-can"></i></button></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
@endsection
