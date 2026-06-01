@extends('website.layout.structure')

@section('title', 'Frequently Asked Questions - Aroma Essence')

@section('content')
  <!-- Page Banner -->
  <section class="py-4 bg-light border-bottom mb-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h3 class="font-headings fw-bold mb-0">Help & Support</h3>
          <span class="text-xs text-muted">Answers to frequently asked questions about shipping, returns, and formulations</span>
        </div>
        <div class="col-md-6 text-md-end mt-2 mt-md-0">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 justify-content-md-end">
              <li class="breadcrumb-item"><a href="index.html">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">FAQs</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ Accordion -->
  <section class="pb-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8" data-aos="fade-up">
          <div class="accordion" id="faqAccordion">
            <!-- FAQ 1 -->
            <div class="accordion-item rounded-0 border mb-3">
              <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button collapsed font-headings fw-bold text-dark rounded-0" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                  How long does Aroma Essence perfume last on skin?
                </button>
              </h2>
              <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-muted small">
                  Our formulations are primary Extrait de Parfum and Eau de Parfum concentrations, meaning they contain 15% to 30% essential perfume oils. On average, our scents linger for 6 to 12 hours depending on skin type and environmental temperature.
                </div>
              </div>
            </div>

            <!-- FAQ 2 -->
            <div class="accordion-item rounded-0 border mb-3">
              <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed font-headings fw-bold text-dark rounded-0" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                  What is your return policy?
                </button>
              </h2>
              <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-muted small">
                  We offer a 14-day hassle-free return policy. However, due to security and health regulations, the perfume box must be unopened and the original protective cellophane shrink-wrap must remain intact.
                </div>
              </div>
            </div>

            <!-- FAQ 3 -->
            <div class="accordion-item rounded-0 border mb-3">
              <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed font-headings fw-bold text-dark rounded-0" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                  Do you offer international shipping?
                </button>
              </h2>
              <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-muted small">
                  Yes, we ship to over 50 countries worldwide. International shipping rates are calculated at checkout. Please note that customs duties may apply depending on your nation's imports regulations.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
