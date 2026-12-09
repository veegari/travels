<?php
$filters = $meta['filters'];
$properties = $meta['data'];
$escape = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<section class="container py-5">
   <div class="mb-4">
      <p class="text-uppercase text-primary fw-semibold mb-1">Properties</p>
      <h1 class="h2 mb-2">Find a place to buy or rent</h1>
      <p class="text-muted mb-0">Browse available properties and contact the listing owner directly.</p>
   </div>

   <div class="bg-white border rounded-3 p-3 p-lg-4 mb-4">
      <form action="<?=root?>properties" method="get" class="row g-3 align-items-end">
         <div class="col-6 col-md-2">
            <label class="form-label" for="property-listing-type">I want to</label>
            <select class="form-select" id="property-listing-type" name="listing_type">
               <option value="" <?=$filters['listing_type'] === '' ? 'selected' : ''?>>Buy or rent</option>
               <option value="sale" <?=$filters['listing_type'] === 'sale' ? 'selected' : ''?>>Buy</option>
               <option value="rent" <?=$filters['listing_type'] === 'rent' ? 'selected' : ''?>>Rent</option>
            </select>
         </div>
         <div class="col-6 col-md-2">
            <label class="form-label" for="property-city">Location</label>
            <input class="form-control" id="property-city" name="city" value="<?=$escape($filters['city'])?>" placeholder="City or area">
         </div>
         <div class="col-6 col-md-2">
            <label class="form-label" for="property-type">Property type</label>
            <select class="form-select" id="property-type" name="property_type">
               <option value="">Any type</option>
               <?php foreach (array('Apartment', 'House', 'Villa', 'Land', 'Commercial') as $type) { ?>
               <option value="<?=$escape($type)?>" <?=$filters['property_type'] === $type ? 'selected' : ''?>><?=$escape($type)?></option>
               <?php } ?>
            </select>
         </div>
         <div class="col-6 col-md-2">
            <label class="form-label" for="property-bedrooms">Min. bedrooms</label>
            <select class="form-select" id="property-bedrooms" name="bedrooms">
               <option value="">Any</option>
               <?php for ($bedrooms = 1; $bedrooms <= 5; $bedrooms++) { ?>
               <option value="<?=$bedrooms?>" <?=$filters['bedrooms'] == (string) $bedrooms ? 'selected' : ''?>><?=$bedrooms?>+</option>
               <?php } ?>
            </select>
         </div>
         <div class="col-6 col-md-1">
            <label class="form-label" for="property-price-min">Min price</label>
            <input class="form-control" id="property-price-min" name="price_min" type="number" min="0" step="any" value="<?=$escape($filters['price_min'])?>">
         </div>
         <div class="col-6 col-md-1">
            <label class="form-label" for="property-price-max">Max price</label>
            <input class="form-control" id="property-price-max" name="price_max" type="number" min="0" step="any" value="<?=$escape($filters['price_max'])?>">
         </div>
         <div class="col-12 col-md-2">
            <button class="btn btn-primary w-100" type="submit">Search</button>
         </div>
      </form>
   </div>

   <?php if (!empty($meta['error'])) { ?>
   <div class="alert alert-warning" role="alert"><?=$escape($meta['error'])?></div>
   <?php } elseif (empty($properties)) { ?>
   <div class="bg-light rounded-3 p-5 text-center">
      <h2 class="h5">No properties found</h2>
      <p class="text-muted mb-0">Try changing your filters or check again later.</p>
   </div>
   <?php } else { ?>
   <p class="text-muted"><?=count($properties)?> properties available</p>
   <div class="row g-4">
      <?php foreach ($properties as $property) {
          $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $property->name), '-'));
          $link = root . 'property/' . (int) $property->id . '/' . rawurlencode($slug);
          $image = !empty($property->img) ? root . 'uploads/' . rawurlencode($property->img) : root . 'assets/img/hotel.jpg';
          $pricePeriod = $property->listing_type === 'rent' && !empty($property->rent_period) ? ' / ' . $property->rent_period : '';
      ?>
      <div class="col-12 col-md-6 col-xl-4">
         <article class="card h-100 border-0 shadow-sm overflow-hidden">
            <a href="<?=$link?>" class="text-decoration-none">
               <img src="<?=$escape($image)?>" class="card-img-top" alt="<?=$escape($property->name)?>" style="height:230px;object-fit:cover" loading="lazy">
            </a>
            <div class="card-body d-flex flex-column">
               <div class="d-flex justify-content-between gap-2 mb-2">
                  <span class="badge text-bg-primary"><?=$property->listing_type === 'rent' ? 'For rent' : 'For sale'?></span>
                  <span class="text-muted small"><?=$escape($property->property_type)?></span>
               </div>
               <h2 class="h5"><a class="text-dark text-decoration-none" href="<?=$link?>"><?=$escape($property->name)?></a></h2>
               <p class="text-muted small mb-2"><?=$escape(trim($property->city . ', ' . $property->country, ', '))?></p>
               <p class="mb-3">
                  <strong class="fs-5"><?=$escape($property->currency)?> <?=number_format((float) $property->price, 0)?><?=$escape($pricePeriod)?></strong>
               </p>
               <div class="d-flex gap-3 text-muted small mb-3">
                  <?php if ((int) $property->bedrooms > 0) { ?><span><?=$escape($property->bedrooms)?> beds</span><?php } ?>
                  <?php if ((int) $property->bathrooms > 0) { ?><span><?=$escape($property->bathrooms)?> baths</span><?php } ?>
                  <?php if ((float) $property->area > 0) { ?><span><?=$escape($property->area)?> <?=$escape($property->area_unit)?></span><?php } ?>
               </div>
               <a href="<?=$link?>" class="btn btn-outline-primary mt-auto">View property</a>
            </div>
         </article>
      </div>
      <?php } ?>
   </div>
   <?php } ?>
</section>
