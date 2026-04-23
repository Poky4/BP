<?php session_start(); ?>
<?php include 'gtm.php'; ?>
<!doctype html>
<html class="h-100" lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
  <meta name="description" content="Nakupte 3D draky z přírodních materiálů. Kvalitní a ekologické produkty.">
  <meta name="keywords" content="3D draci, ekologické produkty, rodinný obchod, draci, 3D Hračky, 3D tisk">
  <link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="img/icons/drackov logo icon rounded.png">
  <link rel="icon" type="image/png" sizes="16x16" href="img/icons/drackov logo icon rounded.png">
  <link rel="icon" type="image/png" sizes="96x96" href="img/icons/drackov logo icon rounded.png">
  <meta name="author" content="Ondřej Pokorný">
  <meta name="HandheldFriendly" content="true">
  <title>Dráčkov | 3D draci - Kvalitní a ekologické produkty</title>
  <link rel="stylesheet" href="css/theme.css">
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

  <style>
    /* fix scrolling */
    html, body {
      max-width: 100%;
      overflow-x: hidden;
      position: relative;
    }

    body.loading {
      overflow: hidden !important;
    }

    .container-fluid {
      padding-left: 15px;
      padding-right: 15px;
      overflow: visible;
    }

    @media (max-width: 768px) {
      .row {
        margin-left: 0;
        margin-right: 0;
      }
      
      [class*="col-"] {
        padding-left: 10px;
        padding-right: 10px;
      }

      .px-vw-5 {
        padding-left: 15px !important;
        padding-right: 15px !important;
      }

      .bg-cover {
        overflow: visible;
      }
    }

    /* loading */


.loading-screen {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background-color: #000;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    opacity: 1;
    transition: opacity 0.3s ease-out;
}
.loading-screen.fade-out {
    opacity: 0;
}
.loading-logo {
    width: 40px;
    height: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    animation: pulse 1.5s ease-in-out infinite;
}
.loading-logo img {
    width: 100%;
    height: 100%;
}
@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
    100% {
        transform: scale(1);
    }
}
/* loading styles */
.loading-screen {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: black;
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
  transition: opacity 0.5s ease-out;
}

.loading-logo {
  width: 100px;
  height: 100px;
  position: relative;
  animation: scaleLogo 2s ease-in-out forwards;
}

@media (max-width: 768px) {
    .loading-logo {
        width: 60px;
        height: 60px;
    }
}

.loading-logo svg {
  width: 100%;
  height: 100%;
}

.fluid-animation {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  height: 0;
  background: linear-gradient(to top, rgba(255,255,255,0.2), rgba(255,255,255,0));
  animation: fluidRise 2s ease-in-out forwards;
}

@keyframes scaleLogo {
  0% {
    transform: scale(0.5);
  }
  100% {
    transform: scale(1.5);
  }
}

@keyframes fluidRise {
  0% {
    height: 0;
  }
  100% {
    height: 100%;
  }
}

.main-content {
  opacity: 0;
  transition: opacity 0.5s ease-in;
}

.main-content.loaded {
  opacity: 1;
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

    /* banner styles */
    .bg-gradient-primary {
      background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
      border: 1px solid #444;
      box-shadow: inset 0 0 20px rgba(255, 255, 255, 0.05);
    }

    .badge.bg-success {
      background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
      border: none;
      font-weight: 600;
    }

    .badge.bg-danger {
      background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%) !important;
      border: none;
      font-weight: 600;
    }

    .btn-success {
      background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
      border: none;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-success:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
    }

    /* popup styles */
    .popup-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.8);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 10000;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .popup-overlay.active {
      pointer-events: auto;
    }

    .popup-content {
      background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
      border: 2px solid #333;
      border-radius: 25px;
      padding: 2.5rem;
      max-width: 900px;
      width: 90%;
      position: relative;
      box-shadow: 0 25px 80px rgba(0, 0, 0, 0.9);
    }

    .popup-close {
      position: absolute;
      top: 15px;
      right: 20px;
      background: none;
      border: none;
      color: #fff;
      font-size: 2rem;
      cursor: pointer;
      z-index: 10001;
      transition: color 0.3s ease;
    }

    .popup-close:hover {
      color: #999;
    }

    /* Slightly smaller CTA text in popup on desktop */
    .popup-content .mobile-btn {
      font-size: 0.95rem;
    }

    @media (max-width: 768px) {
      .popup-content {
        padding: 1.5rem;
        margin: 1rem;
        max-height: 90vh;
        overflow-y: auto;
        padding-bottom: 2rem;
      }
      
      .popup-content .row {
        flex-direction: column;
      }

      .popup-content .col-lg-7 {
        order: -1;
        margin-top: 2rem;
      }

      .popup-content .col-lg-5 {
        order: 1;
      }
      
      .popup-content .col-lg-6:first-child {
        margin-bottom: 1.5rem;
      }

      .popup-content img {
        height: 180px !important;
        object-fit: cover;
        width: 100%;
        border-radius: 15px;
        border: none !important;
      }

      .popup-content .btn {
        width: 100%;
        margin-top: 1rem;
        margin-bottom: 0.5rem;
        padding: 0.75rem 1.5rem;
        font-size: 1rem;
      }

      .popup-content .badge {
        font-size: 0.875rem !important;
        padding: 0.5rem 1rem !important;
      }

      .popup-content h2 {
        font-size: 1.5rem !important;
        margin-bottom: 1rem !important;
      }

      .popup-content p {
        font-size: 0.9rem !important;
        margin-bottom: 1rem !important;
      }

      .popup-content .d-flex.flex-wrap {
        margin-bottom: 1.5rem !important;
      }

      .popup-content .d-flex.flex-wrap .d-flex {
        margin-bottom: 0.5rem;
      }

      .popup-content .mobile-btn {
        position: sticky;
        bottom: 0;
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        border-radius: 15px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        z-index: 10;
        /* Slightly smaller CTA text on mobile */
        font-size: 0.9rem !important;
      }

      .popup-content .mobile-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
      }

      .popup-content .bg-gradient-primary {
        padding: 1rem !important;
        margin-bottom: 1rem;
        border: none !important;
      }

      .popup-content .position-relative {
        margin-bottom: 0;
      }
    }
  </style>

  <?php
  include 'db.php';
  $events = selectEvents($pdo);
  ?>

</head>

<body class="bg-black text-white mt-0" data-bs-spy="scroll" data-bs-target="#navScroll">
  
  <!-- Loading Screen -->
  <div class="loading-screen">
    <div class="loading-logo">
      <img src="img/icons/drackov logo icon.svg" alt="Loading Logo">
    </div>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <nav id="navScroll" class="navbar navbar-expand-lg navbar-dark bg-black fixed-top px-vw-5" tabindex="0">
      <div class="container-fluid">
        <div class="col-12 col-md-auto text-center">
          <a class="navbar-brand pe-md-4 fs-4 col-12 col-md-auto text-center" href="index.php" aria-label="Domovská stránka">
            <img src="img/icons/drackov logo white.png" width="40" height="40" alt="Logo Dráčkov" class="bi bi-stack"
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
              <a class="nav-link fs-5" href="products.php" aria-label="Zobrazit produkty">
                Produkty
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link fs-5" href="info.php" aria-label="Informace o obchodu">
                Info
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link fs-5" href="cart.php" aria-label="Zobrazit košík">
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
            <a href="logout.php" aria-label="Odhlásit se" class="btn text-secondary m-2">
              <small><u>Odhlásit se</u></small>
            </a>
          <?php else: ?>
            <a href="login.php" aria-label="Přihlásit se" class="btn btn-outline-light m-1">
              <small>Přihlásit se</small>
            </a>
            <a href="register.php" aria-label="Registrovat se" class="btn btn-outline-light m-1">
              <small>Registrovat</small>
            </a>
          <?php endif; ?>
        </div>
      </div>
    </nav>

    <main>
      <div class="w-100 overflow-hidden position-relative bg-black text-white" data-aos="fade">
        <div class="position-absolute w-100 h-100 bg-black opacity-75 top-0 start-0"></div>
        <div class="container py-vh-4 position-relative mt-5 px-vw-5 text-center">
          <div class="row d-flex align-items-center justify-content-center py-vh-5 rounded-5 shadow"> <!-- style="background-image: url('img/banners/banner4.jpg'); background-size: cover;"-->
            <div class="col-12 col-xl-10">
              <span class="h5 text-secondary fw-lighter">Dráčkov</span>
              <h1 class="display-huge mt-3 mb-3 lh-1">Malý obchod s velkým srdcem</h1>
            </div>
            <div class="col-12 col-xl-8">
              <p class="lead text-secondary">Vyberte si z naší jedinečné kolekce Draků. Nabízíme výrobky, které jinde
                nenajdete. Máme pestrý sortiment, kde si každý vybere.</p>
            </div>
            <div class="col-12 text-center">
              <a href="products.php" class="btn btn-xl btn-light" aria-label="Zobrazit všechny produkty">Produkty
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                  class="bi bi-arrow-right" viewBox="0 0 16 16">
                  <path fill-rule="evenodd"
                    d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z" />
                </svg>
              </a>
            </div>
          </div>
        </div>

      </div>




      <div class="w-100 position-relative bg-black text-white bg-cover d-none d-md-block">
        <div class="container-fluid px-vw-5">
          <div class="position-absolute w-100 h-50 bg-black bottom-0 start-0"></div>
          <div class="row d-flex align-items-center justify-content-center g-4">
            <div class="col-12 col-md-6 col-lg-4">
              <a href="./produkt.php?dracek=Enno">
                <img src="img/webp/print2.jpg" width="1116" height="1578" alt="Drak Enno"
                  class="img-fluid position-relative rounded-5 shadow" data-aos="fade-up" data-aos-duration="2000">
              </a>
            </div>
            <div class="col-12 col-lg-5">
              <a href="./produkt.php?dracek=Nami">
                <img src="img/webp/printing.jpg" width="2280" height="1732" alt="Drak Nami"
                  class="img-fluid position-relative rounded-5 shadow" data-aos="fade-up">
              </a>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
              <a href="./produkt.php?dracek=Leo">
                <img src="img/webp/printing3.jpg" width="1116" height="848" alt="Drak Leo"
                  class="img-fluid position-relative rounded-5 shadow" data-aos="fade-up" data-aos-duration="3000">
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-black">
        <div class="container mt-5 px-vw-5 py-vh-5">
          <div class="row d-flex align-items-start">
            <div class="col-12 col-lg-12 text-center">
              <h1 class="h1 display-huge text-light" data-aos="fade-right">Oblíbené produkty</h1>
              <div class="row g-4 justify-content-center mx-0" data-aos="fade-up">
                <?php
                $products = selectProducts($pdo, " Sold DESC");
                shuffle($products);
                for ($currentProduct = 0; $currentProduct < 6; $currentProduct++): ?>
                  <div class="col-12 col-md-6 col-lg-4">
                    <div class="product-card-div">
                      <a class="product-card" href="./produkt.php?dracek=<?= $products[$currentProduct]["Name"] ?>">
                        <div class="bg-dark rounded-5 shadow mt-5" data-aos="fade-up" data-aos-duration="500">
                          <img src="img/products/<?= $products[$currentProduct]["Img"] ?>" width="900" height="300" alt="<?= $products[$currentProduct]["Name"] ?> - Hlavní obrázek"
                            class="img-fluid position-relative rounded-5 shadow img-product img-primary">
                          <img src="img/products/<?= $products[$currentProduct]["ImgSecondary"] ?>" width="600" height="300" alt="<?= $products[$currentProduct]["Name"] ?> - Sekundární obrázek"
                            class="img-fluid position-relative rounded-5 shadow img-product img-secondary">

                          <div class="d-flex flex-row mx-3 mt-3 align-items-center">
                            <h5 class="text-start col-5"><?= $products[$currentProduct]["Name"] ?></h5>
                            <?php if ($products[$currentProduct]["Available"] > 0) : ?>
                              <p class="text-success col-7 text-end">Skladem</p>
                            <?php else: ?>
                              <p class="text-danger p-2 col-7 text-end">Na objednávku</p>
                            <?php endif; ?>
                          </div>
                          <div class="d-flex flex-row align-items-center mx-3 mb-3 pb-3">
                            <p class="text-start col align-middle mb-0"><?= $products[$currentProduct]["Price"] ?> Kč</p>
                            <div class="text-end col">
                              <button type="submit" value="<?= $products[$currentProduct]["Name"] ?>" name="addToCart" class="btn text-light btn-success"><small>Do košíku</small>
                              </button>
                            </div>
                          </div>
                        </div>
                      </a>
                    </div>
                  </div>
                <?php endfor; ?>
              </div>
              <div class="col-12 text-center" data-aos="fade-up">
                <a href="products.php" class="btn btn-xl btn-light">Všechny produkty
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-arrow-right" viewBox="0 0 16 16">
                    <path fill-rule="evenodd"
                      d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z" />
                  </svg>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>


      <div class="bg-dark">
        <div class="container px-vw-5 py-vh-5">
          <div class="row d-flex align-items-center">
            <div class="col-12 col-lg-7 text-lg-end" data-aos="fade-right">
              <span class="h5 text-secondary fw-lighter">Kdo jsme?</span>
              <h4 class="display-5 fs-3 fs-lg-5 lh-sm fw-normal">Dráčkov je rodinný obchod z Lanškrouna, který se snaží vykouzlit úsměv na tváři jak malým dětem, tak dospělým.</h4>
              <p class="text-secondary fs-5 mt-3">Naši draci jsou vyráběni z materiálu PLA, což je rostlinný produkt vyrobený z kukuřičného škrobu.</p>
            </div>
            <div class="col-12 col-lg-5" data-aos="fade-left">
              <h3 class="pt-5 mb-3 display-4">Plánované akce</h3>
              <?php foreach ($events as $event): ?>
                <div class="d-flex border-top border-2 border-secondary">
                  <h5 class="text-start mt-3"><?= $event["Name"] ?></h5>
                  <p class="text-secondary ms-auto mt-3"> <?= DateTime::createFromFormat("Y-m-d", $event["Date"])->format("d.m.Y") ?>
                  </p>
                </div>
                <p class="text-secondary">
                  <?= $event["City"] ?>
                </p>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-black py-vh-3">
        <div class="container bg-black px-vw-5 py-vh-3 rounded-5 shadow">

          <div class="row gx-5">
            <div class="col-12 col-md-6">
              <div class="card bg-transparent mb-5" data-aos="zoom-in-up">
                <div class="bg-dark shadow rounded-5 p-0">
                  <img src="img/webp/corn.jpg" width="582" height="327" alt="Ekologický produkt - kukuřičný škrob"
                    class="img-fluid rounded-5 no-bottom-radius" loading="lazy">
                  <div class="p-5">
                    <h2 class="fw-lighter">Ekologický produkt</h2>
                    <p class="pb-4 text-secondary">Všechny naše produkty jsou vyráběny z přírodního kukuřičného škrobu,
                      který je šetrnější k přírodě. Materiál na výrobu draků pořizujeme výhradně od Českých výrobců. </p>
                    <a href="info.php#info-panels" class="link-fancy link-fancy-light">Více informací</a>
                  </div>
                </div>
              </div>

              <div class="card bg-transparent" data-aos="zoom-in-up">
                <div class="bg-dark shadow rounded-5 p-0">
                  <img src="img/webp/drackov.jpg" width="582" height="442" alt="Český výrobek - draci"
                    class="img-fluid rounded-5 no-bottom-radius" loading="lazy">
                  <div class="p-5">
                    <h2 class="fw-lighter">Český výrobek</h2>
                    <p class="pb-4 text-secondary">100% všech našich draků je vyrobeno v naší výrobně v Lanškrouně.</p>
                    <a href="info.php#info-panels" class="link-fancy link-fancy-light">Více informací</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12 col-md-6">
              <div class="p-5 pt-0 mt-5" data-aos="fade">
                <span class="h5 text-secondary fw-lighter">Co od nás můžete čekat</span>
                <h2 class="display-4">V dnešní době není nic jasné. Tyto věci však garantujeme.</h2>
              </div>
              <div class="card bg-transparent mb-5 mt-5" data-aos="zoom-in-up">
                <div class="bg-dark shadow rounded-5 p-0">
                  <img src="img/webp/printing.jpg" width="582" height="390" alt="Vyrobeno s láskou - draci"
                    class="img-fluid rounded-5 no-bottom-radius" loading="lazy">
                  <div class="p-5">
                    <h2 class="fw-lighter">Vyrobeno s láskou</h2>
                    <p class="pb-4 text-secondary">Vyrábíme s láskou, a každý krok výroby pěčlivě kontrolujeme, aby se do
                      rukou našich zákazníků dostaly kvalitní výroky.
                    </p>
                    <a href="info.php#info-panels" class="link-fancy link-fancy-light">Více informací</a>
                  </div>
                </div>
              </div>

              <div class="card bg-transparent" data-aos="zoom-in-up">
                <div class="bg-dark shadow rounded-5 p-0">
                  <img src="img/webp/package.jpg" width="582" height="327" alt="Záruka vrácení peněz"
                    class="img-fluid rounded-5 no-bottom-radius" loading="lazy">
                  <div class="p-5">
                    <h2 class="fw-lighter">Záruka vrácení peněz</h2>
                    <p class="pb-4 text-secondary">Pokud vám bude zboží doručeno poškozené, nebo se vám nebude líbit,
                      stačí nám do 14 dnů napsat, a my vám peníze vrátíme.</p>
                    <a href="info.php#info-panels" class="link-fancy link-fancy-light">Více informací</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="bg-dark position-relative">
        <div class="container px-vw-5 py-vh-5">
          <div class="row d-flex align-items-center">

            <div class="col-12 col-lg-7">
              <div class="d-none d-lg-block">
                <img class="img-fluid rounded-5 mb-n5 shadow" src="img/webp/print2.jpg" width="512" height="512" alt="Drak Enno" loading="lazy" data-aos="zoom-in-right">
                <img class="img-fluid rounded-5 ms-5 mb-n5 shadow" src="img/webp/print1.jpg" width="512" height="512" alt="Drak Nami" loading="lazy" data-aos="zoom-in-up">
              </div>
              <div class="d-block d-lg-none">
                <div class="row g-4">
                  <div class="col-12">
                    <img class="img-fluid rounded-5 shadow w-100" src="img/webp/print2.jpg" alt="Drak Enno" loading="lazy" data-aos="zoom-in-right">
                  </div>
                  <div class="col-12">
                    <img class="img-fluid rounded-5 shadow w-100" src="img/webp/print1.jpg" alt="Drak Enno" loading="lazy" data-aos="zoom-in-up">
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12 col-lg-5 bg-dark rounded-5 py-5" data-aos="fade">
              <span class="h5 text-secondary fw-lighter">Máte další otázky?</span>
              <h2 class="display-4">Napište nám Email, nebo se podívejte na naší stránku s informacemi</h2>
              <a href="info.php#contact" class="btn btn-xl btn-light" aria-label="Zobrazit kontaktní informace">Informace
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                  class="bi bi-arrow-right" viewBox="0 0 16 16">
                  <path fill-rule="evenodd"
                    d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z" />
                </svg>
              </a>
            </div>
          </div>
        </div>
      </div>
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
  </div>

  <!-- popup -->
  <div id="newProductPopup" class="popup-overlay">
    <div class="popup-content">
      <button class="popup-close" onclick="closePopup()">&times;</button>
      <div class="row align-items-center">
        <div class="col-12 col-lg-5">
          <div class="pe-lg-4">
            <span class="badge bg-success fs-6 mb-3 px-3 py-2">NOVINKA</span>
            <h2 class="h2 fw-bold mb-3">Dračí překvapení</h2>
            <p class="text-secondary mb-3">Objevte naši nejnovější kolekci! Balení obsahuje mini Dračí vejce a jednoho dráčka z exkluzivní kolekce Dračí překvapení.</p>
            <div class="d-flex flex-wrap gap-2 mb-3">
              <div class="d-flex align-items-center">
                <span class="text-success me-2">✓</span>
                <small>Mini dračí vejce</small>
              </div>
              <div class="d-flex align-items-center">
                <span class="text-success me-2">✓</span>
                <small>Exkluzivní dráček</small>
              </div>
              <div class="d-flex align-items-center">
                <span class="text-success me-2">✓</span>
                <small>Překvapení v každém balení</small>
              </div>
            </div>
            <a href="./produkt.php?dracek=Dračí překvapení" class="btn btn-success mobile-btn">
              Objevit novinku
              <svg xmlns="http://http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right ms-2" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
              </svg>
            </a>
          </div>
        </div>
        <div class="col-12 col-lg-7">
          <div class="position-relative ps-lg-2">
            <div class="bg-gradient-primary rounded-4 p-3 shadow-lg">
              <img src="img/products/4026ca9a-c181-415f-802e-df85bd47e5a6.jpg" 
                   alt="Dračí překvapení - novinka" 
                   class="img-fluid rounded-4 shadow" 
                   style="aspect-ratio: 4/3; width: 100%; object-fit: cover;">
              <div class="position-absolute top-0 end-0" style="margin: 12px 15px 0 0;">
                <span class="badge bg-danger fs-6 px-3 py-2">350 Kč</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Loading screen animation
    window.addEventListener('load', function() {
      document.body.classList.add('loading');
      setTimeout(function() {
        document.querySelector('.loading-screen').style.opacity = '0';
        document.querySelector('.main-content').classList.add('loaded');
        document.body.classList.remove('loading');
        setTimeout(function() {
          document.querySelector('.loading-screen').style.display = 'none';
          // Zobrazit popup pouze pro prvních 5 zobrazení stránky
          try {
            const VIEWS_KEY = 'newProductPopupViews';
            const raw = localStorage.getItem(VIEWS_KEY);
            let views = parseInt(raw || '0', 10);
            if (Number.isNaN(views)) views = 0;
            if (views < 5) {
              localStorage.setItem(VIEWS_KEY, String(views + 1));
              showPopup();
            }
          } catch (e) {
            // Pokud není localStorage k dispozici, fallback: zobrazit popup
            showPopup();
          }
        }, 500);
      }, 2000);
    });

    // Popup funkce
    function showPopup() {
      const popup = document.getElementById('newProductPopup');
      popup.style.display = 'flex';
      popup.style.opacity = '1';
      popup.classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closePopup() {
      const popup = document.getElementById('newProductPopup');
      popup.style.opacity = '0';
      popup.classList.remove('active');
      document.body.style.overflow = 'auto';
      setTimeout(function() {
        popup.style.display = 'none';
      }, 300);
    }

    // Zavřít popup při kliknutí mimo něj
    document.getElementById('newProductPopup').addEventListener('click', function(e) {
      if (e.target === this) {
        closePopup();
      }
    });
  </script>

  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/aos.js"></script>
  <script>
    AOS.init({
      duration: 800, // values from 0 to 3000, with step 50ms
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

  
</body>

</html>