<?php
$featured_hotels = app()->featured_hotels;
$pt_cities = [];
foreach ($featured_hotels as $h) { $c = trim((string)$h->city); if ($c !== '') { $pt_cities[$c] = ($pt_cities[$c] ?? 0) + 1; } }
$pt_nat = $_SESSION['hotels_nationality'] ?? 'US';
?>
<!-- START FEATURED HOTELS (phptravels.net style) -->
<section id="pt-hotels" data-aos="fade-up" class="pt-section">
  <div class="container">
    <div class="pt-head">
      <div class="pt-head__left">
        <span class="pt-head__icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V9l9-6 9 6v12"/><path d="M9 21v-6h6v6"/></svg></span>
        <div>
          <span class="pt-eyebrow"><?=T::hotels?></span>
          <h2 class="pt-title"><?=T::hotels_featured_hotels?></h2>
          <p class="pt-sub"><?=T::these_alluring_destinations_are_picked_just_for_you?></p>
        </div>
      </div>
      <a class="pt-viewall" href="<?=root?>hotels"><?=T::view_more?> <span aria-hidden="true">&rarr;</span></a>
    </div>

    <?php if (count($pt_cities) > 1) { ?>
    <div class="pt-pills" role="tablist">
      <button type="button" class="pt-pill active" data-city="*"><?=T::all?> <span><?=count($featured_hotels)?></span></button>
      <?php foreach ($pt_cities as $c => $n) { ?>
      <button type="button" class="pt-pill" data-city="<?=htmlspecialchars($c)?>"><?=htmlspecialchars($c)?> <span><?=$n?></span></button>
      <?php } ?>
    </div>
    <?php } ?>

    <div class="pt-grid">
      <?php foreach ($featured_hotels as $hotels) {
        $link = root.'hotel/'.$hotels->id.'/'.clean_var($hotels->name).'/'.
                date('d-m-Y',strtotime('+3 day')).'/'.date('d-m-Y',strtotime('+4 day')).'/1/2/0/'.$pt_nat.'/hotels';
        $stars = (int)$hotels->stars; ?>
      <article class="pt-card" data-city="<?=htmlspecialchars($hotels->city)?>">
        <a href="<?=$link?>" class="pt-card__img fadeout">
          <img src="<?=root?>uploads/<?=$hotels->img?>" alt="<?=htmlspecialchars($hotels->name)?>" loading="lazy">
          <?php if ($stars > 0) { ?>
          <span class="pt-card__rating"><b><?=$stars?></b> &#9733;</span>
          <span class="pt-card__stars"><?=str_repeat('&#9733;', $stars)?></span>
          <?php } ?>
        </a>
        <div class="pt-card__body">
          <h3 class="pt-card__name"><a href="<?=$link?>" class="fadeout"><?=htmlspecialchars($hotels->name)?></a></h3>
          <p class="pt-card__loc"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="10" r="3"/><path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 6.9 8 11.7z"/></svg> <?=htmlspecialchars(trim($hotels->city.', '.$hotels->country, ', '))?></p>
          <div class="pt-card__foot">
            <div class="pt-price">
              <?php if (!empty($hotels->starting_price)) { ?>
              <small>From per person/night (double sharing)</small>
              <span><em><?=htmlspecialchars($hotels->starting_price_currency)?></em> <strong><?=htmlspecialchars($hotels->starting_price)?></strong></span>
              <?php } elseif (!empty($hotels->price)) { ?>
              <small><?=T::from?></small><span><em><?=currency?></em> <strong><?=$hotels->price?></strong></span><small>/ <?=T::night?></small>
              <?php } else { ?>
              <span>Rates on request</span>
              <?php } ?>
            </div>
            <a href="<?=$link?>" class="pt-btn fadeout"><?=T::details?> <span aria-hidden="true">&rarr;</span></a>
          </div>
        </div>
      </article>
      <?php } ?>
    </div>
  </div>
</section>
<script>
(function(){var s=document.getElementById('pt-hotels');if(!s)return;
s.querySelectorAll('.pt-pill').forEach(function(b){b.addEventListener('click',function(){
s.querySelectorAll('.pt-pill').forEach(function(x){x.classList.remove('active')});b.classList.add('active');
var c=b.getAttribute('data-city');s.querySelectorAll('.pt-card').forEach(function(card){
card.style.display=(c==='*'||card.getAttribute('data-city')===c)?'':'none';});});});})();
</script>
