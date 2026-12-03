<?php if (!empty(base()->featured_cars)) { ?>
<!-- START FEATURED CARS (phptravels.net style) -->
<section id="pt-cars" data-aos="fade-up" class="pt-section">
  <div class="container">
    <div class="pt-head">
      <div class="pt-head__left">
        <span class="pt-head__icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 17h14M3 13l2-6h14l2 6v4H3z"/><circle cx="7.5" cy="17" r="1.5"/><circle cx="16.5" cy="17" r="1.5"/></svg></span>
        <div>
          <span class="pt-eyebrow"><?=T::cars?></span>
          <h2 class="pt-title"><?=T::cars_rentalbestcarstoday?></h2>
          <p class="pt-sub"><?=T::discover_great_deals_transfers?></p>
        </div>
      </div>
      <a class="pt-viewall" href="<?=root?>cars"><?=T::view_more?> <span aria-hidden="true">&rarr;</span></a>
    </div>
    <div class="pt-grid">
      <?php foreach (base()->featured_cars as $cars) { $date = date_create("4 days"); $stars = (int)$cars->stars; ?>
      <form class="pt-card" action="<?=root?>cars/booking" method="post">
        <div class="pt-card__img pt-card__img--car">
          <img src="<?=root?>uploads/<?=$cars->img?>" alt="<?=htmlspecialchars($cars->name)?>" loading="lazy">
          <?php if ($stars > 0) { ?><span class="pt-card__rating"><b><?=$stars?></b> &#9733;</span><?php } ?>
        </div>
        <div class="pt-card__body">
          <h3 class="pt-card__name"><?=htmlspecialchars($cars->name)?></h3>
          <p class="pt-card__loc"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="10" r="3"/><path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 6.9 8 11.7z"/></svg> <?=htmlspecialchars($cars->location)?></p>
          <div class="pt-card__foot">
            <div class="pt-price"><small><?=T::from?></small><span><em><?=currency?></em> <strong><?=$cars->price?></strong></span></div>
            <input type="hidden" name="car_id" value="<?=$cars->id?>">
            <input type="hidden" name="car_name" value="<?=$cars->name?>">
            <input type="hidden" name="car_img" value="<?=root?>uploads/<?=$cars->img?>">
            <input type="hidden" name="price" value="<?=$cars->price?>">
            <input type="hidden" name="actual_price" value="<?=$cars->price?>">
            <input type="hidden" name="adults" value="<?=$cars->adult?>">
            <input type="hidden" name="childs" value="<?=$cars->child?>">
            <input type="hidden" name="date" value="<?=date_format($date,"d-m-Y")?>">
            <input type="hidden" name="currency" value="<?=$cars->currency?>">
            <input type="hidden" name="supplier" value="<?=$cars->supplier?>">
            <input type="hidden" name="car_location" value="<?=$cars->location?>">
            <input type="hidden" name="car_stars" value="<?=$cars->stars?>">
            <input type="hidden" name="booking_data" value="">
            <input type="hidden" name="module_type" value="cars">
            <input type="hidden" name="user_data" value="">
            <input type="hidden" name="cancellation" value="">
            <button type="submit" class="pt-btn fadeout"><?=T::booknow?> <span aria-hidden="true">&rarr;</span></button>
          </div>
        </div>
      </form>
      <?php } ?>
    </div>
  </div>
</section>
<?php } ?>
