<?php
$filters = $meta['filters'];
$rentals = $meta['data'];
$escape = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<section class="container py-5">
   <div class="mb-4">
      <p class="text-uppercase text-primary fw-semibold mb-1">Vacation Rentals</p>
      <h1 class="h2 mb-2">Find a place that feels like yours</h1>
      <p class="text-muted mb-0">Book an entire home, cabin, or apartment by the night.</p>
   </div>

   <div class="bg-white border rounded-3 p-3 p-lg-4 mb-4">
      <form action="<?=root?>vacation-rentals" method="get" class="row g-3 align-items-end">
         <div class="col-12 col-md-4">
            <label class="form-label" for="vr-results-city">Where</label>
            <input class="form-control" id="vr-results-city" name="city" value="<?=$escape($filters['city'])?>" placeholder="City or destination">
         </div>
         <div class="col-6 col-md-2">
            <label class="form-label" for="vr-results-checkin">Check-in</label>
            <input class="form-control" id="vr-results-checkin" name="checkin" type="date" value="<?=$escape($filters['checkin'])?>" required>
         </div>
         <div class="col-6 col-md-2">
            <label class="form-label" for="vr-results-checkout">Check-out</label>
            <input class="form-control" id="vr-results-checkout" name="checkout" type="date" value="<?=$escape($filters['checkout'])?>" required>
         </div>
         <div class="col-6 col-md-2">
            <label class="form-label" for="vr-results-guests">Guests</label>
            <input class="form-control" id="vr-results-guests" name="guests" type="number" min="1" max="30" value="<?=$escape($filters['guests'])?>" required>
         </div>
         <div class="col-6 col-md-2">
            <label class="form-label" for="vr-results-type">Stay type</label>
            <select class="form-select" id="vr-results-type" name="property_type">
               <option value="">Any type</option>
               <?php foreach (array('Apartment', 'House', 'Villa', 'Cabin', 'Cottage', 'Guesthouse', 'Other') as $type) { ?>
               <option value="<?=$escape($type)?>" <?=$filters['property_type'] === $type ? 'selected' : ''?>><?=$escape($type)?></option>
               <?php } ?>
            </select>
         </div>
         <div class="col-6 col-md-2">
            <label class="form-label" for="vr-results-price">Max nightly price</label>
            <input class="form-control" id="vr-results-price" name="max_price" type="number" min="0" step="any" value="<?=$escape($filters['max_price'])?>">
         </div>
         <div class="col-12 col-md-2">
            <button class="btn btn-primary w-100" type="submit">Update search</button>
         </div>
      </form>
   </div>

   <?php if ($meta['error'] !== '') { ?>
   <div class="alert alert-warning" role="alert"><?=$escape($meta['error'])?></div>
   <?php } elseif (empty($rentals)) { ?>
   <div class="bg-light rounded-3 p-5 text-center">
      <h2 class="h5">No stays available for those dates</h2>
      <p class="text-muted mb-0">Try another destination or different dates.</p>
   </div>
   <?php } else { ?>
   <p class="text-muted"><?=count($rentals)?> stays</p>
   <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
      <?php foreach ($rentals as $rental) {
          $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $rental->name), '-'));
          $link = root . 'vacation-rental/' . (int) $rental->id . '/' . rawurlencode($slug)
              . '?city=' . rawurlencode($filters['city'])
              . '&checkin=' . rawurlencode($filters['checkin'])
              . '&checkout=' . rawurlencode($filters['checkout'])
              . '&guests=' . rawurlencode($filters['guests']);
          $image = !empty($rental->img) ? root . 'uploads/' . rawurlencode($rental->img) : root . 'assets/img/hotel.jpg';
      ?>
      <div class="col">
         <a href="<?=$escape($link)?>" class="text-decoration-none text-dark">
            <div class="position-relative rounded-4 overflow-hidden" style="aspect-ratio:1/1">
               <img src="<?=$escape($image)?>" class="w-100 h-100" alt="<?=$escape($rental->name)?>" style="object-fit:cover" loading="lazy">
               <?php if (!empty($rental->featured)) { ?><span class="position-absolute top-0 start-0 m-2 badge rounded-pill text-bg-warning">Guest favorite</span><?php } ?>
            </div>
            <div class="pt-2">
               <div class="d-flex justify-content-between align-items-start gap-2">
                  <h2 class="h6 mb-0 fw-semibold text-truncate"><?=$escape($rental->name)?></h2>
                  <span class="small fw-semibold"><i class="bi bi-star-fill"></i> 4.9</span>
               </div>
               <p class="text-muted small mb-0 text-truncate"><?=$escape(trim($rental->city . ', ' . $rental->country, ', '))?></p>
               <p class="text-muted small mb-1"><?=$escape($rental->property_type)?> · <?=$escape($rental->beds)?> beds · <?=$escape($rental->max_guests)?> guests</p>
               <p class="mb-0"><strong><?=$escape($rental->currency)?> <?=number_format((float) $rental->nightly_rate, 0)?></strong> <span class="text-muted small">night</span></p>
            </div>
         </a>
      </div>
      <?php } ?>
   </div>
   <?php } ?>
</section>
