@extends('website.layout.structure')

@section('title', 'About Our Boutique - Aroma Essence')

@section('content')
  <!-- Hero Story Banner -->
  <section class="py-5 bg-white">
    <div class="container py-4">
      <div class="row align-items-center g-5">
        <div class="col-lg-6" data-aos="fade-right">
          <span class="text-gold fw-bold text-uppercase tracking-wider d-block mb-1 small">Our Story</span>
          <h2 class="font-headings fw-bold mb-4">Aroma Essence Boutique</h2>
          <p class="text-muted small">Founded in 2020, Aroma Essence was built on a simple yet profound premise: fragrance is the ultimate form of self-expression. A signature scent has the ability to trigger powerful memories, convey confidence, and enchant those around you.</p>
          <p class="text-muted small">We travel across continents, from the sandalwood plantations of Mysore to the jasmine fields of Grasse, sourcing only the most exotic organic ingredients. Our master perfumers macerate and mature each batch to perfection, delivering luxury in every bottle.</p>
        </div>
        <div class="col-lg-6" data-aos="fade-left">
          <img src="https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=800&q=80" alt="Boutique Shop" class="img-fluid border shadow-sm">
        </div>
      </div>
    </div>
  </section>

  <!-- Core Pillars -->
  <section class="py-5 bg-light">
    <div class="container text-center">
      <h3 class="font-headings fw-bold mb-5">Our Luxury Pillars</h3>
      <div class="row g-4">
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
          <div class="p-4 bg-white border h-100 shadow-sm">
            <i class="fa-solid fa-gem text-gold fs-2 mb-3"></i>
            <h5 class="fw-bold font-headings mb-2">Exquisite Quality</h5>
            <p class="text-xs text-muted mb-0">We use only high-concentration oil compounds to ensure that our scents stay vibrant on your skin for hours.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
          <div class="p-4 bg-white border h-100 shadow-sm">
            <i class="fa-solid fa-leaf text-gold fs-2 mb-3"></i>
            <h5 class="fw-bold font-headings mb-2">Organic Sourcing</h5>
            <p class="text-xs text-muted mb-0">Our ingredients are ethically harvested from sustainable family-owned plantations around the globe.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
          <div class="p-4 bg-white border h-100 shadow-sm">
            <i class="fa-solid fa-award text-gold fs-2 mb-3"></i>
            <h5 class="fw-bold font-headings mb-2">Master Formulation</h5>
            <p class="text-xs text-muted mb-0">Each fragrance is mixed in small batches by master artisans before being packed in elegant crystal decanters.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
