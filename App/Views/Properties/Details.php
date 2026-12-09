<?php
$property = $meta['data'];
$escape = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<section class="container py-5">
   <a href="<?=root?>properties" class="text-decoration-none">&larr; Back to properties</a>
   <?php if (!$property) { ?>
   <div class="alert alert-warning mt-4" role="alert"><?=$escape($meta['error'])?></div>
   <?php } else {
       $images = array();
       if (!empty($property->img)) {
           $images[] = $property->img;
       }
       if (!empty($property->images) && is_array($property->images)) {
           foreach ($property->images as $galleryImage) {
               if (!empty($galleryImage->img) && !in_array($galleryImage->img, $images, true)) {
                   $images[] = $galleryImage->img;
               }
           }
       }
       $phone = trim((string) $property->contact_phone);
       $phoneLink = preg_replace('/[^0-9+]/', '', $phone);
       $pricePeriod = $property->listing_type === 'rent' && !empty($property->rent_period) ? ' / ' . $property->rent_period : '';
   ?>
   <div class="row g-4 mt-2">
      <div class="col-lg-8">
         <div class="bg-white border rounded-3 overflow-hidden">
            <?php if (!empty($images)) { ?>
            <div class="row g-1">
               <?php foreach ($images as $index => $imageName) { ?>
               <div class="<?=$index === 0 ? 'col-12' : 'col-6'?>">
                  <img src="<?=$escape(root . 'uploads/' . rawurlencode($imageName))?>" alt="<?=$escape($property->name)?>" class="w-100" style="height:<?=$index === 0 ? '400px' : '180px'?>;object-fit:cover" loading="<?=$index === 0 ? 'eager' : 'lazy'?>">
               </div>
               <?php } ?>
            </div>
            <?php } else { ?>
            <div class="bg-light d-flex align-items-center justify-content-center" style="height:360px">No photos available</div>
            <?php } ?>
            <div class="p-4">
               <div class="d-flex flex-wrap gap-2 mb-3">
                  <span class="badge text-bg-primary"><?=$property->listing_type === 'rent' ? 'For rent' : 'For sale'?></span>
                  <span class="badge text-bg-light"><?=$escape($property->property_type)?></span>
               </div>
               <h1 class="h2"><?=$escape($property->name)?></h1>
               <p class="text-muted"><?=$escape(trim($property->address . ', ' . $property->city . ', ' . $property->country, ', '))?></p>
               <p class="fs-4 fw-bold"><?=$escape($property->currency)?> <?=number_format((float) $property->price, 0)?><?=$escape($pricePeriod)?></p>
               <div class="d-flex flex-wrap gap-4 border-top border-bottom py-3 mb-4">
                  <?php if ((int) $property->bedrooms > 0) { ?><span><strong><?=$escape($property->bedrooms)?></strong> bedrooms</span><?php } ?>
                  <?php if ((int) $property->bathrooms > 0) { ?><span><strong><?=$escape($property->bathrooms)?></strong> bathrooms</span><?php } ?>
                  <?php if ((float) $property->area > 0) { ?><span><strong><?=$escape($property->area)?></strong> <?=$escape($property->area_unit)?></span><?php } ?>
               </div>
               <h2 class="h5">About this property</h2>
               <p class="mb-0"><?=nl2br($escape($property->description))?></p>
            </div>
         </div>
      </div>
      <aside class="col-lg-4">
         <div class="bg-white border rounded-3 p-4 sticky-top" style="top:100px">
            <h2 class="h5">Interested in this property?</h2>
            <p class="text-muted">Contact the listing owner to ask questions or arrange a viewing.</p>
            <?php if (!empty($property->contact_name)) { ?><p class="fw-semibold"><?=$escape($property->contact_name)?></p><?php } ?>
            <?php if (!empty($phoneLink)) { ?>
            <a class="btn btn-primary w-100 mb-2" href="tel:<?=$escape($phoneLink)?>">Call listing owner</a>
            <?php } ?>
            <?php if (!empty($property->contact_email)) { ?>
            <a class="btn btn-outline-primary w-100" href="mailto:<?=$escape($property->contact_email)?>">Email listing owner</a>
            <?php } ?>
            <?php if (empty($phoneLink) && empty($property->contact_email)) { ?>
            <p class="small text-muted mb-0">Contact details are not available for this listing.</p>
            <?php } ?>
         </div>
      </aside>
   </div>
   <?php } ?>
</section>
