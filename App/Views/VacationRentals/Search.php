<?php
$checkin = date('Y-m-d', strtotime('+1 day'));
$checkout = date('Y-m-d', strtotime('+2 days'));
?>
<form action="<?=root?>vacation-rentals" method="get" class="row g-2 align-items-end pt-vacation-rental-search">
   <div class="col-12 col-lg-4">
      <label class="form-label" for="vr-city">Where</label>
      <input class="form-control" id="vr-city" name="city" type="text" placeholder="City or destination">
   </div>
   <div class="col-6 col-lg-2">
      <label class="form-label" for="vr-checkin">Check-in</label>
      <input class="form-control" id="vr-checkin" name="checkin" type="date" min="<?=date('Y-m-d')?>" value="<?=$checkin?>" required>
   </div>
   <div class="col-6 col-lg-2">
      <label class="form-label" for="vr-checkout">Check-out</label>
      <input class="form-control" id="vr-checkout" name="checkout" type="date" min="<?=$checkout?>" value="<?=$checkout?>" required>
   </div>
   <div class="col-6 col-lg-2">
      <label class="form-label" for="vr-guests">Guests</label>
      <input class="form-control" id="vr-guests" name="guests" type="number" min="1" max="30" value="1" required>
   </div>
   <div class="col-6 col-lg-2">
      <button class="btn btn-primary w-100" type="submit">Search stays</button>
   </div>
</form>
<script>
document.getElementById('vr-checkin').addEventListener('change', function () {
   const checkout = document.getElementById('vr-checkout');
   const minimum = new Date(this.value + 'T00:00:00');
   minimum.setDate(minimum.getDate() + 1);
   const minimumValue = [
      minimum.getFullYear(),
      String(minimum.getMonth() + 1).padStart(2, '0'),
      String(minimum.getDate()).padStart(2, '0')
   ].join('-');
   checkout.min = minimumValue;
   if (checkout.value < minimumValue) checkout.value = minimumValue;
});
</script>
