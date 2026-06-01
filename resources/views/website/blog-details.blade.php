@extends('website.layout.structure')

@section('title', 'Article Details - Aroma Essence')

@section('content')
  <!-- Blog Details Content -->
  <section class="py-5">
    <div class="container" id="blog-detail-container">
      <!-- Loaded dynamically via JS -->
    </div>
  </section>
@endsection

@section('extra_js')
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const params = new URLSearchParams(window.location.search);
      const blogId = parseInt(params.get("id")) || 1;
      
      loadBlogDetails(blogId);
    });

    function loadBlogDetails(id) {
      const blogs = JSON.parse(localStorage.getItem("aroma_blogs")) || [];
      const blog = blogs.find(b => b.id === id);

      if (!blog) {
        document.getElementById("blog-detail-container").innerHTML = `
          <div class="text-center py-5">
            <h3>Article Not Found</h3>
            <p class="text-muted">The requested blog post does not exist.</p>
            <a href="blog.html" class="btn btn-premium mt-3">Back to Blog</a>
          </div>
        `;
        return;
      }

      // Update Title
      document.title = `${blog.title} - Aroma Essence`;

      const detailContainer = document.getElementById("blog-detail-container");

      detailContainer.innerHTML = `
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <!-- Header -->
            <div class="text-center mb-4">
              <span class="bg-gold text-dark font-headings text-xs fw-bold px-3 py-1 text-uppercase d-inline-block mb-3">${blog.category}</span>
              <h1 class="font-headings fw-bold mb-3">${blog.title}</h1>
              <div class="text-xs text-muted"><i class="fa-regular fa-calendar-days me-1"></i> Published ${blog.date} &middot; By ${blog.author}</div>
            </div>

            <!-- Banner -->
            <div class="mb-5 border" style="height: 400px; overflow:hidden;">
              <img src="${blog.image}" alt="${blog.title}" class="w-100 h-100" style="object-fit: cover;">
            </div>

            <!-- Content -->
            <div class="blog-body text-muted mb-5">
              ${blog.content}
            </div>

            <hr class="my-5">

            <!-- Comments Section -->
            <div class="comments-section mb-5">
              <h4 class="font-headings fw-bold mb-4">Post Comments (2)</h4>
              
              <div class="comment-card border p-3 mb-3 bg-white">
                <div class="d-flex justify-content-between mb-2">
                  <strong class="small font-headings">Marcus Aurelius</strong>
                  <span class="text-xs text-muted">2 days ago</span>
                </div>
                <p class="mb-0 text-muted small">Loved the explanation of olfactory pyramids! Scent selection is indeed an art form.</p>
              </div>

              <div class="comment-card border p-3 mb-4 bg-white">
                <div class="d-flex justify-content-between mb-2">
                  <strong class="small font-headings">Clarissa V.</strong>
                  <span class="text-xs text-muted">1 week ago</span>
                </div>
                <p class="mb-0 text-muted small">The detail on oil concentrations helps. It explains why my parfum last much longer than colognes.</p>
              </div>

              <!-- Write comment -->
              <div class="card p-4 border bg-white rounded-0 shadow-sm mt-5">
                <h5 class="font-headings fw-bold mb-3 border-bottom pb-2">Leave a Comment</h5>
                <form onsubmit="handleCommentSubmit(event)">
                  <div class="row g-3">
                    <div class="col-sm-6">
                      <label class="form-label small">Your Name</label>
                      <input type="text" class="form-control rounded-0" required>
                    </div>
                    <div class="col-sm-6">
                      <label class="form-label small">Email Address</label>
                      <input type="email" class="form-control rounded-0" required>
                    </div>
                    <div class="col-12">
                      <label class="form-label small">Comment Message</label>
                      <textarea class="form-control rounded-0" rows="4" required></textarea>
                    </div>
                    <div class="col-12">
                      <button class="btn btn-premium py-2 px-4" type="submit">Post Comment</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      `;
    }

    function handleCommentSubmit(event) {
      event.preventDefault();
      showToast("Thank you! Your comment has been posted and will show after validation.", "success");
      event.target.reset();
    }
  </script>
@endsection
