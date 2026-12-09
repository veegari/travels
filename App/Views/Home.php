<div class="homepage pt-homepage" style="min-height:450px">
   <script>document.body.classList.add("is-home");</script>
   <div class="hero"></div>

   <div class="container mb-5 mt-5 search-panel pt-home-search">

      <div class="pt-home-intro">
         
         <h1><?=T::hero_text1?></h1>
         <p><?=T::hero_text2?></p>
         <div class="pt-home-benefits" aria-label="Booking benefits">
            <span>
               <i aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 4.5 4.5"></path></svg></i>
               All travel services, one search
            </span>
            <span>
               <i aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m13 2-9 12h7l-1 8 10-13h-7z"></path></svg></i>
               Instant booking
            </span>
            <span>
               <i aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20.6 13.4 13 21l-10-10V3h8z"></path><circle cx="7.5" cy="7.5" r="1"></circle></svg></i>
               Best prices guaranteed
            </span>
         </div>
      </div>

      <div class="main_search pt-search-card rounded-F3">
         <div class="bgw rounded-3">
            <div class="p-5 hide_loading justify-content-center align-items-center bg-white" style="min-height:231.4px;display:none; border-radius: 8px;">
               <div class="loading_home">
                  <div class="bg-white">
                  </div>
               </div>
            </div>
            <div class="ShowSearchBox" style="display:block">

               <script>
                  // LOADING ANIMATION FOR HOME SEARCH
                  setTimeout( function(){
                  $('.load_hide').fadeOut(100)
                  $('.loadcontent').fadeIn(250)
                  }  , 1000 );
               </script>

               <div class="pt-search-tabs">
                  <span class="hr-tab-ind no-start" aria-hidden="true" style="--x: 0px; --w: 0px;">
                     <i class="c-start"></i>
                     <i class="c-end"></i>
                  </span>
                  <ul class="nav nav-tabs mb-3 d-flex gap-0 p-0" id="tab" role="tablist">
                  <?php
                     $keys = array_column($module_status, 'order');
                     array_multisort($keys, SORT_ASC, $module_status);

                     // echo "<pre>";
                     // print_r($module_status);
                     // echo "</pre>";

                     foreach ($module_status as $module){
                     ?>
                  <?php if (isset($module->type)){ if ($module->type == "hotels"){ ?>
                  <li class="nav-item" role="presentation">
                     <button class="nav-link w-100" data-bs-toggle="tab" data-bs-target="#tab-hotels" type="button" role="tab"
                        aria-controls="home-tab-pane" aria-selected="true">
                        <span class="material-symbols-outlined pt-service-icon" aria-hidden="true">hotel</span>
                        <!-- <svg fill="" width="20" height="20" viewBox="0 0 56 56" xmlns="http://www.w3.org/2000/svg">
                           <path d="M 5.2892 21.9935 L 10.9031 21.9935 L 10.9031 18.8154 C 10.9031 16.7507 12.0630 15.6372 14.1508 15.6372 L 22.3861 15.6372 C 24.4739 15.6372 25.6338 16.7507 25.6338 18.8154 L 25.6338 21.9935 L 30.6446 21.9935 L 30.6446 18.8154 C 30.6446 16.7507 31.8045 15.6372 34.0084 15.6372 L 41.7333 15.6372 C 43.9373 15.6372 45.0970 16.7507 45.0970 18.8154 L 45.0970 21.9935 L 50.7108 21.9935 L 50.7108 15.6604 C 50.7108 11.5544 48.5305 9.4665 44.5402 9.4665 L 11.4598 9.4665 C 7.4930 9.4665 5.2892 11.5544 5.2892 15.6604 Z M 0 44.8668 C 0 46.0035 .7423 46.7226 1.9022 46.7226 L 3.2013 46.7226 C 4.3380 46.7226 5.0803 46.0035 5.0803 44.8668 L 5.0803 41.5726 C 5.3355 41.6422 6.0779 41.6886 6.6114 41.6886 L 49.4118 41.6886 C 49.9454 41.6886 50.6647 41.6422 50.9198 41.5726 L 50.9198 44.8668 C 50.9198 46.0035 51.6619 46.7226 52.7988 46.7226 L 54.1210 46.7226 C 55.2579 46.7226 56 46.0035 56 44.8668 L 56 31.6670 C 56 27.4682 53.6573 25.1716 49.4118 25.1716 L 6.5883 25.1716 C 2.3430 25.1716 0 27.4682 0 31.6670 Z" />
                           </svg> -->
                        <span><?=T::hotels?></span>
                     </button>
                  </li>
                  <?php } } ?>
                  <?php if (isset($module->type)){ if ($module->type == "flights"){ ?>
                  <li class="nav-item pt-flight-tab" role="presentation">
                     <button class="nav-link w-100" data-bs-toggle="tab" data-bs-target="#tab-flights" type="button"
                        role="tab" aria-controls="profile-tab-pane" aria-selected="false">
                        <span class="material-symbols-outlined pt-service-icon" aria-hidden="true">flight_takeoff</span>
                        <span><?=T::flights?></span>
                     </button>
                  </li>
                  <?php } } ?>
                  <?php if (isset($module->type)){ if ($module->type == "tours"){ ?>
                  <li class="nav-item" role="presentation">
                     <button class="nav-link w-100" data-bs-toggle="tab" data-bs-target="#tab-tours" type="button" role="tab"
                        aria-controls="profile-tab-pane" aria-selected="false">
                        <span class="material-symbols-outlined pt-service-icon" aria-hidden="true">explore</span>
                        <span><?=T::tours?></span>
                     </button>
                  </li>
                  <?php } } ?>
                  <?php if (isset($module->type)){ if ($module->type == "cars"){ ?>
                  <li class="nav-item" role="presentation">
                     <button class="nav-link w-100" data-bs-toggle="tab" data-bs-target="#tab-cars" type="button" role="tab"
                        aria-controls="profile-tab-pane" aria-selected="false">
                        <span class="material-symbols-outlined pt-service-icon" aria-hidden="true">directions_car</span>
                        <span><?=T::cars?></span>
                     </button>
                  </li>
                  <?php } } ?>
                  <?php if (isset($module->type)){ if ($module->type == "properties"){ ?>
                  <li class="nav-item" role="presentation">
                     <button class="nav-link w-100" data-bs-toggle="tab" data-bs-target="#tab-properties" type="button" role="tab"
                        aria-controls="profile-tab-pane" aria-selected="false">
                        <span class="material-symbols-outlined pt-service-icon" aria-hidden="true">real_estate_agent</span>
                        <span>Properties</span>
                     </button>
                  </li>
                  <?php } } ?>
                  <?php if (isset($module->type)){ if ($module->type == "vacation_rentals"){ ?>
                  <li class="nav-item" role="presentation">
                     <button class="nav-link w-100" data-bs-toggle="tab" data-bs-target="#tab-vacation_rentals" type="button" role="tab"
                        aria-controls="profile-tab-pane" aria-selected="false">
                        <span class="material-symbols-outlined pt-service-icon" aria-hidden="true">holiday_village</span>
                        <span>Vacation Rentals</span>
                     </button>
                  </li>
                  <?php } } ?>
                  <?php if (isset($module->type)){ if ($module->type == "visa"){ ?>
                  <li class="nav-item" role="presentation">
                     <button class="nav-link w-100" data-bs-toggle="tab" data-bs-target="#tab-visa" type="button" role="tab"
                        aria-controls="profile-tab-pane" aria-selected="false">
                        <span class="material-symbols-outlined pt-service-icon" aria-hidden="true">badge</span>
                        <span><?=T::visa?></span>
                     </button>
                  </li>
                  <?php } } ?>
                  <?php } ?>
                  <!-- <li class="nav-item" role="presentation">
                     <a class="nav-link w-100" href="<?=root?>more-services">
                        <svg fill="" width="22" height="22" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                           <path d="M15.586,7.09l-5.5,2.5a.991.991,0,0,0-.5.5l-2.5,5.5A1,1,0,0,0,8.414,16.91l5.5-2.5a.991.991,0,0,0,.5-.5l2.5-5.5A1,1,0,0,0,15.586,7.09Zm-2.841,5.655-2.731,1.241,1.241-2.731,2.731-1.241ZM12,1A11,11,0,1,0,23,12,11.013,11.013,0,0,0,12,1Zm0,20a9,9,0,1,1,9-9A9.01,9.01,0,0,1,12,21Z"/>
                        </svg>
                        <span><?=T::more_services?></span>
                     </a>
                  </li> -->
                  </ul>
               </div>
               <div class="border rounded p-3 main_search bg-white" id="tab-group-events">
                  <div class="tab-content" id="tab">

                     <?php
                     $modules = [
                        'hotels' => "./App/Views/Hotels/Search.php",
                        'flights' => "./App/Views/Flights/Search.php",
                        'tours' => "./App/Views/Tours/Search.php",
                        'cars' => "./App/Views/Cars/Search.php",
                        'properties' => "./App/Views/Properties/Search.php",
                        'vacation_rentals' => "./App/Views/VacationRentals/Search.php",
                        'visa' => "./App/Views/Visa/Search.php"
                     ];

                     $keys = array_column($module_status, 'order');
                     array_multisort($keys, SORT_ASC, $module_status);

                     foreach ($module_status as $m) {
                        if (isset($m->type) && isset($modules[$m->type])) {
                           ?>
                           <div class="tab-pane fade" id="tab-<?php echo $m->type; ?>" role="tabpanel" tabindex="0">
                                 <?php require_once $modules[$m->type]; ?>
                           </div>
                           <?php
                        }
                     }
                     ?>

                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<script>
   const $searchTabs = $(".main_search .nav-tabs .nav-link");
   const $flightTab = $searchTabs.filter("[data-bs-target='#tab-flights']").first();
   const $initialSearchTab = $flightTab.length ? $flightTab : $searchTabs.first();
   $searchTabs.removeClass("active").attr("aria-selected", "false");
   $(".main_search .tab-content > .tab-pane").removeClass("show active");
   $initialSearchTab.addClass("active").attr("aria-selected", "true");
   $($initialSearchTab.attr("data-bs-target")).addClass("show active");

   (function () {
      const tabBar = document.querySelector(".homepage .pt-search-card .pt-search-tabs");
      const tabs = tabBar && tabBar.querySelector(".nav-tabs");
      const indicator = document.querySelector(".homepage .pt-search-card .hr-tab-ind");
      if (!tabBar || !tabs || !indicator) return;

      const updateIndicator = function (animate) {
         const activeTab = tabs.querySelector(".nav-link.active");
         if (!activeTab) return;

         const tabBarRect = tabBar.getBoundingClientRect();
         const activeRect = activeTab.getBoundingClientRect();
         indicator.style.setProperty("--x", (activeRect.left - tabBarRect.left) + "px");
         indicator.style.setProperty("--w", activeRect.width + "px");

         const tabItems = Array.from(tabs.querySelectorAll(".nav-link"));
         const activeIndex = tabItems.indexOf(activeTab);
         indicator.classList.toggle("no-start", activeIndex === 0);
         indicator.classList.toggle("no-end", activeIndex === tabItems.length - 1);
         tabBar.classList.add("is-measured");
         if (animate) tabBar.classList.add("has-switched");
      };

      updateIndicator();
      tabs.addEventListener("shown.bs.tab", function () { updateIndicator(true); });
      tabs.addEventListener("scroll", function () { updateIndicator(false); }, { passive: true });
      window.addEventListener("resize", function () {
         requestAnimationFrame(function () {
            requestAnimationFrame(function () { updateIndicator(false); });
         });
      });
   })();
</script>

<!--
<svg style="position: relative;bottom: 0;left: 0;width: 100%;height: 50px;fill: #fff;z-index: 100;margin-top: -78px;"
class="hero-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 10" preserveAspectRatio="none">
<path d="M0 10 0 0 A 90 59, 0, 0, 0, 100 0 L 100 10 Z"></path>
</svg>  -->

<?php
// Featured vacation rentals before hotels
if (file_exists("App/Views/VacationRentals/Featured.php")) {
    include "App/Views/VacationRentals/Featured.php";
}

// Define the types of modules and their corresponding view paths
$module_views = [
    'hotels' => "App/Views/Hotels/Featured.php",
    // 'flights' => "App/Views/Flights/Featured.php",
    'tours' => "App/Views/Tours/Featured.php",
    'cars' => "App/Views/Cars/Featured.php",
    'properties' => "App/Views/Properties/Featured.php",
    'extra_Blog' => "App/Views/Blog/Featured.php"
];

// Loop through module status array and include corresponding views
foreach ($module_status as $m) {
    if (isset($m->type) && isset($module_views[$m->type])) {
        include $module_views[$m->type];
    }
}
?>

<!--
<div data-aos="fade-up" class="home-body-container mb-3 mt-0 pb-5">
<div class="container">
   <div class="pb-1 mt-0 info-area info-bg text-center rounded-4">
      <div class="row">
         <div class="col-lg-4">
            <div class="icon-box">
               <div class="info-icon">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                     stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                     <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                  </svg>
               </div>
               <div class="mt-4 text-white">
                  <h4 class="future-text mb-0"><strong><?=T::hero_sub1?></strong></h4>
                  <p class="info__desc">
                     <?=T::hero_sub1_?>
                  </p>
               </div>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="icon-box">
               <div class="info-icon">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                     stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                     <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"></path>
                     <line x1="4" y1="22" x2="4" y2="15"></line>
                  </svg>
               </div>
               <div class="mt-4 text-white">
                  <h4 class="future-text mb-0"><strong><?=T::hero_sub2?></strong></h4>
                  <p class="info__desc">
                     <?=T::hero_sub2_?>
                  </p>
               </div>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="icon-box">
               <div class="info-icon">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                     stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                     <path
                        d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3">
                     </path>
                  </svg>
               </div>
               <div class="mt-4 text-white">
                  <h4 class="future-text mb-0"><strong><?=T::hero_sub3?></strong></h4>
                  <p class="info__desc">
                     <?=T::hero_sub3_?>
                  </p>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
-->

<!-- <script>
   AOS.init();
</script> -->
