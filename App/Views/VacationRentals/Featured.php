<?php
$featured_vacation_rentals = app()->featured_vacation_rentals ?? [];
if (!is_array($featured_vacation_rentals) && !$featured_vacation_rentals instanceof Traversable) {
    $featured_vacation_rentals = [];
}
$pt_cities = [];
$pt_value = static function ($row, $key, $default = '') {
    if (is_array($row)) {
        return $row[$key] ?? $default;
    }
    if (is_object($row)) {
        return $row->{$key} ?? $default;
    }
    return $default;
};
$pt_escape = static function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
foreach ($featured_vacation_rentals as $r) {
    $city = trim((string) $pt_value($r, 'city'));
    if ($city !== '') {
        $pt_cities[$city] = ($pt_cities[$city] ?? 0) + 1;
    }
}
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
      <button type="button" class="pt-pill" data-city="<?=$pt_escape($c)?>"><?=$pt_escape($c)?> <span><?=$n?></span></button>
      <?php } ?>
    </div>
    <?php } ?>

    <div class="pt-grid">
      <?php foreach ($featured_vacation_rentals as $rental) {
        $name = (string) $pt_value($rental, 'name');
        $id = $pt_value($rental, 'id');
        $city = (string) $pt_value($rental, 'city');
        $country = (string) $pt_value($rental, 'country');
        $image = (string) $pt_value($rental, 'img');
        $currency = (string) $pt_value($rental, 'currency');
        $nightly_rate = (string) $pt_value($rental, 'nightly_rate');
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name) ?? '', '-'));
        $link = root.'vacation-rental/'.rawurlencode((string) $id).'/'.rawurlencode($slug);
        $location = trim($city.', '.$country, ', ');
        ?>
      <article class="pt-card" data-city="<?=$pt_escape($city)?>">
        <a href="<?=$pt_escape($link)?>" class="pt-card__img fadeout">
          <img src="<?=root?>uploads/<?=$pt_escape($image)?>" alt="<?=$pt_escape($name)?>" loading="lazy">
        </a>
        <div class="pt-card__body">
          <h3 class="pt-card__name"><a href="<?=$pt_escape($link)?>" class="fadeout"><?=$pt_escape($name)?></a></h3>
          <p class="pt-card__loc"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="10" r="3"/><path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 6.9 8 11.7z"/></svg> <?=$pt_escape($location)?></p>
          <div class="pt-card__foot">
            <div class="pt-price">
              <small>From per night</small>
              <span><em><?=$pt_escape($currency)?></em> <strong><?=$pt_escape($nightly_rate)?></strong></span><small>/ night</small>
            </div>
            <a href="<?=$pt_escape($link)?>" class="pt-btn fadeout">Details <span aria-hidden="true">&rarr;</span></a>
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
