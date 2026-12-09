<form action="<?=root?>properties" method="get" class="row g-2 align-items-end pt-properties-search">
   <div class="col-6 col-lg-2">
      <label class="form-label" for="property-listing-type">I want to</label>
      <select class="form-select" id="property-listing-type" name="listing_type">
         <option value="sale">Buy</option>
         <option value="rent">Rent</option>
      </select>
   </div>
   <div class="col-6 col-lg-3">
      <label class="form-label" for="property-city">Location</label>
      <input class="form-control" id="property-city" name="city" type="text" placeholder="City or area">
   </div>
   <div class="col-6 col-lg-2">
      <label class="form-label" for="property-type">Property type</label>
      <select class="form-select" id="property-type" name="property_type">
         <option value="">Any type</option>
         <option>Apartment</option>
         <option>House</option>
         <option>Villa</option>
         <option>Land</option>
         <option>Commercial</option>
      </select>
   </div>
   <div class="col-6 col-lg-2">
      <label class="form-label" for="property-bedrooms">Bedrooms</label>
      <select class="form-select" id="property-bedrooms" name="bedrooms">
         <option value="">Any</option>
         <?php for ($bedrooms = 1; $bedrooms <= 5; $bedrooms++) { ?>
         <option value="<?=$bedrooms?>"><?=$bedrooms?>+</option>
         <?php } ?>
      </select>
   </div>
   <div class="col-12 col-lg-3">
      <button class="btn btn-primary w-100" type="submit">Search properties</button>
   </div>
</form>
