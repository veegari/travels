<?php
$rental = $meta['data'];
$filters = $meta['filters'];
$old = isset($meta['old']) ? $meta['old'] : array();
$escape = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<section class="container py-5">
   <a href="<?=root?>vacation-rentals?city=<?=$escape(rawurlencode($filters['city']))?>&amp;checkin=<?=$escape(rawurlencode($filters['checkin']))?>&amp;checkout=<?=$escape(rawurlencode($filters['checkout']))?>&amp;guests=<?=$escape(rawurlencode($filters['guests']))?>" class="text-decoration-none">&larr; Back to stays</a>
   <?php if (!$rental) { ?>
   <div class="alert alert-warning mt-4" role="alert"><?=$escape($meta['error'])?></div>
   <?php } else {
       $images = array();
       if (!empty($rental->img)) {
           $images[] = $rental->img;
       }
       if (!empty($rental->images) && is_array($rental->images)) {
           foreach ($rental->images as $image) {
               if (!empty($image->img) && !in_array($image->img, $images, true)) {
                   $images[] = $image->img;
               }
           }
       }
       $validDate = function ($value) {
           if (!is_string($value)) {
               return false;
           }
           $date = DateTime::createFromFormat('!Y-m-d', $value);
           return $date && $date->format('Y-m-d') === $value;
       };
       $today = date('Y-m-d');
       $defaultCheckin = date('Y-m-d', strtotime('+1 day'));
       $defaultCheckout = date('Y-m-d', strtotime('+2 days'));
       $filterCheckin = isset($filters['checkin']) && $validDate($filters['checkin']) && $filters['checkin'] >= $today
           ? $filters['checkin']
           : $defaultCheckin;
       $filterCheckout = isset($filters['checkout']) && $validDate($filters['checkout']) && $filters['checkout'] > $filterCheckin
           ? $filters['checkout']
           : $defaultCheckout;
       $checkin = isset($old['checkin']) && $validDate($old['checkin']) && $old['checkin'] >= $today ? $old['checkin'] : $filterCheckin;
       $checkout = isset($old['checkout']) && $validDate($old['checkout']) && $old['checkout'] > $checkin ? $old['checkout'] : $filterCheckout;
       if ($checkout <= $checkin) {
           $checkin = $defaultCheckin;
           $checkout = $defaultCheckout;
       }
       $guests = isset($old['guests']) ? $old['guests'] : $filters['guests'];
       $nights = max(1, (int) (new DateTime($checkin))->diff(new DateTime($checkout))->days);
       $estimate = ($nights * (float) $rental->nightly_rate) + (float) $rental->cleaning_fee;
   ?>
   <div class="row g-4 mt-2">
      <div class="col-lg-8">
         <div class="bg-white border rounded-3 overflow-hidden">
            <?php if (!empty($images)) { ?>
            <div class="row g-1">
               <?php foreach ($images as $index => $imageName) { ?>
               <div class="<?=$index === 0 ? 'col-12' : 'col-6'?>">
                  <img src="<?=$escape(root . 'uploads/' . rawurlencode($imageName))?>" alt="<?=$escape($rental->name)?>" class="w-100" style="height:<?=$index === 0 ? '400px' : '180px'?>;object-fit:cover" loading="<?=$index === 0 ? 'eager' : 'lazy'?>">
               </div>
               <?php } ?>
            </div>
            <?php } else { ?>
            <div class="bg-light d-flex align-items-center justify-content-center" style="height:360px">No photos available</div>
            <?php } ?>
            <div class="p-4">
               <span class="badge text-bg-primary mb-3"><?=$escape($rental->property_type)?></span>
               <h1 class="h2"><?=$escape($rental->name)?></h1>
               <p class="text-muted"><?=$escape(trim($rental->address . ', ' . $rental->city . ', ' . $rental->country, ', '))?></p>
               <div class="d-flex flex-wrap gap-4 border-top border-bottom py-3 mb-4">
                  <span><strong><?=$escape($rental->bedrooms)?></strong> bedrooms</span>
                  <span><strong><?=$escape($rental->beds)?></strong> beds</span>
                  <span><strong><?=$escape($rental->bathrooms)?></strong> bathrooms</span>
                  <span>Up to <strong><?=$escape($rental->max_guests)?></strong> guests</span>
                  <span>Minimum <strong><?=$escape($rental->min_nights)?></strong> nights</span>
               </div>
               <h2 class="h5">About this stay</h2>
               <p><?=nl2br($escape($rental->description))?></p>
               <?php if (!empty($rental->amenities)) { ?>
               <h2 class="h5 mt-4">Amenities</h2>
               <p><?=nl2br($escape($rental->amenities))?></p>
               <?php } ?>
               <?php if (!empty($rental->checkin_time) || !empty($rental->checkout_time)) { ?>
               <h2 class="h5 mt-4">Check-in and check-out</h2>
               <p class="mb-0">
                  <?php if (!empty($rental->checkin_time)) { ?>Check-in: <?=$escape($rental->checkin_time)?><?php } ?>
                  <?php if (!empty($rental->checkin_time) && !empty($rental->checkout_time)) { ?> &middot; <?php } ?>
                  <?php if (!empty($rental->checkout_time)) { ?>Check-out: <?=$escape($rental->checkout_time)?><?php } ?>
               </p>
               <?php } ?>
            </div>
         </div>
      </div>
      <aside class="col-lg-4">
         <div class="bg-white border rounded-3 p-4 sticky-top" style="top:100px">
            <p class="mb-1"><strong class="fs-4"><?=$escape($rental->currency)?> <?=number_format((float) $rental->nightly_rate, 2)?></strong> / night</p>
            <p class="text-muted small">Cleaning fee: <?=$escape($rental->currency)?> <?=number_format((float) $rental->cleaning_fee, 2)?></p>
            <?php if (!empty($meta['booking_error'])) { ?>
            <div class="alert alert-warning" role="alert"><?=$escape($meta['booking_error'])?></div>
            <?php } ?>
            <form action="<?=root?>vacation-rental/book" method="post">
               <input type="hidden" name="form_token" value="<?=$escape($_SESSION['form_token'])?>">
               <input type="hidden" name="rental_id" value="<?=(int) $rental->id?>">
               <div class="mb-3">
                  <label class="form-label" for="vr-book-checkin">Check-in</label>
                  <input class="form-control" id="vr-book-checkin" name="checkin" type="date" min="<?=date('Y-m-d')?>" value="<?=$escape($checkin)?>" required>
               </div>
               <div class="mb-3">
                  <label class="form-label" for="vr-book-checkout">Check-out</label>
                  <input class="form-control" id="vr-book-checkout" name="checkout" type="date" min="<?=$escape(date('Y-m-d', strtotime($checkin . ' +1 day')))?>" value="<?=$escape($checkout)?>" required>
               </div>
               <div class="mb-3">
                  <label class="form-label" for="vr-book-guests">Guests</label>
                  <input class="form-control" id="vr-book-guests" name="guests" type="number" min="1" max="<?=(int) $rental->max_guests?>" value="<?=$escape($guests)?>" required>
               </div>
               <div class="mb-3">
                  <label class="form-label" for="vr-guest-name">Your name</label>
                  <input class="form-control" id="vr-guest-name" name="guest_name" value="<?=$escape(isset($old['guest_name']) ? $old['guest_name'] : '')?>" maxlength="150" required>
               </div>
               <div class="mb-3">
                  <label class="form-label" for="vr-guest-email">Email</label>
                  <input class="form-control" id="vr-guest-email" name="guest_email" type="email" value="<?=$escape(isset($old['guest_email']) ? $old['guest_email'] : '')?>" maxlength="255" required>
               </div>
               <div class="mb-3">
                  <label class="form-label" for="vr-guest-phone">Phone (optional)</label>
                  <input class="form-control" id="vr-guest-phone" name="guest_phone" type="tel" value="<?=$escape(isset($old['guest_phone']) ? $old['guest_phone'] : '')?>" maxlength="50">
               </div>
               <div class="mb-3">
                  <label class="form-label" for="vr-guest-message">Message to host (optional)</label>
                  <textarea class="form-control" id="vr-guest-message" name="guest_message" rows="3" maxlength="2000"><?=$escape(isset($old['guest_message']) ? $old['guest_message'] : '')?></textarea>
               </div>
               <div class="border-top pt-3 mb-3">
                  <div class="d-flex justify-content-between"><span><?=$nights?> nights</span><span><?=$escape($rental->currency)?> <?=number_format((float) $rental->nightly_rate * $nights, 2)?></span></div>
                  <div class="d-flex justify-content-between"><span>Cleaning fee</span><span><?=$escape($rental->currency)?> <?=number_format((float) $rental->cleaning_fee, 2)?></span></div>
                  <div class="d-flex justify-content-between fw-bold mt-2"><span>Estimated total</span><span><?=$escape($rental->currency)?> <?=number_format($estimate, 2)?></span></div>
               </div>
               <p class="small text-muted">This creates a 24-hour booking request hold. The host will confirm your stay; no payment is taken here.</p>
               <button class="btn btn-primary w-100" type="submit">Request to book</button>
            </form>
         </div>
      </aside>
   </div>
   <?php } ?>
</section>
