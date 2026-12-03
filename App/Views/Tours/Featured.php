<?php
$pt_tours = base()->featured_tours;
$pt_locs = [];
foreach ($pt_tours as $t) { $c = trim((string)$t->location); if ($c !== '') { $pt_locs[$c] = ($pt_locs[$c] ?? 0) + 1; } }
if (!empty($pt_tours)) { ?>
<!-- START FEATURED TOURS (phptravels.net style) -->
<section id="pt-tours" data-aos="fade-up" class="pt-section">
  <div class="container">
    <div class="pt-head">
      <div class="pt-head__left">
        <span class="pt-head__icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M15.5 8.5l-2 5-5 2 2-5z"/></svg></span>
        <div>
          <span class="pt-eyebrow"><?=T::tours?></span>
          <h2 class="pt-title"><?=T::popular_tours?></h2>
          <p class="pt-sub"><?=T::these_alluring_destinations_are_picked_just_for_you?></p>
        </div>
      </div>
      <a class="pt-viewall" href="<?=root?>tours"><?=T::view_more?> <span aria-hidden="true">&rarr;</span></a>
    </div>

    <?php if (count($pt_locs) > 1) { ?>
    <div class="pt-pills" role="tablist">
      <button type="button" class="pt-pill active" data-city="*"><?=T::all?> <span><?=count($pt_tours)?></span></button>
      <?php foreach ($pt_locs as $c => $n) { ?>
      <button type="button" class="pt-pill" data-city="<?=htmlspecialchars($c)?>"><?=htmlspecialchars($c)?> <span><?=$n?></span></button>
      <?php } ?>
    </div>
    <?php } ?>

    <div class="pt-grid">
      <?php foreach ($pt_tours as $item) {
        $link = root.'tour/'.$item->id.'/tours/'.date('d-m-Y').'/'.$item->adult.'/'.$item->child;
        $stars = (int)$item->stars; ?>
      <a class="pt-tour fadeout" href="<?=$link?>" data-city="<?=htmlspecialchars($item->location)?>">
        <img src="<?=root?>uploads/<?=$item->img?>" alt="<?=htmlspecialchars($item->name)?>" loading="lazy">
        <span class="pt-tour__loc"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="10" r="3"/><path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 6.9 8 11.7z"/></svg> <?=htmlspecialchars($item->location)?></span>
        <?php if ($stars > 0) { ?><span class="pt-tour__rating">&#9733; <?=$stars?></span><?php } ?>
        <div class="pt-tour__body">
          <h3><?=htmlspecialchars($item->name)?></h3>
          <div class="pt-tour__foot">
            <div class="pt-price pt-price--light"><small><?=T::from?></small><span><em><?=currency?></em> <strong><?=$item->price?></strong></span></div>
            <span class="pt-tour__go" aria-hidden="true">&rarr;</span>
          </div>
        </div>
      </a>
      <?php } ?>
    </div>
  </div>
</section>
<script>
(function(){var s=document.getElementById('pt-tours');if(!s)return;
s.querySelectorAll('.pt-pill').forEach(function(b){b.addEventListener('click',function(){
s.querySelectorAll('.pt-pill').forEach(function(x){x.classList.remove('active')});b.classList.add('active');
var c=b.getAttribute('data-city');s.querySelectorAll('.pt-tour').forEach(function(card){
card.style.display=(c==='*'||card.getAttribute('data-city')===c)?'':'none';});});});})();
</script>
<?php } ?>
