</main>

<?php
$footer_app_settings = app()->app ?? null;
if (is_array($footer_app_settings)) {
    $footer_app_settings = (object) $footer_app_settings;
}
$footer_show_apps = is_object($footer_app_settings) ? ($footer_app_settings->show_apps ?? 0) : 0;
?>

<?php if ((int) $footer_show_apps === 1) { ?>
<div class="pt-3 mobile_apps text-white" style="background: var(--theme-bg)">
  <div class="container mt-3">
    <div class="row">
      <div class="col-md-4 order-1">
        <img src="<?=root?>assets/img/apps.png" alt="apps" class="w-100">
      </div>
      <div class="col-md-2 d-flex align-items-center p-3 order-0">
        <div class="w-100">
          <a href="<?=htmlspecialchars((string) ($footer_app_settings->android_store ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')?>" target="_blank" class="btn btn-primary w-100 btn-lg text-uppercase py-3 d-flex justify-content-center align-items-center gap-1 text-white mb-2 border-white">
            <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
              <path fill-rule="evenodd" d="M8.6 5.2A1 1 0 0 0 7 6v12a1 1 0 0 0 1.6.8l8-6a1 1 0 0 0 0-1.6l-8-6Z" clip-rule="evenodd"/>
            </svg>
            Playstore
          </a>
          <a href="<?=htmlspecialchars((string) ($footer_app_settings->ios_store ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')?>" target="_blank" class="border-white btn btn-primary w-100 btn-lg text-uppercase py-3 d-flex justify-content-center align-items-center gap-1 text-white">
            <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
              <path d="M17.537 12.625a4.421 4.421 0 0 0 2.684 4.047 10.96 10.96 0 0 1-1.384 2.845c-.834 1.218-1.7 2.432-3.062 2.457-1.34.025-1.77-.794-3.3-.794-1.531 0-2.01.769-3.275.82-1.316.049-2.317-1.318-3.158-2.532-1.72-2.484-3.032-7.017-1.27-10.077A4.9 4.9 0 0 1 8.91 6.884c1.292-.025 2.51.869 3.3.869.789 0 2.27-1.075 3.828-.917a4.67 4.67 0 0 1 3.66 1.984 4.524 4.524 0 0 0-2.16 3.805m-2.52-7.432A4.4 4.4 0 0 0 16.06 2a4.482 4.482 0 0 0-2.945 1.516 4.185 4.185 0 0 0-1.061 3.093 3.708 3.708 0 0 0 2.967-1.416Z"/>
            </svg>
            App Store
          </a>
        </div>
      </div>
      <div class="col-md-6 d-flex align-items-center p-3">
        <div>
          <h4 class="mb-3 mt-3"><strong>Get The App!</strong></h4>
          <p>Our app has all your travel needs covered: Secure payment channels, easy 4-step booking process. What more could you ask for?</p>
        </div>
      </div>
    </div>
  </div>
</div>
<?php } ?>

<section data-aos="fade-up" class="bg-light footer-area">
  <div class="container">
    <hr class="pt-5 m-0">

    <div class="row g-4 mb-5">
      <div class="col-lg-3 col-md-6">
        <a href="<?=root?>" class="foot__logo d-block mb-3">
          <img class="w-100" src="<?=root?>assets/img/umepata-logo.png?v=3" alt="Umepata">
        </a>
        <div class="pt-footer-tagline text-muted small">Find it &middot; Book it &middot; Experience it</div>
      </div>

      <div class="col-lg-3 col-md-6">
        <h6 class="fw-semibold mb-3">Legal</h6>
        <ul class="list-unstyled footer-links">
          <li class="mb-2"><a href="<?=root?>cookies-policy" class="text-muted text-decoration-none">Cookies Policy</a></li>
          <li class="mb-2"><a href="<?=root?>privacy-policy" class="text-muted text-decoration-none">Privacy Policy</a></li>
          <li class="mb-2"><a href="<?=root?>become-supplier" class="text-muted text-decoration-none">Become a Supplier</a></li>
          <li><a href="<?=root?>terms-of-use" class="text-muted text-decoration-none">Terms of Use</a></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6">
        <h6 class="fw-semibold mb-3">Services</h6>
        <ul class="list-unstyled footer-links">
          <li class="mb-2"><a href="<?=root?>flights" class="text-muted text-decoration-none">Flights</a></li>
          <li class="mb-2"><a href="<?=root?>hotels" class="text-muted text-decoration-none">Hotels</a></li>
          <li><a href="<?=root?>vacation_rentals" class="text-muted text-decoration-none">Vacation Rentals</a></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6">
        <h6 class="fw-semibold mb-3">Contact Us</h6>
        <ul class="list-unstyled footer-links">
          <li class="mb-2 d-flex align-items-start">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2 flex-shrink-0 text-muted"><path d="M21 10c0 7-3 11-3 11s-6 0-6-6l-3 3c-1 1-2 1-3 0-1-1-1-2 0-3l3-3c0-6 3-9 3-9s5 1 5 4z"></path><circle cx="12" cy="10" r="3"></circle></svg>
            <span class="text-muted small">Njiro Road, Ghorofa Mbili, House No.7</span>
          </li>
          <li class="mb-2 d-flex align-items-start">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2 flex-shrink-0 text-muted"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.63A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72V12c0 4 1 5.54 2 7.72z"></path><line x1="22" x2="22" y1="2" y2="22"></line><polyline points="22 2 11 13 2 22"></polyline></svg>
            <span class="text-muted small">0695350970</span>
          </li>
          <li class="d-flex align-items-start">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2 flex-shrink-0 text-muted"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
            <a href="mailto:info@umepata.com" class="text-muted text-decoration-none small">info@umepata.com</a>
          </li>
        </ul>
      </div>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="bg-white rounded-4 p-4 p-lg-5 border">
          <div class="row g-3 align-items-center">
            <div class="col-12 col-md-5">
              <h5 class="mb-1">Subscribe to Newsletter</h5>
              <p class="text-muted small mb-0">Get travel deals and tips delivered to your inbox</p>
            </div>
            <div class="col-12 col-md-7">
              <form class="row g-2" id="newsletter-form">
                <div class="col-12 col-md-5">
                  <input type="text" name="name" class="form-control form-control-lg" placeholder="Your name" required>
                </div>
                <div class="col-12 col-md-5">
                  <input type="email" name="email" class="form-control form-control-lg" placeholder="Email address" required>
                </div>
                <div class="col-12 col-md-2">
                  <button type="submit" class="btn btn-primary w-100 py-3">Subscribe</button>
                </div>
              </form>
              <div id="newsletter-message" class="mt-2"></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <hr class="my-4">

    <div class="row g-5">
      <div class="col-lg-2 col-md-4 col-6">
        <h6 class="fw-semibold mb-3">Explore Umepata</h6>
        <ul class="list-unstyled footer-links">
          <li class="mb-2"><a href="<?=root?>about-us/why-travel-with-us" class="text-muted text-decoration-none">Why Book With Umepata</a></li>
          <li class="mb-2"><a href="<?=root?>about-us" class="text-muted text-decoration-none">About Us</a></li>
          <li class="mb-2"><a href="<?=root?>awards-recognition" class="text-muted text-decoration-none">Awards &amp; Recognition</a></li>
          <li class="mb-2"><a href="<?=root?>about-us/meet-the-team" class="text-muted text-decoration-none">Our Travel Experts</a></li>
          <li class="mb-2"><a href="<?=root?>positive-impact" class="text-muted text-decoration-none">Umepata Gives Back</a></li>
          <li class="mb-2"><a href="<?=root?>careers" class="text-muted text-decoration-none">Careers</a></li>
          <li class="mb-2"><a href="<?=root?>about-us/traveller-reviews" class="text-muted text-decoration-none">Traveller Reviews</a></li>
          <li class="mb-2"><a href="<?=root?>safari-affiliate-program" class="text-muted text-decoration-none">Join Our Affiliate Program</a></li>
          <li class="mb-2"><a href="https://redpointtravelprotection.com/partner/umepata" class="text-muted text-decoration-none" target="_blank">Our Insurance Partner</a></li>
          <li><a href="<?=root?>contact-us" class="text-muted text-decoration-none">Contact Us</a></li>
        </ul>
      </div>

      <div class="col-lg-2 col-md-4 col-6">
        <h6 class="fw-semibold mb-3">Find Your Dream Holiday</h6>
        <ul class="list-unstyled footer-links">
          <li class="mb-2"><a href="<?=root?>tours-safaris" class="text-muted text-decoration-none">African Safaris</a></li>
          <li class="mb-2"><a href="<?=root?>africa-safari-guide" class="text-muted text-decoration-none">Why Visit Africa</a></li>
          <li class="mb-2"><a href="<?=root?>african-travel-blog/best-places-to-go-on-safari" class="text-muted text-decoration-none">Where To Safari</a></li>
          <li class="mb-2"><a href="<?=root?>africa-safari-guide/when-to-go" class="text-muted text-decoration-none">Best Time to Visit Africa</a></li>
          <li class="mb-2"><a href="<?=root?>accommodation" class="text-muted text-decoration-none">Safari Accommodation</a></li>
          <li class="mb-2"><a href="<?=root?>travel-deals" class="text-muted text-decoration-none">Africa Travel Deals</a></li>
          <li class="mb-2"><a href="<?=root?>top-safari-brands" class="text-muted text-decoration-none">Top Safari Brands</a></li>
          <li class="mb-2"><a href="<?=root?>flights" class="text-muted text-decoration-none">Flights to Africa</a></li>
          <li><a href="<?=root?>videos" class="text-muted text-decoration-none">Our Videos</a></li>
        </ul>
      </div>

      <div class="col-lg-2 col-md-4 col-6">
        <h6 class="fw-semibold mb-3">Locations In Africa</h6>
        <ul class="list-unstyled footer-links">
          <li class="mb-2"><a href="<?=root?>destinations/masai-mara/why-go" class="text-muted text-decoration-none">Masai Mara Safari</a></li>
          <li class="mb-2"><a href="<?=root?>destinations/mauritius/where-to-go" class="text-muted text-decoration-none">Visit Mauritius</a></li>
          <li class="mb-2"><a href="<?=root?>destinations/zanzibar/when-to-go" class="text-muted text-decoration-none">Visit Zanzibar</a></li>
          <li class="mb-2"><a href="<?=root?>destinations/victoria-falls/why-go" class="text-muted text-decoration-none">Victoria Falls Tours</a></li>
          <li class="mb-2"><a href="<?=root?>destinations/okavango-delta/why-go" class="text-muted text-decoration-none">Okavango Delta Safari</a></li>
          <li class="mb-2"><a href="<?=root?>destinations/south-africa/why-go" class="text-muted text-decoration-none">South Africa Safaris</a></li>
          <li class="mb-2"><a href="<?=root?>destinations/tanzania/why-go" class="text-muted text-decoration-none">Tanzania Safari</a></li>
          <li><a href="<?=root?>destinations/rwanda/why-go" class="text-muted text-decoration-none">Rwanda Gorilla Trekking</a></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6 col-12">
        <h6 class="fw-semibold mb-3">African Travel Blog</h6>
        <ul class="list-unstyled footer-links">
          <li class="mb-2"><a href="<?=root?>african-travel-blog/best-african-safari-tours-top-10-picks" class="text-muted text-decoration-none">Best Safaris In Africa</a></li>
          <li class="mb-2"><a href="<?=root?>african-travel-blog/10-best-kenya-safari-tours-our-top-picks" class="text-muted text-decoration-none">Kenya Safaris</a></li>
          <li class="mb-2"><a href="<?=root?>african-travel-blog/how-the-wildebeest-migration-works" class="text-muted text-decoration-none">Wildebeest Migration</a></li>
          <li class="mb-2"><a href="<?=root?>african-travel-blog/best-serengeti-safaris-tours" class="text-muted text-decoration-none">Serengeti Safaris</a></li>
          <li class="mb-2"><a href="<?=root?>african-travel-blog/best-masai-mara-safari-lodges-camps-our-top-picks" class="text-muted text-decoration-none">Masai Mara Lodges</a></li>
          <li class="mb-2"><a href="<?=root?>african-travel-blog/best-luxury-lodges-in-kruger-our-top-10-picks" class="text-muted text-decoration-none">Kruger National Park Lodges</a></li>
          <li class="mb-2"><a href="<?=root?>african-travel-blog/what-does-a-safari-cost" class="text-muted text-decoration-none">African Safari Cost</a></li>
          <li class="mb-2"><a href="<?=root?>african-travel-blog/africas-top-15-luxury-safari-lodges" class="text-muted text-decoration-none">Luxury African Safaris</a></li>
          <li class="mb-2"><a href="<?=root?>african-travel-blog/10-best-botswana-safari-tours-our-top-picks" class="text-muted text-decoration-none">Botswana Safaris</a></li>
          <li><a href="<?=root?>destinations/namibia/why-go" class="text-muted text-decoration-none">Namibia Safari</a></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6 col-12">
        <h6 class="fw-semibold mb-3">Safari Experiences</h6>
        <ul class="list-unstyled footer-links">
          <li class="mb-2"><a href="<?=root?>holiday-types/all-inclusive-african-safaris/why-go" class="text-muted text-decoration-none">All Inclusive Safaris</a></li>
          <li class="mb-2"><a href="<?=root?>holiday-types/affordable-safari-packages/why-go" class="text-muted text-decoration-none">Affordable African Safaris</a></li>
          <li class="mb-2"><a href="<?=root?>holiday-types/kenya-tanzania-safaris/why-go" class="text-muted text-decoration-none">Kenya &amp; Tanzania Safaris</a></li>
          <li class="mb-2"><a href="<?=root?>holiday-types/africa-honeymoon/why-go" class="text-muted text-decoration-none">African Safari Honeymoon</a></li>
          <li class="mb-2"><a href="<?=root?>holiday-types/tanzania-luxury-safari/why-go" class="text-muted text-decoration-none">Tanzania Luxury Safaris</a></li>
          <li class="mb-2"><a href="<?=root?>holiday-types/kenya-family-holiday/why-go" class="text-muted text-decoration-none">Kenya Family Safaris</a></li>
          <li><a href="<?=root?>holiday-types/africa-self-drive-holiday/why-go" class="text-muted text-decoration-none">Self Drive Holidays</a></li>
        </ul>
      </div>
    </div>

    <hr class="my-4">

    <div class="row align-items-center">
      <div class="col-lg-6 text-center text-lg-start mb-3 mb-lg-0">
        <small class="text-muted">
          <img style="max-width:20px;vertical-align:middle" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAqAAAAKbCAYAAAAqgTirAAAACXBIWXMAABcSAAAXEgFnn9JSAAAL/WlUWHRYTUw6Y29tLmFkb2JlLnhtbAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4gPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iQWRvYmUgWE1QIENvcmUgNi4wLWMwMDIgNzkuMTY0MzYwLCAyMDIwLzAyLzEzLTAxOjA3OjIyICAgICAgICAiPiA8cmRmOlJERiB4bWxuczpyZGY9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkvMDIvMjItcmRmLXN5bnRheC1ucyMiPiA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIiB4bWxuczp4bXA9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC8iIHhtbG5zOmRjPSJodHRwOi8vcHVybC5vcmcvZGMvZWxlbWVudHMvMS4xLyIgeG1sbnM6cGhvdG9zaG9wPSJodHRwOi8vbnMuYWRvYmUuY29tL3Bob3Rvc2hvcC8xLjAvIiB4bWxuczp4bXBNTT0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wL21tLyIgeG1sbnM6c3RFdnQ9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZUV2ZW50IyIgeG1sbnM6c3RSZWY9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZVJlZiMiIHhtbG5zOnRpZmY9Imh0dHA6Ly9ucy5hZG9iZS5jb20vdGlmZi8xLjAvIiB4bWxuczpleGlmPSJodHRwOi8vbnMuYWRvYmUuY29tL2V4aWYvMS4wLyIgeG1wOkNyZWF0b3JUb29sPSJBZG9iZSBQaG90b3Nob3AgMjEuMSAoV2luZG93cykiIHhtcDpDcmVhdGVEYXRlPSIyMDE3LTA4LTA4VDA4OjEzOjI4KzA1OjAwIiB4bXA6TW9kaWZ5RGF0ZT0iMjAyMC0wOS0wMVQwNDoxNzoyNiswNTowMCIgeG1wOk1ldGFkYXRhRGF0ZT0iMjAyMC0wOS0wMVQwNDoxNzoyNiswNTowMCIgZGM6Zm9ybWF0PSJpbWFnZS9wbmciIHBob3Rvc2hvcDpDb2xvck1vZGU9IjMiIHBob3Rvc2hvcDpJQ0NQcm9maWxlPSJzUkdCIElFQzYxOTY2LTIuMSIgeG1wTU06SW5zdGFuY2VJRD0ieG1wLmlpZDphNjNkMWQzYy0yM2U3LTJjNDAtOGUwYi1lZWNjYTA3YjlkZTQiIHhtcE1NOkRvY3VtZW50SUQ9ImFkb2JlOmRvY2lkOnBob3Rvc2hvcDo1M2RjZDliOC1lNWFmLTcxNDgtYWY2ZC01NzBjMDY4MjA1OTIiIHhtcE1NOk9yaWdpbmFsRG9jdW1lbnRJRD0ieG1wLmRpZDozNGZjYzg0Yi1jMzc5LTI0NGItYjU3NC1jYmIyYmI0OTdkN2IiIHRpZmY6T3JpZW50YXRpb249IjEiIHRpZmY6WFJlc29sdXRpb249IjE1MDAwMDAvMTAwMDAiIHRpZmY6WVJlc29sdXRpb249IjE1MDAwMDAvMTAwMDAiIHRpZmY6UmVzb2x1dGlvblVuaXQ9IjIiIGV4aWY6Q29sb3JTcGFjZT0iMSIgZXhpZjpQaXhlbFhEaW1lbnNpb249IjM2ODMiIGV4aWY6UGl4ZWxZRGltZW5zaW9uPSI5MDkiPiA8cGhvdG9zaG9wOlRleHRMYXllcnM+IDxyZ... (truncated) /> <strong>&nbsp;PHPTRAVELS</strong> <?=app()->app->version?>
        </small>
      </div>
      <div class="col-lg-6 text-center text-lg-end">
        <ul class="social-profile list-unstyled d-inline-flex gap-3 mb-0">
          <?php if (!empty(app()->app->social_facebook)) { ?>
          <li>
            <a href="<?=app()->app->social_facebook?>" target="_blank" class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#f0f0f0">
              <img src="data:image/svg+xml;utf8;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIGVuYWJsZS1iYWNrZ3JvdW5kPSJuZXcgMCAwIDI0IDI0IiB2aWV3Qm94PSIwIDAgMjQgMjQiPjxwYXRoIGQ9Ik0xNy45OTAyMzQ0LDEuNTk1NzAzMWMtMS4wMDg3ODkxLTAuMTA2NzUwNS0yLjAyMjcwNTEtMC4xNTg2MzA0LTMuMDM3MTA5NC0wLjE1NTI3MzRDMTEuNTg5ODQzOCwxLjQ0MDQyOTcsOS41LDMuNTgxOTcwMiw5LjUsNy4wMzAyNzM0djIuMzQwODIwM0g2LjY3NDgwNDdjLTAuMjc2MDAxLTAuMDAwMTgzMS0wLjQ5OTg3NzksMC4yMjM0NDk3LTAuNSwwLjQ5OTQ1MDd2My44NTExMzUzYy0wLjAwMDE4MzEsMC4yNzYwMDEsMC4yMjM0NDk3LDAuNDk5ODE2OSwwLjQ5OTQ1MDcsMC41SDkuNXY3LjcxODc1Yy0wLjAwMDE4MzEsMC4yNzYwMDEsMC4yMjM0NDk3LDAuNDk5ODE2OSwwLjQ5OTQ1MDcsMC41aDMuOTc4MDg4NGMwLjI3NjAwMSwwLjAwMDE4MzEsMC40OTk4MTY5LTAuMjIzNDQ5NywwLjUtMC40OTk0NTA3di03LjcxOTI5OTNoMi44MTY0NjczYzAuMjUxMjIwNy0wLjAwMDA2MSwwLjQ2MzUwMS0wLjE4NjQwMTQsMC40OTYwOTM4LTAuNDM1NTQ2OWwwLjQ5NzA3MDMtMy44NTA1ODU5YzAuMDM1NzA1Ni0wLjI3MzY4MTYtMC4xNTcyMjY2LTAuNTI0NTM2MS0wLjQzMDk2OTItMC41NjAyNDE3Yy0wLjAyMTYwNjQtMC4wMDI4MDc2LTAuMDQzMzM1LTAuMDA0MjExNC0wLjA2NTEyNDUtMC4wMDQyMTE0aC0zLjMxMzUzNzZWNy40MTIxMDk0YzAtMC45Njk3MjY2LDAuMTk1MzEyNS0xLjM3NSwxLjQwODIwMzEtMS4zNzVsMi4wMzkwNjI1LTAuMDAwOTc2NmMwLjI3NjAwMSwwLjAwMDEyMjEsMC40OTk4MTY5LTAuMjIzNDQ5NywwLjUtMC40OTk0NTA3VjIuMDkxNzk2OUMxOC40MjQ4NjU3LDEuODQwODIwMywxOC4yMzkwMTM3LDEuNjI4NjYyMSwxNy45OTAyMzQ0LDEuNTk1NzAzMXogTTE3LjQyNDgwNDcsNS4wMzYxMzI4bC0xLjUzOTA2MjUsMC4wMDA5NzY2Yy0yLjE1ODIwMzEsMC0yLjQwODIwMzEsMS4zNTU0Njg4LTIuNDA4MjAzMSwyLjM3NXYyLjQ1OTA0NTRjLTAuMDAwMTIyMSwwLjI3NTkzOTksMC4yMjM0NDk3LDAuNDk5ODE2OSwwLjQ5OTQ1MDcsMC40OTk5MzloMy4yNDU2NjY1bC0wLjM2ODE2NDEsMi44NTA1ODU5aC0yLjg3Njk1MzFjLTAuMjc2MDAxLTAuMDAwMTIyMS0wLjQ5OTgxNjksMC4yMjM0NDk3LTAuNSwwLjQ5OTQ1MDd2Ny43MTkyOTkzSDEwLjV2LTcuNzE4NzVjMC4wMDAxODMxLTAuMjc2MDAxLTAuMjIzNDQ5Ny0wLjQ5OTgxNjktMC40OTkzODk2LTAuNUg3LjE3NDgwNDd2LTIuODUwNTg1OUgxMGMwLjI3NjAwMSwwLjAwMDE4MzEsMC40OTk4MTY5LTAuMjIzNDQ5NywwLjUtMC40OTk0NTA3VjcuMDMwMjczNGMwLTIuODc0MDIzNCwxLjY2NDk3OC00LjU4OTg0MzgsNC40NTMxMjUtNC41ODk4NDM4YzEuMDA4Nzg5MSwwLDEuOTE5OTIxOSwwLjA1NDY4NzUsMi40NzE2Nzk3LDAuMTA2MzI4MWMwLjcwNzg1NzQsMC4wNzQ3MDcxLDIuMDM4MDU1NC0wLjEzMzU5MzgsMi40NDUyNTE2LDAuNDM1MTgwOWMuNDMxMTA2MiwwLjU3ODc2OTEsMC42NzI5NzM0LDEuNTk1NzAzMSwwLjY3MzE5NzUsMi41NzE4OTk0bDAuMDAwMjQ0MSwxLjc1NTg1OTNjMC4wMDAyNDQxLDAuMjc2MDAxLTAuMjIzNDQ5NywwLjQ5OTgxNjktMC40OTk0NTA3LDAuNXYzLjgzOTg0MzhsMi4wMzkwNjI1LDAuMDAwOTc2NmMwLjI3NjAwMSwwLjAwMDEyMjEsMC40OTk4MTY5LTAuMjIzNDQ5NywwLjUtMC40OTk0NTA3eiIgZmlsbD0iI2ZmZiIvPjwvc3ZnPg==" style="width:20px;height:20px">
            </a>
          </li>
          <?php } ?>
          <?php if (!empty(app()->app->social_twitter)) { ?>
          <li>
            <a href="<?=app()->app->social_twitter?>" target="_blank" class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#f0f0f0">
              <img src="data:image/svg+xml;utf8;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIGVuYWJsZS1iYWNrZ3JvdW5kPSJuZXcgMCAwIDI0IDI0IiB2aWV3Qm94PSIwIDAgMjQgMjQiPjxwYXRoIGQ9Ik0yMi41LDMuNTg4ODY3MmMwLjAwMDI0NDEtMC4yNzYxODQxLTAuMjIzNDQ5Ny0wLjUwMDI0NDEtMC40OTk2MzM4LTAuNTAwNDg4M2MtMC4wODk4NDM4LTAuMDAwMDYxLTAuMTc3OTc4NSwwLjAyNDA0NzktMC4yNTUyNDksMC4wNjk4MjQyYy0wLjcwMzg1NzQsMC40MTk0OTQ2LTEuNDY4NDQ0OCwwLjcyNzUzOTEtMi4yNjY2MDE2LDAuOTEzMDg1OWMtMC44NzE2NDMxLTAuODMyNjQxNi0yLjAzMTg2MDQtMS4yOTUzNDkxLTMuMjM3MzA0Ny0xLjI5MTAxNTZjLTIuNjA4OTQ3OCwwLjAwMDMzNDktNC43MjI5MDA0LDIuMTE3Njc1OC00LjcyNTU4NTksNC43MjY1NjI1YzAsMC4xMzQ3NjU2LDAuMDA1ODU5NCwwLjI3MTQ4NDQsMC4wMTg1NTQ3LDAuNDA5MTc5N0M4LjUxMTI5MTUsNy41OTQ1NDM1LDUuNzM3NzMxOSw2LjA5MTk4LDMuODE3MzgyOCwzLjczNTM1MTZjLTAuMTc1MzU0LTAuMjEzOTI4Mi0wLjQ5MDk2NjgtMC4yNDUxNzgyLTAuNzA0ODk1LTAuMDY5ODI0MmMtMC4wNDY3NTI5LDAuMDM4MzMwMS0wLjA4NjE4MTYsMC4wODQ4Mzg5LTAuMTE2Mzk0LDAuMTM3MjA3QzIuNTgxNjA0LDQuNTI2MzY3MiwyLjM2Mzc2OTUsNS4zNDU4MjUyLDIuMzY0MjU3OCw2LjE3OTc0ODVDMi4zNjI5MTUsNy4wOTUwOTI4LDIuNjI3NTYzNSw3Ljk5MTA4ODksMy4xMjU5NzY2LDguNzU4Nzg5MWMtMC4wMTk1MzEyLTAuMDEwNzQyMi0wLjAzOTk3OC0wLjAyMTQ4NDQtMC4wNTk1NzAzLTAuMDMzMjAzMWMtMC4xNTk2MDY5LTAuMDc3ODgwOS0wLjM0ODQ0OTctMC4wNjU5NzktMC40OTcwNzAzLDAuMDMxMjVjLTAuMTU0NjYzMSwwLjEwMDQwMjgtMC4yNDc3NDE3LDAuMjcyNTgzLTAuMjQ3MDcwMywwLjQ1NzAzMTJDMi4zMTgxMTUyLDkuMzMyMDkyMywyLjMyNTMxNzQsOS40NTA1MDA1LDIuMzQzNzUsOS41NjczMjE4YzAuMDk1NzY0MiwxLjMzNTM4ODIsMC43NTczODUzLDIuNTY2Mjg0MiwxLjgxODM1OTQsMy4zODI4NzM1Yy0wLjA5MjU5MDMsMC4wMjY5MTY1LTAuMTc1MTcwOSwwLjA4MDU2NjQtMC4yMzczMDQ3LDAuMTU0Mjk2OWMtMC4xMTMyODEyLDAuMTMxNDA4Ny0wLjE1MDI2ODYsMC4zMTIxOTQ4LTAuMDk3NjU2MiwwLjQ3NzUzOTFjMC40Njg4MTEsMS40NjE3MzEsMS42MjE0NiwyLjYwMjY2MTEsMy4wODc4Mjk2LDMuMDU2NjQwNmMtMS40NzUzNDE4LDAuODI1OTI3Ny0zLjE3NDU2MDUsMS4xNjMwMjQ5LTQuODUzNTE1NiwwLjk2Mjg5MDZjLTAuMjc0MjMxLTAuMDMzNjMwNC0wLjUyMzgwMzcsMC4xNjE0MzgtMC41NTc0MzQxLDAuNDM1NjY4OWMtMC4wMjMzMTU0LDAuMTkwNDI5NywwLjA2NDI3LDAuMzc3MzgwNCwwLjIyNTQ2MzksMC40ODEzMjMyQzMuNzM4NjQ3NSwxOS44MTI0MzksNi4wNzgwMDI5LDI... (truncated) style="width:20px;height:20px">
            </a>
          </li>
          <?php } ?>
          <?php if (!empty(app()->app->social_linkedin)) { ?>
          <li>
            <a href="<?=app()->app->social_linkedin?>" target="_blank" class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#f0f0f0">
              <img src="data:image/svg+xml;utf8;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIGVuYWJsZS1iYWNrZ3JvdW5kPSJuZXcgMCAwIDI0IDI0IiB2aWV3Qm94PSIwIDAgMjQgMjQiPjxwYXRoIGQ9Ik03LjUwMDYxMDQsOUM3LjUwMDM2NjIsOSw3LjUwMDE4MzEsOSw3LjUsOWgtNEMzLjIyMzk5OSw4Ljk5OTgxNjksMy4wMDAxODMxLDkuMjIzNDQ5NywzLDkuNDk5Mzg5NkMzLDkuNDk5NjMzOCwzLDkuNDk5ODE2OSwzLDkuNXYxMmMtMC4wMDAxODMxLDAuMjc2MDAxLDAuMjIzNDQ5NywwLjQ5OTgxNjksMC40OTkzODk2QzMuNDk5NjMzOCwyMiwzLjQ5OTgxNjksMjIsMy41LDIyaDQuMjc2MDAxLDAuMDAwMTgzMSwwLjQ5OTgxNjktMC4yMjM0NDk3LDAuNS0wLjQ5OTQ1MDdDOCwyMS41MDAzNjYyLDgsMjEuNTAwMTgzMSw4LDIxLjV2LTEyQzguMDAwMTgzMSw5LjIyMzk5OSw3Ljc3NjU1MDMsOS4wMDAxODMxLDcuNTAwNjEwNCw5eiBNNywyMUg0VjEwaDNWMjF6IE0xOCw5Yy0xLjA4NDgzODksMC4wMDAwNjEtMi4xMzkzNDMzLDAuMzU4MDkzMy0zLDEuMDE4NTU0N1Y5LjVjMC4wMDAxODMxLTAuMjc2MDAxLTAuMjIzNDQ5Ny0wLjQ5OTgxNjktMC40OTkzODk2LTAuNUMxNC41MDAzNjYyLDksMTQuNTAwMTgzMSw5LDE0LjUsOWgtNGMtMC4yNzYwMDEtMC4wMDAxODMxLTAuNDk5ODE2OSwwLjIyMzQ0OTctMC41LDAuNDk5Mzg5NkMxMCw5LjQ5OTYzMzgsMTAsOS40OTk4MTY5LDEwLDkuNXYxMmMtMC4wMDAxODMxLDAuMjc2MDAxLDAuMjIzNDQ5NywwLjQ5OTQ1MDcsMC41YzAuMDAwMTgzMSwwLDAuMDAwMzY2MiwwLDAuMDAwNTQ5M2g0YzAuMjc2MDAxLDAuMDAwMTgzMSwwLjQ5OTgxNjktMC4yMjM0NDk3LDAuNS0wLjQ5OTQ1MDdjMC0wLjAwMDE4MzEsMC0wLjAwMDM2NjIsMC0wLjAwMDU0OTNWMTZjMC0wLjgyODQzMDIsMC42NzE1Njk4LTEuNSwxLjUtMS41UzE4LDE1LjE3MTU2OTgsMTgsMTZ2NS41Yy0wLjAwMDE4MzEsMC4yNzYwMDEsMC4yMjM0NDk3LDAuNDk5ODE2OSwwLjQ5OTQ1MDdjMC0wLjAwMDE4MzEsMC0wLjAwMDM2NjIsMC0wLjAwMDU0OTNWMTREMjIuOTk2NzY1MSwxMS4yMzk5MjkyLDIwLjc2MDA3MDgsOS4wMDAzMjQ5LDE4LDIyLjk5OTY3NjUxLDIwLjc2MDA3MDgsOS4wMDAzMzQ5LDE4LDA4NDczNzIxMi45OTY3NjUxLDE5LjIzOTkyOTIsMTguOTk4MTY4OSwxOCw5eiBNMjIsMjFoLTN2LTUjQgMC0xLjM4MDczMzctMS4xMTkyNjI3LTIuNS0yLjVTMjUuNzUwMDI5LDExLDE0LjE5OTI2NzIsMTQsMTQuNjE5MjYyNzE0LDE2djVoLTNWMjVoLTNUMTBoM1YxLjIwMzEyNWMwLDAuMjEyNDYzNCwwLjEzNDM5OTQsMC40MDE2NzI0LDAuNDI0MDExMiwwLjAwNzk5NTYsMC41NTU2NjQxLTAuMTU5MTc5N2MxLjM2MjU0ODgtMS43MjY4MDY2LDMuODY2OTQzNC0yLjAyMjAzMzcsNS41OTM3NS0wLjY1OTQyMzh... (truncated) style="width:20px;height:20px">
            </a>
          </li>
          <?php } ?>
          <?php if (!empty(app()->app->social_google)) { ?>
          <li>
            <a href="<?=app()->app->social_google?>" target="_blank" class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#f0f0f0">
              <img src="data:image/svg+xml;utf8;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgZmlsbD0ibm9uZSI+PHBhdGggc3Ryb2tlPSIjMDAwIiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiIGQ9Ik0xNy4xOSAxNC4xMTVjLS43MjggMi41MS00LjUyIDQuNy04IDIuNTEtMi44MTctMS43NzItMi45MTYtNS4wMy0xLjkxMy02Ljk5NyAxLjAwMi0xLjk2NyA0LjExMi00LjIxMSA4LjQwOS0xLjYzNWwyLjY0NS0yLjU3NmMtMS41MzItMS43LTYuODk2LTQuMDE1LTExLjM2LS44MzEtNS4zMDQgMy43ODItNC40MDUgOS42MDYtMi40MDMgMTIuNjU2IDEuMjM0IDEuODggNC43NCA0LjkwNCAxMC42MTYgMy4zMSA0LjM2OS0xLjE4NiA2LjA0MS02LjA1NyA1Ljc5Mi05Ljg3MmgtOC43OTl2My42MDFoMy4wMDciLz48L3N2Zz4=" style="width:20px;height:20px">
            </a>
          </li>
          <?php } ?>
          <?php if (!empty(app()->app->social_youtube)) { ?>
          <li>
            <a href="<?=app()->app->social_youtube?>" target="_blank" class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#f0f0f0">
              <img src="data:image/svg+xml;utf8;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIGVuYWJsZS1iYWNrZ3JvdW5kPSJuZXcgMCAwIDI0IDI0IiB2aWV3Qm94PSIwIDAgMjQgMjQiPjxwYXRoIGQ9Ik0xNC43OTE5OTIyLDEwLjc3NTM5MDZsLTMuNjY3OTY4OC0yLjExMjMwNDdjLTAuMjE0NTM4Ni0wLjEyMzU5NjItMC40NTc3NjM3LTAuMTg4ODQyOC0wLjcwNTMyMjMtMC4xODkxNDc5QzkuNjM2MjMwNSw4LjQ3MjgzOTQsOS4wMDEwOTg2LDkuMTA2MjYyMiw5LDkuODg4NjcxOXY0LjIyMjY1NjJjLTAuMDAzMDUxOCwwLjUwNTQ5MzIsMC4yNjY5MDY3LDAuOTczMzI3NiwwLjcwNjA1NDcsMS4yMjM2MzI4YzAuMjE1NzU5MywwLjEyNjA5ODYsMC40NjEwNTk2LDAuMTkyODEwMWMwLjcxMDkzNzUsMC4xOTMzNTk0YzAuMjQ4NjU3Mi0wLjAwMTA5ODYsMC40OTI2NzU4LTAuMDY3MDc3NiwwLjcwODAwNzgtMC4xOTE0MDYybDMuNjY2OTkyMi0yLjExMjMwNDdjMC4yMTU5NDI0LTAuMTI0MzI4NiwwLjM5NTIwMjYtMC4zMDM1ODg5LDAuNTE5NTMxMi0wLjUxOTUzMTJDMTUuNzAwOTI3NywxMi4wMjg3NDc2LDE1LjQ2ODMyMjgsMTEuMTY0Nzk0OSwxNC43OTE5OTIyLDEwLjc3NTM5MDZ6IE0xNC4yOTIwNTMyLDEyLjM1NzQyMTlsLTMuNjY1OTU0NiwyLjExMjMwNDdjLTAuMTI5Mzk0NSwwLjA3NTkyNzctMC4yODk2NzI5LDAuMjA4MzEzLTAuMjEwMjA1MS0wLjIwNzAzMTItMC4zNTgzOTg0VjkuODg4NjcxOWMtMC4wMDEyODE3LTAuMTQ4MTkzNCwwLjA3ODAwMjktMC4yODU0NjE0LDAuMjA3MDMxMi0wLjM1ODM5ODQgMC4wNjQ2MzYyLTAuMDM2ODY1MiwwLjEzNzUxMjItMC4wNTY3MDE3LDAuMjExOTE0MS0wLjA1NzYxNzJDMTAuNDkxNjM4Miw5LjQ3MjkwMDQsMTAuNTYyODA1Miw5LjQ5Mjc5NzksMTAuNjI1LDkuNTMwMjczNGwzLjY2NzA1MzIsMi4xMTIzMDQ3LDEwLjU1ODU5MzgsMTEuOTk0MzIzNywxNC40ODk1MDIsMTIuMjQ1MjM5MywxNC4yOTIwNTMyLDEyLjM1NzQyMTl6IE0xOSw0SDVDMy4zNDM4NzIxLDQuMDAxODMxMSwyLjAwMTgzMTQsNS4zNDM4NzIxLDEuMzQzODcyMSwyLjk5ODE2ODksMywzLTN2MzQzODcyMSwyLjk5ODE2ODksMi45OTgxNjg5LTEuOTk4MTY4OSwwLjAwMTQwMzgxLjEwNDAwMDM5LTAuODk1OTk2MiwxLjk5ODU5NjItMiAyMTE5LDJoMTRjMS4xMDQwMDM5LTAuMDAxNDAzOC0xLjk5ODU5NjItMC44OTU5OTYxLTEuOTk4NTk2Mi0yLTJoMTRjMS4xMDQwMDM5LDAuMDAxNDA... (truncated) style="width:20px;height:20px">
            </a>
          </li>
          <?php } ?>
          <?php if (!empty(app()->app->social_whatsapp)) { ?>
          <li>
            <a href="<?=app()->app->social_whatsapp?>" target="_blank" class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#f0f0f0">
              <img src="data:image/svg+xml;utf8;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCI+PGcgZGF0YS1uYW1lPSImbHQ7R3JvdXAmZ3Q7IiBmaWxsPSJub25lIiBzdHJva2U9IiMzMDNjNDIiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCI+PHBhdGggZD0iTTEyIC41YTExLjUgMTEuNSAwIDAgMC05LjU0IDE3LjkyTC41IDIzLjVsNS4yMy0xLjg3QTExLjUgMTEuNSAwIDEgMCAxMiAuNVoiIGRhdGEtbmFtZT0iJmx0O1BhdGgmZ3Q7Ii8+PHBhdGggZD0iTTkuNSAxNC41YzEuMyAxLjMgNC4xNyAzIDUuNSAzYTIuNTMgMi41MyAwIDAgMCAyLjUtMnYtMXMtMS4yMy0uNi0yLTEtMiAxLTIgMUE2LjUyIDYuNTIgMCAwIDEgMTEgMTNhNi41MiA2LjUyIDAgMCAxLTEuNS0yLjVzMS40LTEuMjMtMS0yLTEtMi0xLTJoLTFhMi41MyAyLjUzIDAgMCAwLTIgMi41YzAgMS4zMyAxLjcgNC4yIDMgNS41WiIgZGF0YS1uYW1lPSImbHQ7UGF0aCZndDsiLz48L2c+PC9zdmc+" style="width:20px;height:20px">
            </a>
          </li>
          <?php } ?>
          <?php if (!empty(app()->app->social_instagram)) { ?>
          <li>
            <a href="<?=app()->app->social_instagram?>" target="_blank" class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#f0f0f0">
              <img src="data:image/svg+xml;utf8;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIGVuYWJsZS1iYWNrZ3JvdW5kPSJuZXcgMCAwIDUxMiA1MTIiIHZpZXdCb3g9IjAgMCA1MTIgNTEyIj48cGF0aCBmaWxsPSJub25lIiBkPSJNNDAxLjcgMTAxLjljLTcuOCAwLTE0LjEgNi4zLTE0LjEgMTQuMXM2LjMgMTQuMSAxNC4xIDE0LjEgMTQuMS02LjMgMTQuMS0xNC4xUzQwOS41IDEwMS45IDQwMS43IDEwMS45ek0yNTYgMTUzYy01Ni44IDAtMTAzIDQ2LjItMTAzIDEwM3M0Ni4yIDEwMyAxMDMtNDYuMiAxMDMtMTAzUzMxMi44LDEwMyAxMDMgNDYuMiAxMDMtMTAzNTEyLjggMTUzeiIvPjxwYXRoIGZpbGw9Im5vbmUiIGQ9Ik0zOTkuNSwyOS41aC0yODdDNjQuOCwyOS41LDI2LDY4LjMsMjYsMTE2djI4MGMwLDQ3LjcsMzguOCw4Ny43LDEwNi41LDM4LjcsNDcuNywwLDg2LjUsODUuNWgyMjdjNDcuNywwLDg2LjUtMzguOCw4Ny43LTg2LjUtODYuNQ0KCQlWMTE2QzQ4Niw2OS41LDQ0Ny4yLDI5LjUsMzk5LjUsMzk5LjV6IE0yNTYsMzc5Yy02Nzc4LDAxMjMtNTUuMi0xMjNzNTUuMi0xMjNzMTIzLDEyM1MzMjMuOCwzNzl6DQoJCQlNNDEuNywxNTAuMWMtMTguOCwwLTM0LjEtMTUuMy0zNC4xLTM0LjFzMTUuMy0zNC4xUzQyMC41LDE1MC4xLDQwMS43LDE1MC4xeiIvPjxwYXRoIGZpbGw9IiMyMzFmMjAiIGQ9Ik0zOTkuNSw5LjVoLTI4N0M1My44LDkuNSw2LDU3LjMsMjYsMTFiYzAsNTguNyw0LDEwNi41LDEwNi41LDEwNi41LDEwNi41LDEwNi41LDEwNi41LDEwNi41LDEwNi41eiIvPjwvc3ZnPg==" style="width:20px;height:20px">
            </a>
          </li>
          <?php } ?>
        </ul>
      </div>
    </div>

    <div class="pb-4"></div>
  </div>
</section>

</body>
</html>

<script src="<?=root?>assets/js/app.js"></script>
<script src="<?=root?>assets/js/bootstrap-select.js"></script>
<script>
  $('#newsletter-form').on('submit', function(e) {
    e.preventDefault();
    var $form = $(this);
    var $btn = $form.find('button[type="submit"]');
    var $msg = $('#newsletter-message');
    var originalBtnText = $btn.html();

    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
    $msg.html('');

    var formData = new FormData(this);

    $.ajax({
      url: "<?=api_url?>newsletter-subscribe",
      method: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function(response) {
        var data = JSON.parse(response);
        if (data.status === true) {
          $msg.html('<div class="alert alert-success alert-dismissible fade show py-2" role="alert">' + '<?=T::successfully_subscribed_newsletter?>' + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
          $form[0].reset();
        } else {
          $msg.html('<div class="alert alert-danger alert-dismissible fade show py-2" role="alert">' + '<?=T::email?> <?=T::exist_please_use_different?>' + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
        }
      },
      error: function() {
        $msg.html('<div class="alert alert-danger alert-dismissible fade show py-2" role="alert">Something went wrong. Please try again.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
      },
      complete: function() {
        $btn.prop('disabled', false).html(originalBtnText);
      }
    });
  });
</script>
<?php
  // CHECK IF USER LOGGED AS A ADMIN
  // if(isset($_SESSION['phptravels_backend_user'])){
  //     $admin = (json_decode(base64_decode($_SESSION['phptravels_backend_user'])));
  //     if($admin->backend_user_login==1){
  //     ALERT_MSG('admin_logged');
  //     }
  // }
?>