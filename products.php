<?php session_start(); ?>
<?php include 'gtm.php'; ?>
<!doctype html>
<html class="h-100" lang="en">
<?php
include 'db.php';

// Logika filtrování na začátku souboru
$orderBy = " Sold DESC"; // výchozí řazení

if (isset($_GET["order"])) {
    if ($_GET["order"] == "popular") {
        $orderBy = " Sold DESC";
    } else if ($_GET["order"] == "cheapest") {
        $orderBy = " Price ASC";
    } else if ($_GET["order"] == "newest") {
        $orderBy = "";
    }
}

if (isset($_GET["category"])) {
    if ($_GET["category"] == "all") {
        $products = selectProducts($pdo, $orderBy);
    } else if ($_GET["category"] == "dragons") {
        $products = selectProductsByCategoryAndOrder($pdo, "Draci", $orderBy);
    } else if ($_GET["category"] == "eggs") {
        $products = selectProductsByCategoryAndOrder($pdo, "vejce", $orderBy);
    } else if ($_GET["category"] == "others") { // Zahrnuje "Ostatní" a "Mystery"
        $products = selectProductsByCategoryAndOrder($pdo, "Klíčenky", $orderBy);
        $mysteryProducts = selectProductsByCategoryAndOrder($pdo, "Mystery", $orderBy);
        $products = array_merge($products, $mysteryProducts); // Sloučení produktů
    }
} else {
    $products = selectProducts($pdo, $orderBy);
}
?>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
  <meta name="description" content="Dráčkov | Produkty">
  <link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="img/icons/drackov logo icon.png">
  <link rel="icon" type="image/png" sizes="16x16" href="img/icons/drackov logo icon.png">
  <link rel="icon" type="image/png" sizes="96x96" href="img/icons/drackov logo icon.png">
  <meta name="author" content="Ondřej Pokorný">
  <meta name="HandheldFriendly" content="true">
  <title>Dráčkov | Produkty</title>
  <link rel="stylesheet" href="css/theme.css">
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

  <style>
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



  <?php
  if (isset($_POST["addToCart"])) {
    if (isset($_SESSION["cart"][$_POST["addToCart"]])) {
      $_SESSION["cart"][$_POST["addToCart"]] += 1;
    } else {
      $_SESSION["cart"][$_POST["addToCart"]] = 1;
    }
  }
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
    <div class="w-100 overflow-hidden position-relative bg-black text-white" data-aos="fade">
      <div class="position-absolute w-100 h-100 bg-black opacity-75 top-0 start-0"></div>
      <div class="container pt-vh-4 position-relative mt-5 px-vw-5 text-center">
        <div class="row d-flex align-items-center justify-content-center py-vh-5 ">
          <div class="col-12 col-xl-10">
            <span class="h5 text-secondary fw-lighter">Dráčkov</span>
            <h1 class="display-huge mt-3 lh-1">Produkty</h1>
          </div>
        </div>
      </div>
    </div>

    <div class="w-100 position-relative bg-black text-white bg-cover d-flex align-items-center">
      <div class="container px-vw-5 bg-black rounded-5 shadow">
        <div class="row d-flex align-items-center justify-content-between mb-lg-5 mb-sm-2">
          <!-- Desktop kategorie -->
          <div class="col-12 col-lg-6 mb-3 mb-lg-0 d-none d-lg-block">
            <div class="d-flex flex-column flex-sm-row align-items-center gap-2">
              <span class="text-light">Kategorie:</span>
              <div class="d-flex flex-wrap gap-2">
                <a href="./products.php?category=all<?= isset($_GET["order"]) ? '&order=' . $_GET["order"] : '&order=popular' ?>" 
                   class="text-secondary text-decoration-none filter-link <?= (!isset($_GET["category"]) || $_GET["category"] == "all") ? 'active' : '' ?>">
                  Vše
                </a>
                <a href="./products.php?category=dragons<?= isset($_GET["order"]) ? '&order=' . $_GET["order"] : '&order=popular' ?>" 
                   class="text-secondary text-decoration-none filter-link <?= (isset($_GET["category"]) && $_GET["category"] == "dragons") ? 'active' : '' ?>">
                  Draci
                </a>
                <a href="./products.php?category=eggs<?= isset($_GET["order"]) ? '&order=' . $_GET["order"] : '&order=popular' ?>" 
                   class="text-secondary text-decoration-none filter-link <?= (isset($_GET["category"]) && $_GET["category"] == "eggs") ? 'active' : '' ?>">
                  Dračí Vejce
                </a>
                <a href="./products.php?category=others<?= isset($_GET["order"]) ? '&order=' . $_GET["order"] : '&order=popular' ?>" 
                   class="text-secondary text-decoration-none filter-link <?= (isset($_GET["category"]) && $_GET["category"] == "others") ? 'active' : '' ?>">
                  Ostatní
                </a>
              </div>
            </div>
          </div>
          
          <!-- Desktop řazení -->
          <div class="col-12 col-lg-6 d-none d-lg-block">
            <div class="d-flex flex-column flex-sm-row align-items-center justify-content-lg-end gap-2 pe-4">
              <span class="text-light">Řadit dle:</span>
              <div class="d-flex flex-wrap gap-2">
                <a href="./products.php?order=popular<?= isset($_GET["category"]) ? '&category=' . $_GET["category"] : '' ?>" 
                   class="text-secondary text-decoration-none filter-link <?= (!isset($_GET["order"]) || $_GET["order"] == "popular") ? 'active' : '' ?>">
                  Nejoblíbenější
                </a>
                <a href="./products.php?order=cheapest<?= isset($_GET["category"]) ? '&category=' . $_GET["category"] : '' ?>" 
                   class="text-secondary text-decoration-none filter-link <?= (isset($_GET["order"]) && $_GET["order"] == "cheapest") ? 'active' : '' ?>">
                  Nejlevnější
                </a>
                <a href="./products.php?order=newest<?= isset($_GET["category"]) ? '&category=' . $_GET["category"] : '' ?>" 
                   class="text-secondary text-decoration-none filter-link <?= (isset($_GET["order"]) && $_GET["order"] == "newest") ? 'active' : '' ?>">
                  Nejnovější
                </a>
              </div>
            </div>
          </div>

          <!-- Mobilní dropdown pro kategorie -->
          <div class="col-8 mx-auto d-block d-lg-none mb-3">
            <div class="dropdown">
                <button class="btn btn-dark dropdown-toggle w-100" type="button" data-bs-toggle="dropdown" aria-expanded="false" 
                        style="background-color: #212529; border: none; padding: 8px 12px; border-radius: 25px; min-height: 50px; display: flex; align-items: center; justify-content: space-between;">
                    <div class="d-flex align-items-center" style="max-width: 80%; overflow: hidden; padding-left: 8px;">
                        <span class="text-light me-2">Kategorie:</span>
                        <span class="text-secondary text-truncate">
                            <?php
                            if (isset($_GET["category"])) {
                                switch($_GET["category"]) {
                                    case "all": echo "Vše"; break;
                                    case "dragons": echo "Draci"; break;
                                    case "eggs": echo "Dračí Vejce"; break;
                                    case "others": echo "Ostatní"; break;
                                    default: echo "Vše";
                                }
                            } else {
                                echo "Vše";
                            }
                            ?>
                        </span>
                    </div>
                    <span class="dropdown-toggle-icon" style="margin-right: 20px;"></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-dark w-100" 
                    style="background-color: #212529; border: none; margin-top: 1px; border-radius: 15px;">
                    <li><a class="dropdown-item <?= (!isset($_GET["category"]) || $_GET["category"] == "all") ? 'text-success' : '' ?>" 
                           href="./products.php?category=all<?= isset($_GET["order"]) ? '&order=' . $_GET["order"] : '&order=popular' ?>">Vše</a></li>
                    <li><a class="dropdown-item <?= (isset($_GET["category"]) && $_GET["category"] == "dragons") ? 'text-success' : '' ?>" 
                           href="./products.php?category=dragons<?= isset($_GET["order"]) ? '&order=' . $_GET["order"] : '&order=popular' ?>">Draci</a></li>
                    <li><a class="dropdown-item <?= (isset($_GET["category"]) && $_GET["category"] == "eggs") ? 'text-success' : '' ?>" 
                           href="./products.php?category=eggs<?= isset($_GET["order"]) ? '&order=' . $_GET["order"] : '&order=popular' ?>">Dračí Vejce</a></li>
                    <li><a class="dropdown-item <?= (isset($_GET["category"]) && $_GET["category"] == "others") ? 'text-success' : '' ?>" 
                           href="./products.php?category=others<?= isset($_GET["order"]) ? '&order=' . $_GET["order"] : '&order=popular' ?>">Ostatní</a></li>
                </ul>
            </div>
          </div>

          <!-- Mobilní dropdown pro řazení -->
          <div class="col-8 mx-auto d-block d-lg-none mb-3">
            <div class="dropdown">
                <button class="btn btn-dark dropdown-toggle w-100" type="button" data-bs-toggle="dropdown" aria-expanded="false"
                        style="background-color: #212529; border: none; padding: 8px 12px; border-radius: 25px; min-height: 50px; display: flex; align-items: center; justify-content: space-between;">
                    <div class="d-flex align-items-center" style="max-width: 80%; overflow: hidden; padding-left: 8px;">
                        <span class="text-light me-2">Řadit dle:</span>
                        <span class="text-secondary text-truncate">
                            <?php
                            if (isset($_GET["order"])) {
                                switch($_GET["order"]) {
                                    case "popular": echo "Nejoblíbenější"; break;
                                    case "cheapest": echo "Nejlevnější"; break;
                                    case "newest": echo "Nejnovější"; break;
                                    default: echo "Nejoblíbenější";
                                }
                            } else {
                                echo "Nejoblíbenější";
                            }
                            ?>
                        </span>
                    </div>
                    <span class="dropdown-toggle-icon" style="margin-right: 20px;"></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-dark w-100" 
                    style="background-color: #212529; border: none; margin-top: 1px; border-radius: 15px;">
                    <li><a class="dropdown-item <?= (!isset($_GET["order"]) || $_GET["order"] == "popular") ? 'text-success' : '' ?>" 
                           href="./products.php?order=popular<?= isset($_GET["category"]) ? '&category=' . $_GET["category"] : '' ?>">Nejoblíbenější</a></li>
                    <li><a class="dropdown-item <?= (isset($_GET["order"]) && $_GET["order"] == "cheapest") ? 'text-success' : '' ?>" 
                           href="./products.php?order=cheapest<?= isset($_GET["category"]) ? '&category=' . $_GET["category"] : '' ?>">Nejlevnější</a></li>
                    <li><a class="dropdown-item <?= (isset($_GET["order"]) && $_GET["order"] == "newest") ? 'text-success' : '' ?>" 
                           href="./products.php?order=newest<?= isset($_GET["category"]) ? '&category=' . $_GET["category"] : '' ?>">Nejnovější</a></li>
                </ul>
            </div>
          </div>
        </div>

        <!-- Produkty -->
        <form method="post" class="row d-flex align-items-center justify-content-center mb-5 mx-0">
          <div class="container-fluid px-2 px-lg-0">
            <div class="row g-3 g-lg-5 justify-content-center">
              <?php for ($currentProduct = 0; $currentProduct < sizeof($products); $currentProduct++): ?>
                <div class="col-12 col-md-6 col-lg-4">
                  <div class="product-card-div px-0 px-lg-1">
                    <a class="product-card" href="./produkt.php?dracek=<?= $products[$currentProduct]["Name"] ?>">
                      <div class="bg-dark rounded-5 shadow mt-5" data-aos="fade-up" data-aos-duration="500">
                        <img src="img/products/<?= $products[$currentProduct]["Img"] ?>" width="900" height="300" alt="<?= $products[$currentProduct]["Name"] ?>"
                          class="img-fluid position-relative rounded-5 shadow img-product img-primary">
                        <img src="img/products/<?= $products[$currentProduct]["ImgSecondary"] ?>" width="600" height="300" alt="<?= $products[$currentProduct]["Name"] ?>"
                          class="img-fluid position-relative rounded-5 shadow img-product img-secondary">

                        <div class="d-flex flex-row mx-3 mt-3 align-items-center">
                          <h5 class="text-start col"><?= $products[$currentProduct]["Name"] ?></h5>
                          <?php if ($products[$currentProduct]["Available"] > 0) : ?>
                            <p class="text-success col text-end">Skladem</p>
                          <?php else: ?>
                            <p class="text-danger p-2 col text-end">Na objednávku</p>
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
          </div>
        </form>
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