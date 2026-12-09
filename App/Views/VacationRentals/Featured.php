<?php
$featured_vacation_rentals = app()->featured_vacation_rentals ?? array();
$pt_cities = [];
foreach ($featured_vacation_rentals as $r) { $c = trim((string)$r->city); if ($c !== '') { $pt_cities[$c] = ($pt_cities[$c] ?? 0) + 1; } }
?>
<?php if (!empty($featured_vacation_rentals)) { ?>
<!-- START FEATURED VACATION RENTALS -->
<section id="pt-vacation-rentals" data-aos="fade-up" class="pt-section">
  <div class="container">
    <div class="pt-head">
      <div class="pt-head__left">
        <span class="pt-head__icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V9l9-6 9 6v12"/><path d="M9 21v-6h6v6"/></svg></span>
        <div>
          <span class="pt-eyebrow">Vacation Rentals</span>
          <h2 class="pt-title" style="white-space:nowrap;">Featured vacation rentals</h2>
          <p class="pt-sub">These alluring destinations are picked just for you</p>
        </div>
      </div>
      <a class="pt-viewall" href="<?=root?>vacation_rentals">View more <span aria-hidden="true">&rarr;</span></a>
    </div>

    <?php if (count($pt_cities) > 1) { ?>
    <div class="pt-pills" role="tablist">
      <button type="button" class="pt-pill active" data-city="*">All <span><?=count($featured_vacation_rentals)?></span></button>
      <?php foreach ($pt_cities as $c => $n) { ?>
      <button type="button" class="pt-pill" data-city="<?=htmlspecialchars($c)?>"><?=htmlspecialchars($c)?> <span><?=$n?></span></button>
      <?php } ?>
    </div>
    <?php } ?>

    <div class="pt-grid">
      <?php foreach ($featured_vacation_rentals as $rental) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $rental->name), '-'));
        $link = root.'vacation-rental/'.$rental->id.'/'.rawurlencode($slug);
        ?>
      <article class="pt-card" data-city="<?=htmlspecialchars($rental->city)?>">
        <a href="<?=$link?>" class="pt-card__img fadeout">
          <img src="<?=root?>uploads/<?=$rental->img?>" alt="<?=htmlspecialchars($rental->name)?>" loading="lazy">
        </a>
        <div class="pt-card__body">
          <h3 class="pt-card__name"><a href="<?=$link?>" class="fadeout"><?=htmlspecialchars($rental->name)?></a></h3>
          <p class="pt-card__loc"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="10" r="3"/><path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 6.9 8 11.7z"/></svg> <?=htmlspecialchars(trim($rental->city.', '.$rental->country, ', '))?></p>
          <div class="pt-card__foot">
            <div class="pt-price">
              <small>From per night</small>
              <span><em><?=htmlspecialchars($rental->currency)?></em> <strong><?=htmlspecialchars($rental->nightly_rate)?></strong></span><small>/ night</small>
            </div>
            <a href="<?=$link?>" class="pt-btn fadeout">Details <span aria-hidden="true">&rarr;</span></a>
          </div>
        </div>
      </article>
      <?php } ?>
    </div>
  </div>
</section>
<script>
(function(){var s=document.getElementById('pt-vacation-rentals');if(!s)return;
s.querySelectorAll('.pt-pill').forEach(function(b){b.addEventListener('click',function(){
s.querySelectorAll('.pt-pill').forEach(function(x){x.classList.remove('active')});b.classList.add('active');
var c=b.getAttribute('data-city');s.querySelectorAll('.pt-card').forEach(function(card){
card.style.display=(c==='*'||card.getAttribute('data-city')===c)?'':'none';});});});})();
</script>
<?php } ?>