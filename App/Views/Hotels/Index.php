<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
<script src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<section class="hotel-search-hero">
   <div class="container hotel-search-hero__content">
      <div class="hotel-search-hero__intro">
         <span class="hotel-search-hero__eyebrow">
            <svg viewBox="0 0 24 24" aria-hidden="true">
               <path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16M9 7h1m4 0h1M9 11h1m4 0h1M9 15h1m4 0h1M10 21v-3h4v3"/>
            </svg>
            Stays
         </span>
         <h1>Find the perfect<br>place to stay</h1>
         <p>Hotels, resorts and apartments at great rates, wherever you travel.</p>
      </div>

      <div class="hotel-search-hero__panel">
         <?php include "Search.php"; ?>
      </div>

      <div class="hotel-search-hero__benefits" aria-label="Booking benefits">
         <span>
            <i aria-hidden="true">
               <svg viewBox="0 0 24 24"><path d="M13 2 4 14h7l-1 8 10-13h-7z"/></svg>
            </i>
            Instant Booking
         </span>
         <span>
            <i aria-hidden="true">
               <svg viewBox="0 0 24 24"><path d="m20.6 13.4-7.6 7.6-10-10V3h8z"/><circle cx="7.5" cy="7.5" r="1"/></svg>
            </i>
            Best Prices Guaranteed
         </span>
         <span>
            <i aria-hidden="true">
               <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="m9 12 2 2 4-4"/></svg>
            </i>
            Payment is secure
         </span>
      </div>
   </div>
</section>

<?php include "Featured.php"; ?>
