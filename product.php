<?php
include "includes/head.php"
?>

<body>
  <?php
  include "includes/header.php";
  $data = get_item();
  add_cart($_SESSION['item_id']);

  $cat_names = array('cctv' => 'CCTV cameras', 'locker' => 'Lockers & vaults', 'package' => 'Packages');
  $p_cat = $data[0]['item_cat'];
  $p_cat_label = isset($cat_names[$p_cat]) ? $cat_names[$p_cat] : ucfirst($p_cat);
  $p_free = $data[0]['item_price'] >= 200;
  ?>

  <div class="bg-white border-bottom">
    <div class="container py-3">
      <div class="sn-crumb" style="color:var(--sn-muted)">
        <a href="index.php" style="color:var(--sn-muted)">Home</a> <span class="mx-2">/</span>
        <a href="search.php?cat=<?php echo $p_cat ?>" style="color:var(--sn-muted)"><?php echo htmlspecialchars($p_cat_label) ?></a> <span class="mx-2">/</span>
        <strong class="text-dark"><?php echo $data[0]['item_title'] ?></strong>
      </div>
    </div>
  </div>

  <section class="sn-section pt-5">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-6">
          <div class="sn-gallery reveal">
            <img src="images/<?php echo $data[0]['item_image'] ?>" alt="<?php echo $data[0]['item_title'] ?>">
          </div>
        </div>

        <div class="col-lg-6 sn-detail">
          <div class="reveal">
            <span class="sn-eyebrow"><?php echo $data[0]['item_brand'] ?></span>
            <h1 class="mt-3"><?php echo $data[0]['item_title'] ?></h1>
            <p class="text-secondary" style="font-size:1.02rem; line-height:1.7"><?php echo $data[0]['item_details'] ?></p>

            <div class="d-flex align-items-center gap-3 my-4">
              <div class="sn-price-lg">৳<?php echo $data[0]['item_price'] ?><span> /day</span></div>
              <?php if ($data[0]['item_quantity'] > 0) { ?>
                <span class="sn-pill-stock in"><span class="dot"></span> In stock</span>
              <?php } else { ?>
                <span class="sn-pill-stock out"><span class="dot"></span> Out of stock</span>
              <?php } ?>
            </div>

            <?php
            if ($data[0]['item_quantity'] > 0) {
            ?>
              <form action="product.php" method="GET" class="d-flex flex-wrap align-items-center gap-3 mb-4">
                <div class="sn-qty">
                  <button type="button" data-step="-1" aria-label="Decrease">&minus;</button>
                  <input type="number" min="1" max="<?php echo $data[0]['item_quantity'] ?>" name="quantity" value="1" aria-label="Quantity">
                  <button type="button" data-step="1" aria-label="Increase">+</button>
                </div>
                <button name="cart" type="submit" class="btn btn-sn btn-lg"><i class="fas fa-cart-plus me-2"></i>Add to cart</button>
              </form>
            <?php
            } else {
            ?>
              <form action="product.php" method="GET" class="d-flex flex-wrap align-items-center gap-3 mb-4">
                <div class="sn-qty">
                  <button type="button" disabled>&minus;</button>
                  <input disabled type="number" name="quantity" value="0" aria-label="Quantity">
                  <button type="button" disabled>+</button>
                </div>
                <button type="button" class="btn btn-secondary btn-lg" disabled>Out of stock</button>
              </form>
            <?php
            }
            ?>

            <div class="sn-perks mb-4">
              <div class="sn-perk"><i class="fas fa-truck"></i><b><?php echo $p_free ? 'Free delivery' : '৳40 delivery' ?></b><?php echo $p_free ? 'On this item' : 'Free over ৳200' ?></div>
              <div class="sn-perk"><i class="fas fa-shield-alt"></i><b>Genuine brand</b>Verified seller</div>
              <div class="sn-perk"><i class="fas fa-mobile-alt"></i><b>Mobile payment</b>bKash, Nagad, Rocket</div>
            </div>

            <ul class="nav sn-tabs border-bottom" id="pills-tab" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pills-home-tab" data-bs-toggle="tab" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Delivery information</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-profile-tab" data-bs-toggle="tab" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Specifications</button>
              </li>
            </ul>
            <div class="tab-content pt-3" id="pills-tabContent">
              <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                <p class="mb-0"><i class="fas fa-map-marker-alt me-2" style="color:#b7791f"></i>
                  <?php
                  if (isset($_SESSION['user_id'])) {
                    $user = get_user($_SESSION['user_id']);
                    echo $user[0]['user_address'];
                  } else {
                    echo "Store";
                  }
                  ?>
                </p>
              </div>
              <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                <table class="sn-spec">
                  <tbody>
                    <tr>
                      <td>Brand</td>
                      <td><?php echo $data[0]['item_brand'] ?></td>
                    </tr>
                    <tr>
                      <td>Category</td>
                      <td><?php echo htmlspecialchars($p_cat_label) ?></td>
                    </tr>
                    <tr>
                      <td>Delivery fee</td>
                      <?php if ($data[0]['item_price'] >= 200) {
                        echo "<td>FREE</td>";
                      } else {
                        echo "<td>৳40</td>";
                      }
                      ?>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php
  include "includes/footer.php"
  ?>
</body>

</html>
