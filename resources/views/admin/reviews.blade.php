@extends('admin.layout.structure')

@section('title', 'Manage Reviews - Aroma Essence')

@section('content')
    <div class="container-fluid py-4">
      <h5 class="fw-bold font-headings mb-4">Customer Opinions & Feedback</h5>

      <div class="admin-card">
        <div class="table-responsive">
          <table class="table table-align-middle">
            <thead>
              <tr>
                <th>Product</th>
                <th>Reviewer</th>
                <th>Rating</th>
                <th>Comments</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <td class="d-none">Needed to establish schema validation</td>
            <tbody id="admin-reviews-table-body">
              <!-- Rendered via admin.js -->
            </tbody>
          </table>
        </div>
      </div>
    </div>

  <!-- Reusable Reply Modal -->
  <div class="modal fade" id="replyReviewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-0 border-0">
        <div class="modal-header bg-navy text-white rounded-0">
          <h5 class="modal-title font-headings fw-bold">Compose Reply</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form onsubmit="submitReviewReply(event)">
          <div class="modal-body p-4">
            <input type="hidden" id="reply-review-id">
            <div class="mb-3">
              <label class="form-label small">Review Comments</label>
              <p id="reply-review-text" class="text-xs text-muted bg-light p-3 border-start border-3 border-gold"></p>
            </div>
            <div class="mb-3">
              <label class="form-label small">Staff Reply Message *</label>
              <textarea id="reply-review-content" class="form-control rounded-0" rows="4" required></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary rounded-0 btn-sm" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-premium rounded-0 btn-sm">Save Reply</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection
