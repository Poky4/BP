<?php session_start(); ?>
<?php include 'gtm.php'; ?>
<!doctype html>
<html class="h-100" lang="en">
<?php
include 'db.php';
if (isset($_GET["dracek"])) {
  $product = selectSingleProduct($pdo, $_GET["dracek"]);
}

$message = "";  // Inicializace proměnné na začátku

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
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
  <title>Dráčkov | <?= $product[0]["Name"]; ?></title>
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

    /* fix scrolling */
    html, body {
      max-width: 100%;
      overflow-x: hidden;
    }

    @media (max-width: 991px) {
      .mobile-padding {
        padding-left: 15px;
        padding-right: 15px;
      }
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
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('CSRF útok detekován');
    }
    $_POST = Arrayhtmlspecialchars($_POST);
    $productName = $_POST["addToCart"];
    $quantity = $_POST["quantity"];
    $variant = isset($_POST["variant"]) ? $_POST["variant"] : null;
    
    // klic pro variantu
    $cartKey = $variant ? $productName . '|' . $variant : $productName;
    
    if (!isset($_SESSION["cart"])) {
        $_SESSION["cart"] = array();
    }
    
    if (isset($_SESSION["cart"][$cartKey])) {
        $_SESSION["cart"][$cartKey] += $quantity;
        $message = "Množství produktu v košíku bylo navýšeno";
    } else {
        $_SESSION["cart"][$cartKey] = $quantity;
        $message = "Produkt byl přidán do košíku";
    }
    
  }


  $products = selectProducts($pdo, " Sold DESC");
  shuffle($products);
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
    <?php if (!isset($_GET["dracek"]) || $product == NULL): ?>

      <div class="container">
        <div class="row d-flex justify-content-center py-vh-5 pb-0">
          <div class="col-12">
            <div class="row">
              <div class="col-12 py-vh-5">
                <h1 class="display-1 fw-bold" data-aos="fade-up">Tento produkt se ztratil:(
                </h1>
                <h3 class=" border-top pt-5 mt-5" data-aos="fade-up">Vraťte se tam, kde to znáte pomocí jednoho z odkazů níže:
                </h3>
                <h3 class="pt-3" data-aos="fade-up"><a class=" btn-light btn btn-xl" href="index.php" style="text-decoration: none;">Domů
                  </a><a class=" btn-success btn btn-xl m-3" href="products.php" style="text-decoration: none;">Produkty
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
                <h1 class="display-1 fw-bold  pt-3"><?php if (!preg_match('/vejce/', $product[0]["Name"]) && !preg_match('/Klíčenka/', $product[0]["Name"]) && !preg_match('/překvapení/', $product[0]["Name"])): ?> Dráček <?php endif; ?> <?= $product[0]["Name"]; ?>
                </h1>
                <p class="lead border-top pt-5 mt-5" data-aos="fade-up"><a class="text-light" href="products.php" style="text-decoration: none;">Produkty</a> -> <a class="text-light" href="produkt.php?dracek=<?= $product[0]["Name"]; ?>" style="text-decoration: none;"><?= $product[0]["Name"]; ?></a>
                </p>
              </div>
            </div>
            <div class="row d-flex align-items-start">
              <div class="col-12 col-lg-8" data-aos="fade-right">
                <div class="mySlides zoomable">
                  <img class="zoomable__img img-fluid position-relative rounded-5 shadow" width="800" src="img/products/<?= $product[0]["Img"]; ?>" alt="<?= $product[0]["Img"]; ?>" />
                </div>
                <div class="mySlides zoomable">
                  <img class="zoomable__img img-fluid position-relative rounded-5 shadow" width="800" src="img/products/<?= $product[0]["ImgSecondary"]; ?>" alt="<?= $product[0]["ImgSecondary"]; ?>" />
                </div>

                <?php $altImages = selectAltImages($pdo, $product[0]["Name"]);
                foreach ($altImages as $key => $value):
                ?>
                  <div class="mySlides zoomable">
                    <img class="zoomable__img img-fluid position-relative rounded-5 shadow" width="800" src="img/products/<?= $value["Img"] ?>" alt="<?= $product[0]["ImgSecondary"]; ?>" />
                  </div>
                <?php endforeach; ?>

                <div class="mt-2 d-flex">
                  <div class="columnImg">
                    <img class="demo cursor img-fluid position-relative rounded-4 shadow p-1" src="img/products/<?= $product[0]["Img"]; ?>" width="150" onclick="currentSlide(1)" alt="<?= $product[0]["Img"]; ?>">
                  </div>
                  <div class="columnImg">
                    <img class="demo cursor img-fluid position-relative rounded-4 shadow p-1" src="img/products/<?= $product[0]["ImgSecondary"]; ?>" width="150" onclick="currentSlide(2)" alt="<?= $product[0]["ImgSecondary"]; ?>">
                  </div>

                  <?php
                  $currSlide = 2;
                  foreach ($altImages as $key => $value):
                    $currSlide++;
                  ?>
                    <div class="columnImg">
                      <img class="demo cursor img-fluid position-relative rounded-4 shadow p-1" src="img/products/<?= $value["Img"] ?>" width="150" onclick="currentSlide(<?= $currSlide ?>)" alt="<?= $product[0]["ImgSecondary"]; ?>">
                    </div>
                  <?php endforeach; ?>
                </div>

              </div>
              <div class="col-sm-8 col-lg-4" data-aos="fade-left">
                <h2 class="mt-2 pt-5"><?= $product[0]["Price"]; ?> Kč</h2>
                <?php if ($product[0]["Available"] > 0) : ?>
                  <p class="text-success">Skladem</p>
                <?php else: ?>
                  <p class="text-danger">Na objednávku</p>
                <?php endif; ?>
                <p class="text-secondary">Odešleme do <?php 
                    $date = new DateTime();
                    
                    function getNextWorkingDay($date) {
                        // Pokud je víkend, posuneme se na pondělí
                        while ($date->format('N') >= 6) {
                            $date->modify('+1 day');
                        }
                        return $date;
                    }
                    
                    function addWorkingDays($date, $days) {
                        while ($days > 0) {
                            $date->modify('+1 day');
                            if ($date->format('N') < 6) {
                                $days--;
                            }
                        }
                        return $date;
                    }
                    
                    // Nejdřív najdeme nejbližší pracovní den
                    $nextWorkDay = getNextWorkingDay($date);
                    
                    if ($product[0]["Available"] > 0) {
                        // Přidáme 1 pracovní den k nejbližšímu pracovnímu dni
                        $shipDate = addWorkingDays($nextWorkDay, 1);
                    } else {
                        // Přidáme 3 pracovní dny k nejbližšímu pracovnímu dni
                        $shipDate = addWorkingDays($nextWorkDay, 3);
                    }
                    
                    echo $shipDate->format('d.m.Y');
                ?></p>

                <form method="post">
                  <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                  <div class="d-flex flex-column justify-content-end" style="min-height: 200px;">
                    <?php 
                    $variants = selectProductVariants($pdo, $product[0]["Name"]);
                    if (!empty($variants)): ?>
                        <div class="variant-selection mb-3 mt-5">
                            <p class="text-light h5 mb-2">Varianty:</p>
                            <div class="d-flex flex-column">
                                <?php foreach ($variants as $index => $variant): ?>
                                    <div class="form-check custom-radio">
                                        <input class="form-check-input" 
                                               type="radio" 
                                               name="variant" 
                                               value="<?= $variant['Variant'] ?>" 
                                               id="variant<?= $index ?>"
                                               required>
                                        <label class="form-check-label text-secondary" 
                                               for="variant<?= $index ?>">
                                            <?= htmlspecialchars($variant['Variant']) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <input class="input-group-text input-group-sm text-secondary bg-gray-900"
                        style="border-radius: 30px; border: none; height: 60px; width: 100px;" 
                        type="number" 
                        name="quantity" 
                        value="1">
                    <button type="submit" 
                            value="<?= $product[0]["Name"]; ?>" 
                            name="addToCart" 
                            class="btn btn-xl text-light btn-success mt-2 px-5">
                        Přidat do košíku
                    </button>
                  </div>
                </form>
                <?php if ($message != false) : ?>
                  <h5 class="text-success mt-4 mb-2"><?= $message ?></h5>
                  <p><a href="cart.php" class="text-black btn btn-lg btn-light me-2 mb-2">Košík</a><a href="products.php" class="text-dark btn btn-lg btn-light mb-2">Produkty</a></p>
                <?php endif; ?>
              </div>
            </div>
          </div>


          <div class="col-12 col-lg-10 col-xl-8">
            <div class="row d-flex align-items-start mobile-padding" data-aos="fade-right">
              <div class="col-12 col-lg-7">
                <h2 class="h3 mt-5 border-top pt-5">Popis produktu</h2>
                <p class="text-secondary"><?= html_entity_decode($product[0]["Description"]); ?></p>
              </div>
              <div class="col-12 col-lg-4 offset-lg-1 bg-gray-900 p-5 mt-5 rounded-5">
                <h3 class="h6">Parametry</h3>
                <p class="text-secondary">
                  Kategorie: <?= $product[0]["Cathegory"]; ?><br>
                  Barva: <?= $product[0]["Color"]; ?><br>
                  Délka: <?= $product[0]["Size"]; ?> cm<br>
                  Hmotnost: <?= $product[0]["Weight"]; ?> g
                </p>
              </div>
            </div>
            <div class="row d-flex align-items-start mobile-padding" data-aos="fade-right">
              <div class="col-12 col-lg-7">
                <h2 class="h3 mt-5 border-top pt-5">O produktu</h2>
                <p class="text-secondary">Naše figurky vyrábíme na 3D tiskárnách, a tiskneme je z ekologického materiálu PLA.
                  <br>
                  <br>
                  PLA je kyselina polymléčná pocházející z obnovitelných zdrojů, jako jsou kukuřičný či bramborový škrob nebo
                  cukrová třtina. Tiskneme s vysokou přesností, aby výsledek vypadal co nejlépe.
                  <br>
                  <br>
                  Ačkoli se figurky mohou zdát křehké, ve skutečnosti jsou velmi pevné a snadno odolají i náročnějšímu
                  zacházení.
                </p>
              </div>
              <div class="col-12 col-lg-4 offset-lg-1 bg-gray-900 p-5 mt-5 rounded-5">
                <h3 class="h6">Co je PLA?</h3>
                <p class="text-secondary">
                  Materiál PLA je typ plastu, který se používá pro 3D tisk a vyrábí se z bramborového škrobu, kukuřičného
                  škrobu, nebo cukrové třtiny.
                </p>
              </div>
            </div>
          </div>
        </div>
        <div class="row d-flex align-items-start justify-content-center py-vh-3 text-muted mobile-padding" data-aos="fade-up">
          <div class="col-12 col-lg-10 col-xl-9">
            <div class="p-5 small bg-gray-900 rounded-5">
              <p>
                Všechny naše produkty jsou vyrobeny na 3D tiskárně a nejsou vhodné pro děti do 3 let.
                Nebereme odpovědnost za škody způsobené nesprávným používáním draka.
                <br>
                <br>
                Dráček není certifikovaná hračka.
                <br>
                <br>
                Nevystavujte teplotám nad 60°C.
                <br>
                <br>
                Od majitele modelů máme zakoupenou licenci pro prodej 3D tisknutých výrobků.
              </p>
            </div>
          </div>
          <div class="col-12 col-lg-10 col-xl-8">
            <div class="row d-flex align-items-start" data-aos="fade-right">
              <div class="col-12 col-lg-12">
                <h2 class="h3 mt-5 border-top pt-5 text-light mobile-padding">Další produkty</h2>
                <div class="row d-flex align-items-center justify-content-center g-5 mb-5 mt-1 mx-0">
                  <?php for ($currentProduct = 0; $currentProduct < 6; $currentProduct++): ?>
                    <div class="col-12 col-md-6 col-lg-4 mt-0">
                      <div class="product-card-div">
                        <a class="product-card" href="./produkt.php?dracek=<?= $products[$currentProduct]["Name"] ?>">
                          <div class="bg-dark rounded-5 shadow mt-5" data-aos="fade-up" data-aos-duration="500">
                            <img src="img/products/<?= $products[$currentProduct]["Img"] ?>" width="900" height="300" alt="<?= $products[$currentProduct]["Name"] ?>"
                              class="img-fluid position-relative rounded-5 shadow img-product img-primary">
                            <img src="img/products/<?= $products[$currentProduct]["ImgSecondary"] ?>" width="600" height="300" alt="<?= $products[$currentProduct]["Name"] ?>"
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
              </div>
            </div>
          </div>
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

      console.log(scrollpos)
    })
  </script>
  <script src="js/imageZoom.js"></script>
  <script src="js/imageSlider.js"></script>

</body>

</html>