<?php $featuredProperties = app()->featured_properties ?? array(); ?>
<?php if (!empty($featuredProperties)) { ?>
<section class="container py-5">
   <div class="d-flex justify-content-between align-items-end mb-4">
      <div>
         <p class="text-uppercase text-primary fw-semibold mb-1">Properties</p>
         <h2 class="h3 mb-0">Featured properties</h2>
      </div>
      <a href="<?=root?>properties" class="text-decoration-none">View all &rarr;</a>
   </div>
   <div class="row g-4">
      <?php foreach ($featuredProperties as $property) {
          $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $property->name), '-'));
          $link = root . 'property/' . (int) $property->id . '/' . rawurlencode($slug);
          $image = !empty($property->img) ? root . 'uploads/' . rawurlencode($property->img) : root . 'assets/img/hotel.jpg';
          $pricePeriod = $property->listing_type === 'rent' && !empty($property->rent_period) ? ' / ' . $property->rent_period : '';
      ?>
      <div class="col-12 col-md-6 col-lg-4">
         <article class="card h-100 border-0 shadow-sm overflow-hidden">
            <a href="<?=$link?>"><img src="<?=htmlspecialchars($image, ENT_QUOTES, 'UTF-8')?>" class="card-img-top" alt="<?=htmlspecialchars($property->name, ENT_QUOTES, 'UTF-8')?>" style="height:220px;object-fit:cover" loading="lazy"></a>
            <div class="card-body">
               <span class="badge text-bg-primary mb-2"><?=$property->listing_type === 'rent' ? 'For rent' : 'For sale'?></span>
               <h3 class="h5"><a href="<?=$link?>" class="text-dark text-decoration-none"><?=htmlspecialchars($property->name, ENT_QUOTES, 'UTF-8')?></a></h3>
               <p class="text-muted small"><?=htmlspecialchars(trim($property->city . ', ' . $property->country, ', '), ENT_QUOTES, 'UTF-8')?></p>
               <strong><?=htmlspecialchars($property->currency, ENT_QUOTES, 'UTF-8')?> <?=number_format((float) $property->price, 0)?><?=htmlspecialchars($pricePeriod, ENT_QUOTES, 'UTF-8')?></strong>
            </div>
         </article>
      </div>
      <?php } ?>
   </div>
</section>
<?php } ?>
