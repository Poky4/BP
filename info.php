<?php session_start(); ?>
<?php include 'gtm.php'; ?>
<!doctype html>
<html class="h-100" lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
  <meta name="description" content="Dráčkov | Kontaktní údaje">
  <link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="img/icons/drackov logo icon.png">
  <link rel="icon" type="image/png" sizes="16x16" href="img/icons/drackov logo icon.png">
  <link rel="icon" type="image/png" sizes="96x96" href="img/icons/drackov logo icon.png">
  <meta name="author" content="Ondřej Pokorný">
  <meta name="HandheldFriendly" content="true">
  <title>Dráčkov | Informace</title>
  <link rel="stylesheet" href="css/theme.css">
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

  <style>
    /* Prevent horizontal scrolling on the whole page */
    html, body {
      max-width: 100%;
      overflow-x: hidden;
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

  <?php
  if (isset($_POST["findOrder"])) {
    $orderNumber = $_POST["orderNumber"];
    header("Location: order.php?order=$orderNumber");
  }
  include 'db.php';
  $events = selectEvents($pdo);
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
        <div class="row d-flex align-items-center justify-content-center py-vh-3">
          <div class="col-12 col-xl-10">
            <span class="h5 text-secondary fw-lighter">Dráčkov</span>
            <h1 class="display-huge mt-3 mb-2 lh-1">Informace</h1>
          </div>
        </div>
      </div>

    </div>

    <!-- Nová sekce s článkem na vrchu -->
    <div class="bg-black py-vh-3">
      <div class="container px-vw-5">
        <div class="row justify-content-center">
          <div class="col-12 col-lg-8 text-center" data-aos="fade-up">
            <div class="bg-dark rounded-5 p-5 shadow">
              <span class="h5 text-secondary fw-lighter">Novinka</span>
              <h2 class="display-4 mb-4">Nedávno o nás vyšel článek</h2>
              <p class="text-secondary mb-4">
                Přečtěte si příběh o tom, jak jsme začali s 3D tiskem draků a naše rodinná firma vznikla. 
                Článek vyšel v Deníku.cz a vypráví o cestě našeho obchodu.
              </p>
              <a href="https://www.denik.cz/pribehy-a-rozhovory/drackov-3d-tisk-dita-jursova-pokorna.html" 
                 target="_blank" 
                 class="btn btn-light btn-xl">
                Přečíst článek
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="bg-dark">
      <div class="container px-vw-5 py-vh-5" id="contact">
        <div class="row d-flex align-items-center">
          <div class="col-12 col-lg-7 text-lg-end" data-aos="fade-right">
            <span class="h5 text-secondary fw-lighter">Kontakty</span>
            <h1 class="display-4 display-huge">Pokud nás potřebujete kontaktovat, využijte
              jednu z následujících adres:
            </h1>
          </div>
          <div class="col-12 col-lg-5" data-aos="fade-left">
            <h4 class="pt-5">Lokace</h4>
            <p class="text-secondary">Franze Kafky 443,
              <br>
              Lanškroun, Česká republika
            </p>
            <h4 class="border-top border-secondary pt-3 mt-3">Email</h4>
            <p class="text-secondary">info@drackov.cz
              <br>
            </p>
            <h4 class="border-top border-secondary pt-3 mt-3">Telefon</h4>
            <p class="text-secondary">+420 777 324 235
              <br>
              +420 774 599 235
            </p>
            <h4 class="border-top border-secondary pt-3 mt-3">Další</h4>
            <p class="text-secondary">IČO: 09200886
              <br>
              Bank. spojení: 86-0726600267/0100
            </p>
          </div>
        </div>
        <div class="row d-flex align-items-center">
          <div class="col-12 col-lg-7 text-lg-end" data-aos="fade-right">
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
          <div class="col-12 col-lg-5" data-aos="fade-left">
            <form class="row mt-5" method="POST">
              <span class="h5 text-secondary fw-lighter">Pokud se chcete podívat na detail nějaké ze svých objednávek, zkuste</span>
              <h1 class="display-4 display-small">Vyhledat objednávku:</h1>
              <div class="col-12 mt-4">
                <label for="orderNumber" class="form-label">Číslo objednávky</label>
              </div>
              <div class="col-8 pe-0">
                <input type="text" name="orderNumber" class="form-control form-control-lg border-dark bg-gray-800 rounded-4" id="orderNumber"
                  aria-describedby="orderNumber">
                  <button type="submit" name="findOrder" class="btn btn-dark btn-xl bg-gray-800 mt-2"><small>Hledat</small></button>
              </div>
                
            </form>
          </div>
        </div>


      </div>
    </div>

    <div class="bg-black py-vh-3">
      <div class="container bg-black px-vw-5 py-vh-3 rounded-5 shadow" id="info-panels">
        <div class="row gx-5">
          <div class="col-12 col-md-6">
            <div class="card bg-transparent mb-5" data-aos="zoom-in-up">
              <div class="bg-dark shadow rounded-5 p-0">
                <img src="img/webp/corn.jpg" width="582" height="327" alt="abstract image"
                  class="img-fluid rounded-5 no-bottom-radius" loading="lazy">
                <div class="p-5">
                  <h2 class="fw-lighter">Ekologický produkt</h2>
                  <p class="pb-4 text-secondary">PLA, neboli polylaktid či kyselina polymléčná, je materiál, který používáme pro výrobu našich draků.
                    PLA je nejoblíbenějším a nejčastěji používaným materiálem pro 3D tisk.
                    <br>
                    <br>
                    Tento bioplast se získává z rostlinných zdrojů sacharidů, jako je kukuřičný škrob,
                    což z něj činí ekologicky šetrnou alternativu k plastům získaným z ropy. Díky svému původu je PLA biologicky odbouratelný a při tisku neuvolňuje zápach ani toxické výpary.
                    <br>
                    <br>
                    Navíc je považován za bezpečný materiál pro kontakt s potravinami.
                  </p>
                </div>
              </div>
            </div>

            <div class="card bg-transparent" data-aos="zoom-in-up">
              <div class="bg-dark shadow rounded-5 p-0">
                <img src="img/webp/drackov.jpg" width="582" height="442" alt="abstract image"
                  class="img-fluid rounded-5 no-bottom-radius" loading="lazy">
                <div class="p-5">
                  <h2 class="fw-lighter">Český výrobek</h2>
                  <p class="pb-4 text-secondary">100% všech našich draků je vyrobeno v naší výrobně v Lanškrouně.
                    <br>
                    <br>
                    Materiál, ze kterého draky vyrábíme, pořizujeme výhradně od Českých výrobců s certifikátem o kvalitě materiálu.
                    <br>
                    <br>
                    Jezdíme na prodejní markety po celé české republice.
                  </p>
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
                <img src="img/webp/printing.jpg" width="582" height="390" alt="abstract image"
                  class="img-fluid rounded-5 no-bottom-radius" loading="lazy">
                <div class="p-5">
                  <h2 class="fw-lighter">Vyrobeno s láskou</h2>
                  <p class="pb-4 text-secondary">Vyrábíme s láskou, a každý krok výroby pěčlivě kontrolujeme, aby se do
                    rukou našich zákazníků dostaly kvalitní výroky.
                    <br>
                    <br>
                    Draky tiskneme na několika různých tiskárnách.
                    <br>
                    <br>
                    Každý výrobek je po dotisknutí překontrolován, a případně upraven tak, aby splňoval kvalitové standardy.
                  </p>
                </div>
              </div>
            </div>

            <div class="card bg-transparent" data-aos="zoom-in-up">
              <div class="bg-dark shadow rounded-5 p-0">
                <img src="img/webp/package.jpg" width="582" height="327" alt="abstract image"
                  class="img-fluid rounded-5 no-bottom-radius" loading="lazy">
                <div class="p-5">
                  <h2 class="fw-lighter">Záruka vrácení peněz</h2>
                  <p class="pb-4 text-secondary">Pokud vám bude zboží doručeno poškozené, nebo se vám nebude líbit,
                    stačí nám do 14 dnů napsat, a my vám peníze vrátíme.
                    <br>
                    <br>
                    kdyby jste si nebyli jistí, co přesně dělat, nebojte se nám zavolat, nebo napsat email.:)
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>


          </div>
        </div>

      </div>

    </div>
    <div class="bg-dark py-vh-5">
      <div class="container px-vw-5" id="legal-documents">
        <div class="row d-flex gx-5">
          <div class="col-12 col-lg-6 order-2 order-lg-1">
            <div class="rounded-5 bg-black p-5 shadow" data-aos="zoom-in-right">
              <h3 class="text-light">Obchodní podmínky</h3>
              <p class="text-secondary"> &darr;</p>
              <div class="d-flex justify-content-start align-items-center border-top border-secondary pt-3">
                <a href="legal-documents.php" target="_blank" class="btn btn-xl btn-light">Otevřít</a>
              </div>
            </div>
          </div>
          <div class="col-12 col-lg-6 order-1 order-lg-2">
            <div class="p-5 pt-lg-0 pt-sm-2 d-flex flex-column justify-content-center h-100" data-aos="fade">
              <div class="d-flex flex-column justify-content-center h-100 mt-5">
                <span class="h5 text-secondary fw-lighter">Protože bez nich to nejde</span>
                <h2 class="display-4">smluvní a doplňkové informace</h2>
              </div>
            </div>
          </div>
          <div class="col-12 col-lg-6 mt-5 order-3">
            <div class="rounded-5 bg-black p-5 shadow" data-aos="zoom-in-right">
              <h3 class="text-light">Reklamační řád</h3>
              <p class="text-secondary"> &darr;</p>
              <div class="d-flex justify-content-start align-items-center border-top border-secondary pt-3">
                <a href="legal-documents.php#reklamacni-rad" target="_blank" class="btn btn-xl btn-light">Otevřít</a>
              </div>
            </div>
          </div>
          <div class="col-12 col-lg-6 mt-5 order-4">
            <div class="rounded-5 bg-black p-5 shadow" data-aos="zoom-in-left">
              <h3 class="text-light">Ochrana osobních údajů</h3>
              <p class="text-secondary"> &darr;</p>
              <div class="d-flex justify-content-start align-items-center border-top border-secondary pt-3">
                <a href="legal-documents.php#ochrana-udaju" target="_blank" class="btn btn-xl btn-light">Otevřít</a>
              </div>
            </div>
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
