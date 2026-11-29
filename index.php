<?php
include "includes/head.php"
?>

<body>
  <?php
  include "includes/header.php";
  $all = all_products();
  $total_products = is_array($all) ? sizeof($all) : 0;
  $brands = array();
  if (is_array($all)) {
    foreach ($all as $row) {
      $brands[$row['item_brand']] = true;
    }
  }
  ?>

  <!-- ===== Hero carousel ===== -->
  <section class="sn-hero">
    <div id="snHero" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#snHero" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#snHero" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#snHero" data-bs-slide-to="2" aria-label="Slide 3"></button>
        <button type="button" data-bs-target="#snHero" data-bs-slide-to="3" aria-label="Slide 4"></button>
      </div>
      <div class="carousel-inner">
        <div class="carousel-item active">
          <a href="search.php?cat=cctv"><img src="images/banner-cctv.jpg" alt="CCTV cameras"></a>
        </div>
        <div class="carousel-item">
          <a href="search.php?cat=locker"><img src="images/banner-locker.jpg" alt="Digital lockers and vaults"></a>
        </div>
        <div class="carousel-item">
          <a href="search.php?cat=package"><img src="images/banner-package.jpg" alt="Security packages"></a>
        </div>
        <div class="carousel-item">
          <a href="search.php?cat=cctv"><img src="images/banner-delivery.jpg" alt="Free delivery and mobile payment"></a>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#snHero" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#snHero" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </section>

  <!-- ===== Quick stats ===== -->
  <section class="sn-intro">
    <div class="container">
      <div class="row row-cols-2 row-cols-md-4">
        <div class="col sn-stat reveal">
          <div class="sn-stat-icon"><i class="fas fa-boxes"></i></div>
          <div class="num"><span data-count="<?php echo $total_products ?>"><?php echo $total_products ?></span><small>+</small></div>
          <div class="lbl">Security products</div>
        </div>
        <div class="col sn-stat reveal">
          <div class="sn-stat-icon"><i class="fas fa-award"></i></div>
          <div class="num"><span data-count="<?php echo sizeof($brands) ?>"><?php echo sizeof($brands) ?></span><small>+</small></div>
          <div class="lbl">Trusted brands</div>
        </div>
        <div class="col sn-stat reveal">
          <div class="sn-stat-icon"><i class="fas fa-clock"></i></div>
          <div class="num"><span data-count="24">24</span><small>/7</small></div>
          <div class="lbl">Protection</div>
        </div>
        <div class="col sn-stat reveal">
          <div class="sn-stat-icon"><i class="fas fa-truck"></i></div>
          <div class="num"><small>৳</small><span data-count="200">200</span></div>
          <div class="lbl">Free delivery over</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Categories ===== -->
  <section class="sn-section">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <span class="sn-eyebrow">Shop by category</span>
        <h2 class="sn-h2">Securing your home &amp; office 24/7</h2>
        <p class="sn-lead mx-auto">Electronic devices that provide the highest grade of security. Prices are per day, and if you order a package the admin refunds your discount.</p>
      </div>
      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
        <div class="col">
          <a class="sn-cat reveal" href="search.php?cat=cctv">
            <span class="off">Up to 10% off</span>
            <span class="arrow"><i class="fas fa-arrow-right"></i></span>
            <h3>CCTV cameras</h3>
            <p>Indoor, outdoor &amp; Wi-Fi</p>
            <img src="images/cat-cctv.png" alt="">
          </a>
        </div>
        <div class="col">
          <a class="sn-cat reveal" href="search.php?cat=locker">
            <span class="off">Up to 5% off</span>
            <span class="arrow"><i class="fas fa-arrow-right"></i></span>
            <h3>Lockers &amp; vaults</h3>
            <p>Keypad safes for home &amp; office</p>
            <img src="images/cat-locker.png" alt="">
          </a>
        </div>
        <div class="col">
          <a class="sn-cat reveal" href="search.php?cat=package">
            <span class="off">Up to 70% off</span>
            <span class="arrow"><i class="fas fa-arrow-right"></i></span>
            <h3>Packages</h3>
            <p>Bundles with installation</p>
            <img src="images/cat-package.png" alt="">
          </a>
        </div>
        <div class="col">
          <a class="sn-cat reveal" href="https://www.google.com/maps/search/?api=1&query=Navana+Zohura+Square+Kazi+Nazrul+Islam+Avenue+Dhaka" target="_blank" rel="noopener">
            <span class="off">Visit us</span>
            <span class="arrow"><i class="fas fa-arrow-right"></i></span>
            <h3>Our store</h3>
            <p>Kazi Nazrul Islam Ave, Dhaka</p>
            <img src="images/cat-store.png" alt="">
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Products you might like ===== -->
  <section class="sn-section pt-0">
    <div class="container">
      <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4 reveal">
        <div>
          <span class="sn-eyebrow">Hand-picked</span>
          <h2 class="sn-h2 mb-0">Products you might like</h2>
        </div>
        <a href="search.php?cat=package" class="btn btn-sn-ghost">See packages <i class="fas fa-arrow-right ms-1"></i></a>
      </div>
      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
        <?php
        $data = $all;
        $num = is_array($data) ? sizeof($data) : 0;
        for ($i = 0; $i < $num; $i++) {
          $item = $data[$i];
          include "includes/product_card.php";
          if ($i == 7) {
            break;
          }
        }
        ?>
      </div>
    </div>
  </section>

  <!-- ===== Call to action ===== -->
  <section class="pb-2">
    <div class="container">
      <div class="sn-pagehead reveal" style="border-radius:26px; padding:2.6rem 2rem;">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
          <div>
            <h2 class="fw-bold mb-1" style="letter-spacing:-.02em">Not sure what you need?</h2>
            <p>Our packages bundle cameras, safes and installation, so you're covered from day one.</p>
          </div>
          <a href="search.php?cat=package" class="btn btn-sn btn-lg">Browse packages <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <?php
  include "includes/footer.php"
  ?>
</body>

</html>
