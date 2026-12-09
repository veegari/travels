<?php
$booking = $meta['booking'];
$rental = $meta['rental'];
$escape = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<section class="container py-5">
   <div class="mx-auto bg-white border rounded-3 p-4 p-md-5 text-center" style="max-width:720px">
      <span class="material-symbols-outlined text-success" aria-hidden="true" style="font-size:48px">check_circle</span>
      <h1 class="h2 mt-3">Booking request received</h1>
      <?php if ($rental) { ?><p class="lead"><?=$escape($rental->name)?></p><?php } ?>
      <p>Your request is held for 24 hours while the host responds. No payment has been taken.</p>
      <div class="bg-light rounded-3 p-3 text-start my-4">
         <p class="mb-1"><strong>Reference:</strong> <?=$escape($booking->booking_ref)?></p>
         <p class="mb-1"><strong>Stay:</strong> <?=$escape($booking->date_from)?> to <?=$escape($booking->date_to)?> (<?=$escape($booking->nights)?> nights)</p>
         <p class="mb-1"><strong>Guests:</strong> <?=$escape($booking->guests)?></p>
         <p class="mb-0"><strong>Estimated total:</strong> <?=$escape($booking->currency)?> <?=number_format((float) $booking->total_price, 2)?></p>
      </div>
      <a class="btn btn-primary" href="<?=root?>vacation-rentals">Find another stay</a>
   </div>
</section>
