<footer class="footer-presto mt-auto">
  <div class="container py-5">
    <!-- Section: Links -->
    <section>
      <div class="row text-center d-flex justify-content-center">
        <div class="col-6 col-md-2 mb-2">
          <h6 class="text-uppercase fw-bold mb-0">
            <a href="#!">{{ __('ui.footerAboutUs') }}</a>
          </h6>
        </div>

        <div class="col-6 col-md-2 mb-2">
          <h6 class="text-uppercase fw-bold mb-0">
            <a href="#!">{{ __('ui.footerProducts') }}</a>
          </h6>
        </div>

        <div class="col-6 col-md-2 mb-2">
          <h6 class="text-uppercase fw-bold mb-0">
            <a href="#!">{{ __('ui.footerAwards') }}</a>
          </h6>
        </div>

        <div class="col-6 col-md-2 mb-2">
          <h6 class="text-uppercase fw-bold mb-0">
            <a href="#!">{{ __('ui.footerHelp') }}</a>
          </h6>
        </div>

        <div class="col-6 col-md-2 mb-2">
          <h6 class="text-uppercase fw-bold mb-0">
            <a href="#!">{{ __('ui.footerContact') }}</a>
          </h6>
        </div>
      </div>
    </section>

    <hr class="footer-divider my-4" />

    <!-- Section: Text + Become Revisor -->
    <section class="mb-4">
      <div class="row align-items-center justify-content-between gy-4">
        <div class="col-12 col-lg-6 text-center text-lg-start">
          <p class="small mb-0 opacity-75">
            {{ __('ui.footerDescription') }}
          </p>
        </div>

        <div class="col-12 col-lg-5 offset-lg-1 mb-3 text-center">
          <h5>{{ __('ui.becomeRevisorTitle') }}</h5>
          <p class="small mb-3">{{ __('ui.becomeRevisorText') }}</p>
          <a href="{{ route('become.revisor') }}" class="btn btn-success">
            {{ __('ui.becomeRevisorBtn') }}
          </a>
        </div>
      </div>
    </section>

    <!-- Section: Social -->
    <section class="text-center pt-2">
      <a href="#!" class="me-4" aria-label="Facebook">
        <i class="bi bi-facebook fs-5"></i>
      </a>
      <a href="#!" class="me-4" aria-label="Twitter">
        <i class="bi bi-twitter-x fs-5"></i>
      </a>
      <a href="#!" class="me-4" aria-label="Google">
        <i class="bi bi-google fs-5"></i>
      </a>
      <a href="#!" class="me-4" aria-label="Instagram">
        <i class="bi bi-instagram fs-5"></i>
      </a>
      <a href="#!" class="me-4" aria-label="LinkedIn">
        <i class="bi bi-linkedin fs-5"></i>
      </a>
      <a href="#!" class="me-4" aria-label="GitHub">
        <i class="bi bi-github fs-5"></i>
      </a>
    </section>
  </div>

  <!-- Copyright -->
  <div class="text-center p-3 footer-bottom small">
    © {{ date('Y') }} Copyright:
    <a class="fw-semibold" href="{{ route('homepage') }}">Presto.it</a> — {{ __('ui.footerCopyright') }}
  </div>
</footer>