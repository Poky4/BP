<?php 
ob_start();
session_start(); 
?>
<?php include 'gtm.php'; ?>
<!doctype html>
<html class="h-100" lang="en">
<?php
include 'db.php';
$_POST = Arrayhtmlspecialchars($_POST);
$_GET = Arrayhtmlspecialchars($_GET);


if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (isset($_POST['redeemDiscountCode']) || isset($_POST['removeFromCart'])) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('CSRF útok detekován');
    }
    $_POST = Arrayhtmlspecialchars($_POST);
    // ... zbytek kódu ...
}
?>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
  <meta name="description" content="Drackov webpage">
  <link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="img/icons/drackov logo icon.png">
  <link rel="icon" type="image/png" sizes="16x16" href="img/icons/drackov logo icon.png">
  <link rel="icon" type="image/png" sizes="96x96" href="img/icons/drackov logo icon.png">
  <meta name="author" content="Ondřej Pokorný">
  <meta name="HandheldFriendly" content="true">
  <title>Dráčkov | Košík</title>
  <link rel="stylesheet" href="css/theme.css">
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>


  <!-- ppl widget -->
  <link rel="stylesheet" href="https://www.ppl.cz/sources/map/main.css">
  <script type="text/javascript" src="https://www.ppl.cz/sources/map/main.js" async></script>


  <style>
    /* Prevent horizontal scrolling on the whole page */
    html, body {
      max-width: 100%;
      overflow-x: hidden;
    }

    /* Allow scrolling only inside the table */
    .table-responsive {
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
    }

    /* inter-300 - latin */
    @font-face {
      font-family: 'Inter';
      font-style: normal;
      font-weight: 300;
      font-display: swap;
      src: local(''),
        url('fonts/inter-v12-latin-300.woff2') format('woff2'),
        /* Chrome 26+, Opera 23+, Firefox 39+ */
        url('fonts/inter-v12-latin-300.woff') format('woff');
      /* Chrome 6+, Firefox 3.6+, IE 9+, Safari 5.1+ */
    }

    /* inter-400 - latin */
    @font-face {
      font-family: 'Inter';
      font-style: normal;
      font-weight: 400;
      font-display: swap;
      src: local(''),
        url('fonts/inter-v12-latin-regular.woff2') format('woff2'),
        /* Chrome 26+, Opera 23+, Firefox 39+ */
        url('fonts/inter-v12-latin-regular.woff') format('woff');
      /* Chrome 6+, Firefox 3.6+, IE 9+, Safari 5.1+ */
    }

    @font-face {
      font-family: 'Inter';
      font-style: normal;
      font-weight: 500;
      font-display: swap;
      src: local(''),
        url('fonts/inter-v12-latin-500.woff2') format('woff2'),
        /* Chrome 26+, Opera 23+, Firefox 39+ */
        url('fonts/inter-v12-latin-500.woff') format('woff');
      /* Chrome 6+, Firefox 3.6+, IE 9+, Safari 5.1+ */
    }

    @font-face {
      font-family: 'Inter';
      font-style: normal;
      font-weight: 700;
      font-display: swap;
      src: local(''),
        url('fonts/inter-v12-latin-700.woff2') format('woff2'),
        /* Chrome 26+, Opera 23+, Firefox 39+ */
        url('fonts/inter-v12-latin-700.woff') format('woff');
      /* Chrome 6+, Firefox 3.6+, IE 9+, Safari 5.1+ */
    }
  </style>

  <style>
    /* PPL full-screen overlay (clean, true fullscreen) */
    .ppl-overlay {
      position: fixed;
      inset: 0; /* top:0; right:0; bottom:0; left:0 */
      z-index: 1050;
      background: rgba(0,0,0,0.9);
      display: none;
    }
    .ppl-overlay-inner {
      position: absolute;
      inset: 0;
      background: #111;
    }
    .ppl-overlay-inner #ppl-parcelshop-map {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100% !important;
      min-height: 100% !important;
    }
    /* ensure iframe fills container exactly */
    #ppl-parcelshop-map iframe { position: absolute; inset: 0; width: 100%; height: 100% !important; border: 0; display: block; }

    /* Minor spacing under PPL selection */
    .ppl-selector-value { margin-top: .5rem; margin-bottom: .25rem; }
  </style>


  <?php

  if (isset($_POST["emptyCart"])) {
    header("location:cart.php");
    unset($_SESSION["cart"]);
    unset($_SESSION["discount"]);
  }

  if (isset($_POST["removeFromCart"])) {
    $_POST = Arrayhtmlspecialchars($_POST);
    $productKey = $_POST["removeFromCart"];  // Toto bude buď "produkt" nebo "produkt|varianta"
    unset($_SESSION["cart"][$productKey]);
    header("Location: cart.php");
  }

  $discountMessage = false;
  if (isset($_POST["redeemDiscountCode"])) {
    $_POST = Arrayhtmlspecialchars($_POST);
    $discount = selectSingleDiscountCode($pdo, $_POST["discountCode"]);
    if ($discount == NULL) {
      $discountMessage = "wrong";
    } else {
      $discountMessage = "success";
      $_SESSION["discount"] = $discount[0]["Discount"];
      $_SESSION["discountCode"] = $discount[0]["Code"];
    }
  }

  // Logic pro přesměrování přesunuta nahoru
  ?>
</head>

<body class="bg-black text-white mt-0" data-bs-spy="scroll" data-bs-target="#navScroll">

  <nav id="navScroll" class="navbar navbar-expand-lg navbar-dark bg-black fixed-top px-vw-5" tabindex="0">
    <div class="container-fluid">
      <div class="col-12 col-md-auto text-center">
        <a class="navbar-brand pe-md-4 fs-4 col-12 col-md-auto text-center" href="index.php">
          <img src="img/icons/drackov logo white.png" width="40" height="40" fill="currentColor" class="bi bi-stack"
            viewBox="0 0 16 16">
          <span class="ms-md-1 mt-1 fw-bolder me-md-5">Dráčkov</span>
        </a>
        <button class="navbar-toggler " type="button" data-toggle="collapse" data-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>
      <div class="collapse navbar-collapse text-center" id="navbarNavAltMarkup">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0 list-group">
          <li class="nav-item active">
            <a class="nav-link fs-5 active" href="index.php" aria-label="Domovská stránka">
              Domů
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link fs-5" href="products.php" aria-label="Produkty">
              Produkty
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link fs-5" href="info.php" aria-label="Informace o obchodu">
              Info
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link fs-5" href="cart.php" aria-label="košík">
              Košík <?php if (isset($_SESSION["cart"])) {
                      echo "(" . sizeof($_SESSION["cart"]) . ")";
                    } else {
                      echo "(0)";
                    } ?>
            </a>
          </li>
          <?php if (isset($_SESSION["User"])): ?>
            <?php if ($_SESSION["User"]["Admin"] == 1): ?>
              <li class="nav-item">
                <a class="nav-link fs-5 text-success" href="admin.php" aria-label="Admin panel">
                  Admin panel
                </a>
              </li>
            <?php endif; ?>
          <?php endif; ?>
        </ul>


        <?php if (isset($_SESSION["User"])): ?>
          <small>Uživatel: <?= $_SESSION["User"]["Name"] ?></small>
          <a href="logout.php" aria-label="logout" class="btn text-secondary m-2">
            <small><u>Odhlásit se</u></small>
          </a>
        <?php else: ?>
          <a href="login.php" aria-label="login" class="btn btn-outline-light m-1">
            <small>Přihlásit se</small>
          </a>
          <a href="register.php" aria-label="register" class="btn btn-outline-light m-1">
            <small>Registrovat</small>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <main>
    <?php if (!isset($_SESSION["cart"]) || $_SESSION["cart"] == NULL): ?>
      <div class="container">
        <div class="row d-flex justify-content-center py-vh-5 pb-0">
          <div class="col-12">
            <div class="row">
              <div class="col-12 py-vh-5">
                <h1 class="display-1 fw-bold" data-aos="fade-up">Váš košík je prázdný.
                </h1>
                <h3 class=" border-top pt-5 mt-5" data-aos="fade-up">První ho naplňte pomocí jednoho z odkazů níže:
                </h3>
                <h3 class="pt-3" data-aos="fade-up"><a class="btn btn-light btn-xl" href="index.php">Domů
                  </a><a class=" btn-success btn btn-xl m-3" href="products.php">Produkty
                  </a>
                </h3>
              </div>
            </div>
          </div>
        </div>

      </div>

    <?php else: ?>
      <div class="container">
        <div class="row d-flex justify-content-center py-vh-5 pb-0">
          <div class="col-12 col-lg-10 col-xl-8">
            <div class="row">
              <div class="col-12 pt-3">
                <h1 class="display-1 fw-bold lead border-bottom pt-3">Košík
                </h1>
              </div>
            </div>
          </div>

          <div class="row d-flex align-items-start justify-content-center py-vh-1 text-muted " data-aos="fade-up">
            <div class="col-12 col-lg-10 col-xl-9">
              <div class="p-5 small bg-gray-900 rounded-5 ">
                <div class="table-responsive">
                  <table class="table table-dark">
                    <thead>
                      <tr>
                        <th scope="col">Obrázek</th>
                        <th scope="col">Jméno</th>
                        <th scope="col">Počet</th>
                        <th scope="col">Cena</th>
                        <th scope="col">Celkem</th>
                        <th scope="col"></th>
                      </tr>
                    </thead>
                    <tbody class="align-middle">
                      <?php
                      $cartSum = 0;
                      foreach ($_SESSION["cart"] as $productKey => $quantity):
                        
                        $parts = explode('|', $productKey);
                        $productName = $parts[0];
                        $variant = isset($parts[1]) ? $parts[1] : null;
                        
                        $product = selectSingleProduct($pdo, $productName)[0];
                        $cartSum += $product["Price"] * $quantity;
                      ?>
                        <tr>
                          <td>
                            <img src="img/products/<?= $product["Img"] ?>" 
                                 alt="<?= $productName ?>" 
                                 class="img-fluid rounded-4 shadow-sm"
                                 style="max-width: 100px; width: auto; height: auto;">
                          </td>
                          <td>
                            <a href="produkt.php?dracek=<?= urlencode($productName) ?>" class="text-light">
                              <?= $productName ?>
                            </a>
                            <?php if ($variant): ?>
                              <br>
                              <small class="text-secondary"><?= $variant ?></small>
                            <?php endif; ?>
                          </td>
                          <td><?= $quantity ?></td>
                          <td><?= $product["Price"] ?> Kč</td>
                          <td><?= $product["Price"] * $quantity ?> Kč</td>
                          <td>
                            <form method="post">
                              <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                              <button type="submit" name="removeFromCart" value="<?= $productKey ?>" class="btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="red" class="bi bi-trash" viewBox="0 0 16 16">
                                  <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                                  <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                                </svg>
                              </button>
                            </form>
                          </td>
                        </tr>
                      <?php endforeach;
                      if (isset($_SESSION["discount"])) {
                        $priceDiscount = ($cartSum / 100) * $_SESSION["discount"];
                      } else {
                        $priceDiscount = 0;
                      }
                      $cartSum = $cartSum - $priceDiscount;
                      ?>
                      <tr>
                        <th scope="row">Sleva <?php if(isset($_SESSION["discount"])){ echo "(" .$_SESSION["discount"] . "%)"; } ?>:  </th>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>- <?= $priceDiscount ?> Kč</td>
                        <td></td>
                      </tr>
                      <tr>
                        <th scope="row">Celkem: </th>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td><?= $cartSum ?> Kč</td>
                        <td></td>
                      </tr>

                    </tbody>
                  </table>
                </div>
                <form method="post">
                  <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                  <div class="col-lg-4 mt-2">
                    <button type="submit" name="emptyCart" class="btn btn-dark btn-lg bg-gray-800"><small>Vyprázdnit košík</small></button>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <div class="row d-flex align-items-start justify-content-center py-vh-1 text-muted " data-aos="fade-up">
            <div class="col-12 col-lg-10 col-xl-9">
              <div class="p-5 small bg-gray-900 rounded-5 ">
                <form class="row" method="POST">
                  <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                  <div class="col-12">
                    <label for="discountCode" class="form-label">Uplatnit slevový kód</label>
                  </div>
                  <div class="col-8 pe-0">
                    <input type="text" name="discountCode" class="form-control form-control-lg border-dark bg-gray-800" id="discountCode"
                      aria-describedby="discountCode">
                  </div>
                  <div class="col-4 ps-2 d-flex align-items-center">
                    <button type="submit" name="redeemDiscountCode" class="btn btn-lg rounded-3 mx-auto mx-lg-0 d-flex align-items-center justify-content-center bg-gray-800 text-white border-0" style="width: 80%; height: 100%; --bs-btn-hover-bg: var(--bs-gray-800); --bs-btn-hover-border-color: var(--bs-gray-800); --bs-btn-active-bg: var(--bs-gray-800); --bs-btn-active-border-color: var(--bs-gray-800);">
                      <span class="fw-bold small d-none d-lg-inline">Uplatnit</span>
                      <span class="small d-inline d-lg-none" style="font-size: 0.8rem;">Uplatnit</span>
                    </button>
                  </div>
                  <div class="mt-2 mx-2">

                    <?php if ($discountMessage == "success") :
                    ?>
                      <h6 class="text-success">Váš kód byl úspěšně uplatněn.</h6>
                    <?php elseif ($discountMessage == "wrong") :
                    ?>
                      <h6 class="text-danger">Zadali jste nesprávný slevový kód.</h6>
                    <?php endif;
                    ?>
                  </div>

                </form>
              </div>
            </div>
          </div>
          <form method="POST" action="personalInformation" class="row d-flex align-items-start justify-content-center py-vh-1 text-muted" data-aos="fade-up">
            <input type="hidden" name="actionCart" value="1">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <div class="col-12 col-xl-9">
              <div class="row g-4">
                <div class="col-12 col-lg-6">
                  <div class="p-5 small bg-gray-900 rounded-5" data-aos="fade-right">
                    <h2 class="text-light">Doprava</h2>
                    <?php if ($cartSum >= 1000): ?>
                      <div class="progress mt-4 rounded-5">
                        <div class="progress-bar bg-success text-dark rounded-0" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">1000 kč / 1000 Kč</div>
                      </div>
                      <h5 class="h6 text-success text-center mt-2">Dopravu máte zdarma.</h5>
                    <?php else:
                      $freeShipmentRemaining = 1000 - $cartSum;
                      $freeShipmentPercentage = $cartSum / 10;
                    ?>
                      <div class="progress mt-4 rounded-5">
                        <div class="progress-bar bg-warning text-dark rounded-0" role="progressbar" style="width: <?= $freeShipmentPercentage ?>%" aria-valuenow="<?= $freeShipmentPercentage ?>" aria-valuemin="0" aria-valuemax="100"></div>
                      </div>
                      <h5 class="h6 text-secnodary text-center mt-2">Nakupte ještě za <?= 1000 - $cartSum ?> Kč a dopravu máte zdarma.</h5>
                    <?php endif; ?>
                    <div class="form-check mt-4 p-2">
                      <input class="form-check-input" type="radio" name="shipment-options" id="shipment-options-ppl" value="ppl_parcelshop">
                      <label class="form-check-label d-flex align-items-center" for="shipment-options-ppl">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="white" class="bi bi-box-seam" viewBox="0 0 16 16">
                          <path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5l2.404.961L10.404 2zm3.564 1.426L5.596 5 8 5.961 14.154 3.5zm3.25 1.7-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923zM7.443.184a1.5 1.5 0 0 1 1.114 0l7.129 2.852A.5.5 0 0 1 16 3.5v8.662a1 1 0 0 1-.629.928l-7.185 2.874a.5.5 0 0 1-.372 0L.63 13.09a1 1 0 0 1-.63-.928V3.5a.5.5 0 0 1 .314-.464z" />
                        </svg>
                        <span class="ms-2">
                          <?php if ($cartSum >= 1000): ?>
                            PPL ParcelShop / Box - Zdarma
                          <?php else: ?>
                            PPL ParcelShop / Box - 79 Kč
                          <?php endif; ?>
                        </span>
                      </label>
                      <div class="ppl-selector-value"></div>
                      <input type="hidden" class="pplParcelshop" name="pplParcelshop" value="" />
                      <!-- ppl overlay -->
                      <div class="ppl-overlay" id="pplOverlay">
                        <div class="ppl-overlay-inner">
                          <div id="ppl-parcelshop-map" data-country="cz" data-countries="cz" data-language="cs" data-mode="default"></div>
                        </div>
                      </div>
                    </div>

                    <div class="form-check  p-2">
                      <input class="form-check-input" onclick="Packeta.Widget.pick(packetaApiKey, showSelectedPickupPoint, packetaOptions)" type="radio" name="shipment-options" id="shipment-options1" value="zasilkovna">
                      <label class="form-check-label d-flex align-items-center" for="shipment-options1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="white" class="bi bi-box-seam" viewBox="0 0 16 16">
                          <path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5l2.404.961L10.404 2zm3.564 1.426L5.596 5 8 5.961 14.154 3.5zm3.25 1.7-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923zM7.443.184a1.5 1.5 0 0 1 1.114 0l7.129 2.852A.5.5 0 0 1 16 3.5v8.662a1 1 0 0 1-.629.928l-7.185 2.874a.5.5 0 0 1-.372 0L.63 13.09a1 1 0 0 1-.63-.928V3.5a.5.5 0 0 1 .314-.464z" />
                        </svg>
                        <span class="ms-2">
                        <?php if ($cartSum >= 1000): ?>
                          Zásilkovna - Zdarma
                        <?php else: ?>
                          Zásilkovna - 90 Kč
                        <?php endif; ?>
                        </span>
                        <input type="hidden" class="zasilkovnaButton" name="zasilkovna" value="" />
                      </label>
                      <div class="packeta-selector-value"></div>
                    </div>
                    <div class="form-check p-2">
                      <input class="form-check-input" type="radio" name="shipment-options" id="shipment-options3" value="home">
                      <label class="form-check-label d-flex align-items-center" for="shipment-options3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="white" class="bi bi-house-door" viewBox="0 0 16 16">
                          <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM2.5 14V7.707l5.5-5.5 5.5 5.5V14H10v-4a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5v4z" />
                        </svg>
                        <span class="ms-2">
                        <?php if ($cartSum >= 1000): ?>
                          Doručení na adresu - Zdarma
                        <?php else: ?>
                          Doručení na adresu - 109 Kč
                        <?php endif; ?>
                        </span>
                      </label>
                    </div>
                    <div class="form-check p-2">
                      <input class="form-check-input" type="radio" name="shipment-options" id="shipment-options4" value="pickup">
                      <label class="form-check-label d-flex align-items-center" for="shipment-options4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="white" class="bi bi-shop" viewBox="0 0 16 16">
                          <path d="M2.97 1.35A1 1 0 0 1 3.73 1h8.54a1 1 0 0 1 .76.35l2.609 3.044A1.5 1.5 0 0 1 16 5.37v.255a2.375 2.375 0 0 1-4.25 1.458A2.37 2.37 0 0 1 9.875 8 2.37 2.37 0 0 1 8 7.083 2.37 2.37 0 0 1 6.125 8a2.37 2.37 0 0 1-1.875-.917A2.375 2.375 0 0 1 0 5.625V5.37a1.5 1.5 0 0 1 .361-.976zm1.78 4.275a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 1 0 2.75 0V5.37a.5.5 0 0 0-.12-.325L12.27 2H3.73L1.12 5.045A.5.5 0 0 0 1 5.37v.255a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0M1.5 8.5A.5.5 0 0 1 2 9v6h1v-5a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v5h6V9a.5.5 0 0 1 1 0v6h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1V9a.5.5 0 0 1 .5-.5M4 15h3v-5H4zm5-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1zm3 0h-2v3h2z" />
                        </svg>
                        <span class="ms-2">Osobní odběr - Zdarma</span>
                      </label>
                    </div>


                    <script src="https://widget.packeta.com/v6/www/js/library.js"></script>

                    <script>
                      const packetaApiKey = '1419d2a5ed86f4b7';

                      const packetaOptions = {
                        country: "cz",
                        language: "cs",
                        valueFormat: "street,city",
                        view: "modal"
                      };

                      false

                      function showSelectedPickupPoint(point) {
                        const saveElement = document.querySelector(".packeta-selector-value");
                        const zasilkovnaButton = document.querySelector(".zasilkovnaButton");

                        saveElement.innerText = '';
                        zasilkovnaButton.value = '';
                        if (point) {
                          saveElement.innerText = point.formatedValue;
                          zasilkovnaButton.value = point.formatedValue;
                        }
                      }
                    </script>
                  </div>
                </div>
                <div class="col-12 col-lg-6">
                  <div class="p-5 small bg-gray-900 rounded-5" data-aos="fade-left">
                    <h2 class="text-light">Platba</h2>
                    <div class="form-check p-2">
                      <input class="form-check-input" type="radio" name="payment-options" id="payment1" value="Kartou">
                      <label class="form-check-label" for="payment1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="white" class="bi bi-credit-card" viewBox="0 0 16 16">
                          <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v1h14V4a1 1 0 0 0-1-1zm13 4H1v5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1z" />
                          <path d="M2 10a1 1 0 0 1 1-1h1a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z" />
                        </svg>
                        Platba kartou
                      </label>
                    </div>
                    <div class="form-check p-2 ">
                      <input class="form-check-input" type="radio" name="payment-options" id="payment4" value="Převodem">
                      <label class="form-check-label" for="payment4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="white" class="bi bi-qr-code-scan" viewBox="0 0 16 16">
                          <path d="M0 .5A.5.5 0 0 1 .5 0h3a.5.5 0 0 1 0 1H1v2.5a.5.5 0 0 1-1 0zm12 0a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-1 0V1h-2.5a.5.5 0 0 1-.5-.5M.5 12a.5.5 0 0 1 .5.5V15h2.5a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5v-3a.5.5 0 0 1 .5-.5m15 0a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1 0-1H15v-2.5a.5.5 0 0 1 .5-.5M4 4h1v1H4z" />
                          <path d="M7 2H2v5h5zM3 3h3v3H3zm2 8H4v1h1z" />
                          <path d="M7 9H2v5h5zm-4 1h3v3H3zm8-6h1v1h-1z" />
                          <path d="M9 2h5v5H9zm1 1v3h3V3zM8 8v2h1v1H8v1h2v-2h1v2h1v-1h2v-1h-3V8zm2 2H9V9h1zm4 2h-1v1h-2v1h3zm-4 2v-1H8v1z" />
                          <path d="M12 9h2V8h-2z" />
                        </svg>
                        Platba převodem
                      </label>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row mt-4">
                <div class="col-12">
                  <input type="hidden" name="confirmCart" value="1">
                  <button type="submit" class="btn btn-success btn-xl float-end">Pokračovat</button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    <?php endif; ?>
  </main>

  <footer class="bg-black border-top border-dark">
    <div class="container py-vh-4 text-secondary fw-lighter">
      <div class="row">
        <div class="col-12 col-lg-5 py-4 text-center text-lg-start">
          <a class="navbar-brand pe-md-4 fs-4 col-12 col-md-auto text-center" href="index.php">
            <img width="30" height="30" class="bi bi-stack" viewBox="0 0 16 16" src="img/icons/drackov logo white.png">
            <span class="ms-md-1 mt-1 fw-bolder me-md-5">Dráčkov</span>
          </a>

        </div>
        <div class="col border-end border-dark">
          <span class="h6">Odkazy</span>
          <ul class="nav flex-column">
            <li class="nav-item">
              <a href="index.php" class="link-fancy link-fancy-light">Domů</a>
            </li>
            <li class="nav-item">
              <a href="products.php" class="link-fancy link-fancy-light">Produkty</a>
            </li>

            <li class="nav-item">
              <a href="cart.php" class="link-fancy link-fancy-light">Košík</a>
            </li>
            <li class="nav-item">
              <a href="profile.php" class="link-fancy link-fancy-light">Uživatelský Profil</a>
            </li>
          </ul>
        </div>
        <div class="col border-end border-dark">
          <span class="h6">Informace</span>
          <ul class="nav flex-column">
            <li class="nav-item">
              <a href="info.php#contact" class="link-fancy link-fancy-light">Kontakt</a>
            </li>
            <li class="nav-item">
              <a href="info.php#legal-documents" class="link-fancy link-fancy-light">Ochrana údajů</a>
            </li>
            <li class="nav-item">
              <a href="info.php#legal-documents" class="link-fancy link-fancy-light">Reklamační řád</a>
            </li>
            <li class="nav-item">
              <a href="info.php#legal-documents" class="link-fancy link-fancy-light">Smluvní podmínky</a>
            </li>
          </ul>
        </div>
        <div class="col">
          <span class="h6">Kontakty</span>
          <ul class="nav flex-column">
            <li class="nav-item">
              <p class="link-fancy link-fancy-light mb-0">info@drackov.cz</a>
            </li>
            <br>
            <li class="nav-item">
              <p class="link-fancy link-fancy-light  mb-0">+420 777 324 235</a>
            </li>
            <li class="nav-item">
              <p class="link-fancy link-fancy-light  mb-0">+420 774 599 235</a>
            </li>


          </ul>
        </div>
      </div>
    </div>
    <div class="container text-center small py-vh-2 border-top border-dark">
            Vytvořil <a href="https://www.instagram.com/mikinavlete/" class="link-fancy link-fancy-light" target="_blank">Ondřej Pokorný</a> 
            <span class="text-secondary ms-2 opacity-50">| S využitím <a href="https://templatedeck.com/templates/klar" class="text-secondary text-decoration-none" target="_blank">Klar</a></span>
        </div>
  </footer>








  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/aos.js"></script>
  <script>
    AOS.init({
      duration: 800,
    });
  </script>
  <script>
    let scrollpos = window.scrollY
    const header = document.querySelector(".navbar")
    const header_height = header.offsetHeight

    const add_class_on_scroll = () => header.classList.add("scrolled", "shadow-sm")
    const remove_class_on_scroll = () => header.classList.remove("scrolled", "shadow-sm")

    window.addEventListener('scroll', function() {
      scrollpos = window.scrollY;

      if (scrollpos >= header_height) {
        add_class_on_scroll()
      } else {
        remove_class_on_scroll()
      }
    })
  </script>
  <script src="js/imageZoom.js"></script>
  <script src="js/imageSlider.js"></script>

  <!-- ppl handler -->
  <script>
    (function() {
      function openOverlay() {
        var overlay = document.getElementById('pplOverlay');
        if (overlay) overlay.style.display = 'block';
        document.body.style.overflow = 'hidden';
      }
      function closeOverlay() {
        var overlay = document.getElementById('pplOverlay');
        if (overlay) overlay.style.display = 'none';
        document.body.style.overflow = '';
      }

      window.addEventListener('load', function() {
        var radioPpl = document.getElementById('shipment-options-ppl');
        if (radioPpl) radioPpl.addEventListener('change', function() {
          if (radioPpl.checked) {
            openOverlay();
          }
        });
        var overlay = document.getElementById('pplOverlay');
        if (overlay) overlay.addEventListener('click', function(e) {
          if (e.target === overlay) closeOverlay();
        });
        document.addEventListener('keydown', function(e) {
          if (e.key === 'Escape') closeOverlay();
        });
      });
    })();

    // ppl listener
    window.addEventListener('message', function(event) {
      if (event.data && event.data.event === 'pplPickupPointSelected') {
        const selectedPoint = event.data.point;
        // handle selected point
        const saveElement = document.querySelector('.ppl-selector-value');
        const pplHidden = document.querySelector('.pplParcelshop');
        if (selectedPoint && saveElement && pplHidden) {
          const text = `${selectedPoint.name || ''}, ${selectedPoint.address || ''}`.trim();
          saveElement.innerText = text;
          pplHidden.value = text;
        }
        // close
        const overlay = document.getElementById('pplOverlay');
        if (overlay) overlay.style.display = 'none';
        document.body.style.overflow = '';
      }
    });

    // custom event listener
    document.addEventListener("ppl-parcelshop-map", function(event) {
      const detail = event.detail || {};
      const point = detail.point || detail.selectedPoint || detail;
      const name = (point && (point.name || point.shopName)) || '';
      const city = (point && (point.city || (point.address && point.address.city) || point.addressCity)) || '';
      const saveElement = document.querySelector('.ppl-selector-value');
      const pplHidden = document.querySelector('.pplParcelshop');
      if (saveElement && pplHidden && (name || city)) {
        const text = city ? (name + ', ' + city) : name;
        saveElement.innerText = text;
        pplHidden.value = text;
      }
      // close
      const overlay = document.getElementById('pplOverlay');
      if (overlay) overlay.style.display = 'none';
      document.body.style.overflow = '';
    });

  </script>

</body>

</html>