@extends('website.layout.structure')

@section('title', 'Contact Us - Aroma Essence')

@section('content')
  <!-- Page Banner -->
  <section class="py-4 bg-light border-bottom mb-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h3 class="font-headings fw-bold mb-0">Get In Touch</h3>
          <span class="text-xs text-muted">We'd love to hear from you or help you select your scent</span>
        </div>
        <div class="col-md-6 text-md-end mt-2 mt-md-0">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 justify-content-md-end">
              <li class="breadcrumb-item"><a href="index.html">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Contact</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Forms & Details Grid -->
  <section class="pb-5">
    <div class="container">
      <div class="row g-5">
        <!-- Details Column -->
        <div class="col-lg-5" data-aos="fade-right">
          <h4 class="font-headings fw-bold mb-4">Store Location</h4>
          <p class="text-muted small">Drop by our luxury flagship store in New York, or contact us online via email or phone for olfactory consultations.</p>
          
          <div class="d-flex align-items-start gap-3 mb-4">
            <i class="fa-solid fa-location-dot text-gold fs-4 mt-1"></i>
            <div>
              <h6 class="mb-1 fw-bold font-headings">Flagship Store</h6>
              <span class="text-xs text-muted d-block">123 Luxury Ave, Suite 10, New York, NY 10001</span>
            </div>
          </div>

          <div class="d-flex align-items-start gap-3 mb-4">
            <i class="fa-solid fa-phone text-gold fs-4 mt-1"></i>
            <div>
              <h6 class="mb-1 fw-bold font-headings">Customer Hotline</h6>
              <span class="text-xs text-muted d-block">+1 234 567 890</span>
            </div>
          </div>

          <div class="d-flex align-items-start gap-3 mb-4">
            <i class="fa-solid fa-envelope text-gold fs-4 mt-1"></i>
            <div>
              <h6 class="mb-1 fw-bold font-headings">Electronic Mail</h6>
              <span class="text-xs text-muted d-block">boutique@aromaessence.com</span>
            </div>
          </div>

          <!-- Dummy Map Placeholder -->
          <div class="border" style="height: 200px; background-color:#E2E8F0; display:flex; align-items:center; justify-content:center;">
            <span class="small text-muted"><i class="fa-regular fa-map me-2"></i>Interactive Map Loading...</span>
          </div>
        </div>
        
        <!-- Forms Column -->
        <div class="col-lg-7" data-aos="fade-left">
          <div class="card border rounded-0 bg-white p-4 p-md-5 shadow-sm">
            <h4 class="font-headings fw-bold mb-4 border-bottom pb-2">Send Message</h4>
            <form onsubmit="handleContactSubmit(event)">
              <div class="row g-3">
                <div class="col-sm-6">
                  <label class="form-label small">Your Name *</label>
                  <input type="text" class="form-control rounded-0" required>
                </div>
                <div class="col-sm-6">
                  <label class="form-label small">Email Address *</label>
                  <input type="email" class="form-control rounded-0" required>
                </div>
                <div class="col-12">
                  <label class="form-label small">Subject *</label>
                  <input type="text" class="form-control rounded-0" required>
                </div>
                <div class="col-12">
                  <label class="form-label small">Your Message *</label>
                  <textarea class="form-control rounded-0" rows="5" required></textarea>
                </div>
                <div class="col-12 mt-4">
                  <button class="btn btn-premium w-100 py-3" type="submit">Send Message</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('extra_js')
  <script>
    function handleContactSubmit(event) {
      event.preventDefault();
      showToast("Thank you! Your message has been sent successfully. We will respond within 24 hours.", "success");
      event.target.reset();
    }
  </script>
@endsection
