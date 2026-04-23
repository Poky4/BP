<?php
session_start();
?>
<?php include 'gtm.php'; ?>
<!doctype html>
<html class="h-100" lang="en">
<?php
include 'db.php';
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
    <title>Dráčkov | Objednávka č.<?= $_GET["order"] ?></title>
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

        /* Mobile-specific styles */
        @media (max-width: 768px) {
            html, body {
                overflow-x: hidden;
                width: 100%;
                position: relative;
            }

            .table {
                width: 100%;
                max-width: 100%;
            }

            .container {
                max-width: 100%;
                padding-left: 15px;
                padding-right: 15px;
            }

            /* New styles for products table on mobile */
            .table-mobile-products {
                font-size: 14px;
            }

            .table-mobile-products td {
                padding: 8px 4px;
                vertical-align: middle;
            }

            .table-mobile-products td:first-child {
                width: 80px;
                padding-left: 8px;
            }

            .table-mobile-products td:nth-child(2) {
                min-width: 120px;
                padding-left: 8px;
                padding-right: 8px;
            }

            .table-mobile-products td:last-child {
                width: 60px;
                text-align: center;
                padding-right: 8px;
            }

            .table-mobile-products img {
                max-width: 80px;
                height: auto;
            }

            .table-mobile-products th {
                padding: 8px 4px;
                font-size: 14px;
            }

            .table-mobile-products th:first-child {
                width: 80px;
            }

            .table-mobile-products th:nth-child(2) {
                min-width: 120px;
            }

            .table-mobile-products th:last-child {
                width: 60px;
            }
        }
    </style>


    <?php

    if (!isset($_GET["order"])) {
        header("location:index.php");
    }


    $order = selectSingleOrderById($pdo, $_GET["order"])[0];
    if ($order != NULL) {
        $paid = (bool)$order["Paid"];

        // check payment status
        if (!$paid && $order["transactionId"] && strpos($order["transactionId"], 'DEMO-') === false) {
            $headers = [
                'Content-Type' => 'application/x-www-form-urlencoded',
                'Accept' => 'application/x-www-form-urlencoded',
            ];

            $request_params = [
                'merchant' => $_ENV['COMGATE_MERCHANT'],
                'transId' => $order["transactionId"],
                'secret' => $_ENV['COMGATE_SECRET'],
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://payments.comgate.cz/v1.0/status');
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($request_params));
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            try {
                $response = curl_exec($ch);
                if ($response !== false) {
                    $response = curl_unescape($ch, $response);
                    parse_str($response, $responseArray);
                    if (isset($responseArray["code"]) && $responseArray["code"] == 0) {
                        if ($responseArray["status"] == "PAID") {
                            $paid = true;
                        }
                    }
                }
            } catch (\Exception $e) {
                error_log("Comgate status check failed: " . $e->getMessage());
            } finally {
                curl_close($ch);
            }
            
            if ($paid) {
                updateOrderPayment($pdo, $_GET["order"], true);
            }
        }
        
        // reload order
        $order = selectSingleOrderById($pdo, $_GET["order"])[0];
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
        <?php if ($order == NULL): ?>
            <div class="container">
                <div class="row d-flex justify-content-center py-vh-5 pb-0">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-12 py-vh-5">
                                <h1 class="display-1 fw-bold" data-aos="fade-up">Objednávka č.<?= $_GET["order"] ?> nebyla nalezena.
                                </h1>
                                <h3 class=" border-top pt-5 mt-5" data-aos="fade-up">Zkuste ji vyhledat znovu, nebo vytvořte novou pomocí odkazů níže.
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
                                <h1 class="display-1 fw-bold lead border-bottom pt-3">Objednávka č.<?= $order["Id"] ?>
                                </h1>
                            </div>
                        </div>
                    </div>

                    <div class="row d-flex align-items-start" data-aos="fade-up">
                        <div class="row d-flex align-items-start justify-content-center py-vh-1 " data-aos="fade-up">
                            <div class="col-12 col-lg-10 col-xl-9">
                                <div class="p-4  small bg-gray-900 rounded-5 text-center">
                                    <?php if ($order["Paid"] == TRUE): ?>
                                        <h4 class="h4 text-success">Objednávka zaplacena.</h4>
                                    <?php else: ?>
                                        <h4 class="h4 text-danger">Čeká na zaplacení.</h4>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-12 col-lg-10 col-xl-9 mt-3">
                                <div class="p-5 small bg-gray-900 rounded-5 ">
                                    <h3 class="h3 text-light">Produkty</h3>
                                    <table class="table table-dark table-mobile-products">
                                        <thead>
                                            <tr>
                                                <th scope="col">Obrázek</th>
                                                <th scope="col">Jméno</th>
                                                <th scope="col">Počet</th>
                                            </tr>
                                        </thead>
                                        <tbody class="align-middle">
                                            <?php
                                            $products = selectTransactionByOrder($pdo, $order["Id"]);
                                            foreach ($products as $key => $value):
                                                $product = selectSingleProduct($pdo, $value["Product"])[0];
                                                
                                                // Získáme název varianty podle ID
                                                $variantName = null;
                                                if ($value["VariantId"]) {
                                                    $stmt = $pdo->prepare("SELECT Variant FROM ProductVariants WHERE Id = ?");
                                                    $stmt->execute([$value["VariantId"]]);
                                                    $variantResult = $stmt->fetch(PDO::FETCH_ASSOC);
                                                    $variantName = $variantResult ? $variantResult['Variant'] : null;
                                                }
                                            ?>
                                                <tr>
                                                    <td>
                                                        <a href="./produkt.php?dracek=<?= $product["Name"] ?>">
                                                            <img class="position-relative rounded-4 shadow" 
                                                                 src="img/products/<?= $product["Img"]; ?>" 
                                                                 width="100" 
                                                                 alt="<?= $product["Img"]; ?>">
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <a href="./produkt.php?dracek=<?= $product["Name"] ?>" class="text-light">
                                                            <?= $product["Name"] ?>
                                                        </a>
                                                        <?php if ($variantName): ?>
                                                            <br>
                                                            <small class="text-secondary"><?= $variantName ?></small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= $value["Quantity"] ?> ks</td>
                                                </tr>
                                            <?php endforeach;
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-12 col-lg-10 col-xl-9 mt-3">
                                <div class="p-4 small bg-gray-900 rounded-5 text-center">
                                    <?php if ($order["Resolved"] == 1): ?>
                                        <h4 class="h4 text-success">Zboží bylo předáno dopravci.</h4>
                                    <?php else: ?>
                                        <h4 class="h4 text-secondary">Zboží čeká na předání dopravci.</h4>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-12 col-lg-4 p-0 me-lg-2" data-aos="fade-left">
                                <div class="bg-gray-900 rounded-5 p-4  mt-3">
                                    <h3 class="h4 text-center mb-4">Informace</h3>
                                    <div class="d-flex">
                                        <p class="text-secondary col text-start">
                                            Doprava
                                        </p>
                                        <p class="text-right col text-end"><?= $order["ShipmentType"] ?></p>
                                    </div>
                                    <div class="d-flex">
                                        <p class="text-secondary col text-start">
                                            Platba
                                        </p>
                                        <p class="text-right col text-end"><?= $order["Payment"] ?><?php if ($order["Paid"] == TRUE): ?>
                                            (
                                        <p class="text-success">Zaplaceno</p>)
                                    <?php else: ?>
                                        (<a href="https://pay1.comgate.cz/init?id=<?= $order["transactionId"] ?>" class="text-danger"><u>Zaplatit</u></a>)
                                    <?php endif; ?></p>
                                    </div>
                                    <div class="d-flex">
                                        <p class="text-secondary col text-start">
                                            Slev. kód
                                        </p>
                                        <p class="text-right col text-end"><?php if ($order["DiscountCode"] == NULL) {
                                                                                echo "-";
                                                                            } else {
                                                                                echo $order["DiscountCode"];
                                                                            }  ?></p>
                                    </div>
                                    <div class="d-flex border-top">
                                        <p class="text-secondary col text-start mt-2">
                                            Produkty
                                        </p>
                                        <p class="text-right col text-end mt-2"><?= $order["Price"] ?> Kč</p>
                                    </div>

                                    <div class="d-flex">
                                        <p class="text-secondary text-gray-900 col text-start">
                                            Sleva
                                        </p>
                                        <p class="text-right col text-end">- <?= $order["Discount"] ?> Kč</p>
                                    </div>

                                    <div class="d-flex mb-3">
                                        <p class="text-secondary col text-start">
                                            Doprava
                                        </p>
                                        <p class="text-right col text-end"><?php if ($order["ShipmentPrice"] == 0) {
                                                                                echo "Zdarma";
                                                                            } else {
                                                                                echo $order["ShipmentPrice"] . " Kč";
                                                                            } ?></p>
                                    </div>

                                    <div class="d-flex border-top">
                                        <p class="text-secondary col text-start mt-2">
                                            Celkem
                                        </p>
                                        <p class="text-right col text-end mt-2"><b><?= $order["OrderSum"] ?> Kč</b></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-lg-4 p-0 ms-lg-2" data-aos="fade-right">
                                <div class="bg-gray-900 rounded-5 p-4 mt-3">
                                    <h3 class="h4 text-center mb-4">Osobní a dodací údaje</h3>
                                    <div class="d-flex">
                                        <p class="text-secondary col text-start">
                                            Číslo objednávky
                                        </p>
                                        <p class="text-right col text-end"><?= $order["Id"] ?></p>
                                    </div>
                                    <div class="d-flex">
                                        <p class="text-secondary col text-start">
                                            Datum
                                        </p>
                                        <p class="text-right col text-end"><?= date_create($order["Date"])->format('d.m.Y') ?></p>
                                    </div>
                                    <div class="d-flex">
                                        <p class="text-secondary col text-start">
                                            Jméno
                                        </p>
                                        <p class="text-right col text-end"><?= $order["Name"] . " " .  $order["Surname"] ?></p>
                                    </div>
                                    <div class="d-flex">
                                        <p class="text-secondary col text-start">
                                            Email
                                        </p>
                                        <p class="text-right col text-end"><?= $order["Email"] ?></p>
                                    </div>
                                    <div class="d-flex">
                                        <p class="text-secondary col text-start">
                                            Telefon
                                        </p>
                                        <p class="text-right col text-end"><?= $order["Phone"] ?></p>
                                    </div>
                                    <div class="d-flex">
                                        <p class="text-secondary col text-start">
                                            Adresa
                                        </p>
                                        <p class="text-right col text-end"><?= $order["Address"] . ", " . $order["City"] . " " . $order["Zip"] ?></p>
                                    </div>
                                    <div class="d-flex">
                                        <p class="text-secondary col text-start">
                                            Poznámka
                                        </p>
                                        <p class="text-right col text-end"><small><?= $order["Note"]  ?></small></p>
                                    </div>


                                </div>
                            </div>
                            <div class="col-12 col-lg-10 col-xl-9 mt-3">
                                <div class="p-4 small bg-gray-900 rounded-5 text-center">
                                    <p class="text-center mb-4 text-light">Nedaří se Vám zaplatit, nebo máte další otázky ohledně objednávky? Napište nám na <u class="text-secondary">info@drackov.cz</u>,
                                        nebo zavolejte na <u class="text-secondary">+420 777 324 235</u>.</p>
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

        })
    </script>

</body>

</html>