<?php
session_start();

include 'db.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (isset($_GET["dracek"])) {
  $product = selectSingleProduct($pdo, $_GET["dracek"]);
}

?>
<?php include 'gtm.php'; ?>
<!doctype html>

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
  <title>Dráčkov | Dodací údaje</title>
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
  if (isset($_POST['actionCart'])) {
      if (isset($_POST['shipment-options'])) $_SESSION['shipment'] = htmlspecialchars($_POST['shipment-options']);
      if (isset($_POST['payment-options']))  $_SESSION['payment']  = htmlspecialchars($_POST['payment-options']);
      if (isset($_POST['zasilkovna']))       $_SESSION['zasilkovna'] = htmlspecialchars($_POST['zasilkovna']);
      if (isset($_POST['pplParcelshop']))    $_SESSION['ppl_parcelshop'] = htmlspecialchars($_POST['pplParcelshop']);
  }

  // Pokud něco selže a data nepřijdou, zajistíme default a nevyhazujeme uživatele!
  if (!isset($_SESSION["shipment"])) $_SESSION["shipment"] = "home";
  if (!isset($_SESSION["payment"]))  $_SESSION["payment"]  = "Kartou";

  $cartSum = 0;
  if (!isset($_SESSION["cart"]) || empty($_SESSION["cart"])) {
    header("Location: cart.php");
    exit();
  }
  foreach ($_SESSION["cart"] as $key => $value):
    // Rozdělíme klíč na produkt a variantu
    $parts = explode('|', $key);
    $productName = $parts[0];
    
    $product = selectSingleProduct($pdo, $productName)[0];
    $cartSum += $product["Price"] * $value;
  endforeach;

  if (isset($_SESSION["discount"])) {
    $priceDiscount = ($cartSum / 100) * $_SESSION["discount"];
  } else {
    $priceDiscount = 0;
  }
  $cartSumDiscount = $cartSum - $priceDiscount;

  if ($_SESSION["shipment"] == "zasilkovna") {
    if (!isset($_SESSION["zasilkovna"])) {
      //header("Location: cart.php");
    }
    $shipmentType = "Zásilkovna <br>" . str_replace(",", ", ", $_SESSION["zasilkovna"]);
    if ($cartSumDiscount >= 1000) {
      $shipmentFee = "Zdarma";
    } else {
      $shipmentFee = 90;
    }
  } else if ($_SESSION["shipment"] == "ppl_parcelshop") {
    if (!isset($_SESSION["ppl_parcelshop"])) {
      //header("Location: cart.php");
    }
    $shipmentType = "PPL <br>" . str_replace(",", ", ", $_SESSION["ppl_parcelshop"]);
    if ($cartSumDiscount >= 1000) {
      $shipmentFee = "Zdarma";
    } else {
      $shipmentFee = 79;
    }
  } else if ($_SESSION["shipment"] == "home") {
    $shipmentType = "Na adresu";
    if ($cartSumDiscount >= 1000) {
      $shipmentFee = "Zdarma";
    } else {
      $shipmentFee = 109;
    }
  } else {
    $shipmentType = "Osobní odběr";
    $shipmentFee = "Zdarma";
  }

  if ($shipmentFee != "Zdarma") {
    $cartSumDiscount += $shipmentFee;
  }

  // Validace formuláře
  $validationErrors = [];
  $formData = [];

  if (isset($_POST["order"])) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('CSRF útok detekován');
    }
    
    // Validace Jméno - písmena včetně diakritiky, pomlčky, mezery, 2-50 znaků
    if (isset($_POST["Name"])) {
      $formData["Name"] = trim($_POST["Name"]);
      if (empty($formData["Name"])) {
        $validationErrors["Name"] = "Jméno je povinné pole.";
      } elseif (!preg_match('/^[a-zA-ZáčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ\s\-]{2,50}$/u', $formData["Name"])) {
        $validationErrors["Name"] = "Jméno může obsahovat pouze písmena, pomlčky a mezery (2-50 znaků).";
      }
    } else {
      $validationErrors["Name"] = "Jméno je povinné pole.";
    }

    // Validace Příjmení - písmena včetně diakritiky, pomlčky, mezery, 2-50 znaků
    if (isset($_POST["Surname"])) {
      $formData["Surname"] = trim($_POST["Surname"]);
      if (empty($formData["Surname"])) {
        $validationErrors["Surname"] = "Příjmení je povinné pole.";
      } elseif (!preg_match('/^[a-zA-ZáčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ\s\-]{2,50}$/u', $formData["Surname"])) {
        $validationErrors["Surname"] = "Příjmení může obsahovat pouze písmena, pomlčky a mezery (2-50 znaků).";
      }
    } else {
      $validationErrors["Surname"] = "Příjmení je povinné pole.";
    }

    // Validace Email - standardní email formát
    if (isset($_POST["Email"])) {
      $formData["Email"] = trim($_POST["Email"]);
      if (empty($formData["Email"])) {
        $validationErrors["Email"] = "Email je povinné pole.";
      } elseif (!filter_var($formData["Email"], FILTER_VALIDATE_EMAIL)) {
        $validationErrors["Email"] = "Zadejte platnou emailovou adresu.";
      } elseif (strlen($formData["Email"]) > 100) {
        $validationErrors["Email"] = "Email může mít maximálně 100 znaků.";
      }
    } else {
      $validationErrors["Email"] = "Email je povinné pole.";
    }

    // Validace Telefon - český formát (+420, 00420, nebo 9 číslic)
    if (isset($_POST["phoneNumber"])) {
      $formData["phoneNumber"] = trim($_POST["phoneNumber"]);
      if (empty($formData["phoneNumber"])) {
        $validationErrors["phoneNumber"] = "Telefon je povinné pole.";
      } elseif (!preg_match('/^(\+420|00420)?[1-9][0-9]{8}$/', preg_replace('/\s+/', '', $formData["phoneNumber"]))) {
        $validationErrors["phoneNumber"] = "Zadejte platné české telefonní číslo (např. +420123456789 nebo 123456789).";
      }
    } else {
      $validationErrors["phoneNumber"] = "Telefon je povinné pole.";
    }

    // Validace Adresa - musí začínat ulicí (písmena), pak mezera/pomlčka, pak číslo
    if (isset($_POST["Address"])) {
      $formData["Address"] = trim($_POST["Address"]);
      if (empty($formData["Address"])) {
        $validationErrors["Address"] = "Adresa je povinné pole.";
      } elseif (!preg_match('/^[a-zA-ZáčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ]+[\s\-]+[0-9]+[a-zA-ZáčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ0-9\s\-\/\.]*$/u', $formData["Address"])) {
        $validationErrors["Address"] = "Adresa musí začínat názvem ulice, pak mezera a číslo popisné (např. Hlavní 123).";
      } elseif (strlen($formData["Address"]) > 100) {
        $validationErrors["Address"] = "Adresa může mít maximálně 100 znaků.";
      }
    } else {
      $validationErrors["Address"] = "Adresa je povinné pole.";
    }

    // Validace Město - písmena včetně diakritiky, čísla, pomlčky, mezery (např. Praha 5)
    if (isset($_POST["City"])) {
      $formData["City"] = trim($_POST["City"]);
      if (empty($formData["City"])) {
        $validationErrors["City"] = "Město je povinné pole.";
      } elseif (!preg_match('/^[a-zA-ZáčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ0-9\s\-]{2,50}$/u', $formData["City"])) {
        $validationErrors["City"] = "Město může obsahovat písmena, čísla, pomlčky a mezery (2-50 znaků).";
      }
    } else {
      $validationErrors["City"] = "Město je povinné pole.";
    }

    // Validace PSČ - 5 číslic, možná mezera (123 45 nebo 12345)
    if (isset($_POST["ZIP"])) {
      $formData["ZIP"] = trim($_POST["ZIP"]);
      if (empty($formData["ZIP"])) {
        $validationErrors["ZIP"] = "PSČ je povinné pole.";
      } elseif (!preg_match('/^[0-9]{3}\s?[0-9]{2}$/', $formData["ZIP"])) {
        $validationErrors["ZIP"] = "Zadejte platné PSČ ve formátu 123 45 nebo 12345.";
      }
    } else {
      $validationErrors["ZIP"] = "PSČ je povinné pole.";
    }

    // Validace Poznámka - volitelné, max 500 znaků
    if (isset($_POST["Note"])) {
      $formData["Note"] = trim($_POST["Note"]);
      if (strlen($formData["Note"]) > 500) {
        $validationErrors["Note"] = "Poznámka může mít maximálně 500 znaků.";
      }
    } else {
      $formData["Note"] = "";
    }

    // Uložení stavu GDPR checkboxu
    if (isset($_POST["GDPR"])) {
      $formData["GDPR"] = true;
    } else {
      $formData["GDPR"] = false;
    }

    // Pokud jsou chyby, zastavíme zpracování
    if (!empty($validationErrors)) {
      // Formulář se zobrazí znovu s chybami
    } else {
      // Validace prošla, pokračujeme ve zpracování
      $_POST = Arrayhtmlspecialchars($formData);
      if ($shipmentFee == "Zdarma") {
        $shipmentFee = 0;
      }
      if (!isset($_SESSION["discountCode"])) {
        $_POST["DiscountCode"] = "";
      } else {
        $_POST["DiscountCode"] = $_SESSION["discountCode"];
      }
      while (true) {
        $id = rand(100000, 999999);
        $idExistsCheck = selectSingleOrderById($pdo, $id);
        if ($idExistsCheck == NULL) {
          break;
        }
      }

      foreach ($_SESSION["cart"] as $key => $value) {
        // Rozdělíme klíč na produkt a variantu
        $parts = explode('|', $key);
        $productName = $parts[0];
        $variantName = isset($parts[1]) ? $parts[1] : null;
        
        // Získáme ID varianty, pokud existuje
        $variantId = null;
        if ($variantName) {
            $stmt = $pdo->prepare("SELECT ID FROM ProductVariants WHERE Variant = ? AND ProductName = ?");
            $stmt->execute([$variantName, $productName]);
            $variantResult = $stmt->fetch(PDO::FETCH_ASSOC);
            $variantId = $variantResult ? $variantResult['ID'] : null;
        }

        while (true) {
          $transactionId = rand(100000, 999999);
          $transactionIdExistsCheck = selectTransaction($pdo, $transactionId);
          if ($transactionIdExistsCheck == NULL) {
            break;
          }
        }

        //get current price of product
        $stmt = $pdo->prepare("select Price from Products where Name = ?");
        $result = $stmt->execute([$productName]);
        $attributes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $sql = "INSERT INTO Transactions (`ID`, `Date`, `Product`, `Price`, `Quantity`, `Place`, `OrderId`, `VariantId`) VALUES (?,?,?,?,?,?,?,?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$transactionId, date('Y-m-d H:i:s'), $productName, $attributes[0]["Price"], $value, "Eshop", $id, $variantId]);

        $sql = "UPDATE Products SET Available = Available - ?, Sold = Sold + ? WHERE Name = ? ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$value, $value, $productName]);
      }

      $_POST["id"] = $id;
      $_POST["ShipmentType"] = $shipmentType;
      $_POST["Payment"] = $_SESSION["payment"];
      $_POST["Price"] = $cartSum;
      $_POST["Discount"] = $priceDiscount;
      $_POST["ShipmentPrice"] = $shipmentFee;
      $_POST["OrderSum"] = $cartSumDiscount;

      if ($cartSumDiscount >= 1000) {
        $sql = "UPDATE Products SET Available = Available - 1 WHERE Name = 'Klíčenka malá' ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([]);
      }

      $headers = [
        'Content-Type' => 'application/x-www-form-urlencoded',
        'Accept' => 'application/x-www-form-urlencoded',
      ];

      // Define array of request body.
      $request_params = [
        'merchant' => $_ENV['COMGATE_MERCHANT'],
        'test' => '1',
        'price' => $_POST["OrderSum"] * 100,
        'curr' => 'CZK',
        'label' => 'eshop order',
        'refId' => $_POST["id"],
        'method' => 'ALL',
        'email' => $_POST["Email"],
        'fullName' => $_POST["Name"] . " " . $_POST["Surname"],
        'delivery' => 'HOME_DELIVERY',
        'category' => 'Dragons',
        'prepareOnly' => '1',
        'secret' => $_ENV['COMGATE_SECRET'],
      ];

      // demo mode
      $comgateRedirect = "";
      if (strpos(strtolower($_ENV['COMGATE_MERCHANT']), 'demo') !== false || $_ENV['COMGATE_MERCHANT'] === '123456' || empty($_ENV['COMGATE_MERCHANT'])) {
          // middle step pro demo
          $_POST["transactionId"] = "DEMO-BP-" . rand(100000, 999999);
          $comgateRedirect = "comgate_mock.php?refId=" . urlencode($_POST['id']) . "&price=" . urlencode($_POST['OrderSum']);
      } else {
          // real api pokud v provoznim rezimu
          $ch = curl_init();
          curl_setopt($ch, CURLOPT_URL, 'https://payments.comgate.cz/v1.0/create');
          curl_setopt($ch, CURLOPT_POST, 1);
          curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($request_params));
          curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
          curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

          try {
            $response = curl_exec($ch);

            if ($response === false) {
              throw new \Exception(curl_error($ch), curl_errno($ch));
            }

            $response = curl_unescape($ch, $response);
            parse_str($response, $responseArray);
            
            // spatny key 
            if (isset($responseArray["transId"])) {
                $comgateRedirect = $responseArray["redirect"];
                $_POST["transactionId"] = $responseArray["transId"];
            } else {
                die("Chyba API Comgate (pravděpodobně zlé přihlašovací údaje): " . print_r($responseArray, true));
            }
          } catch (\Exception $e) {
            // handle exception or api errors.
            die("Chyba při komunikaci s platební bránou: " . $e->getMessage());
          } finally {
            curl_close($ch);
          }
      }

      // save obejdnavka
      insertOrder($pdo, $_POST);

      // newsletter
      if (!isset($_POST['newsletter_opt_out'])) {
          try {
              $stmt = $pdo->prepare("SELECT id FROM Newsletter WHERE email = ?");
              $stmt->execute([$_POST['Email']]);
              if ($stmt->rowCount() == 0) {
                  $stmt = $pdo->prepare("INSERT INTO Newsletter (email) VALUES (?)");
                  $stmt->execute([$_POST['Email']]);
              }
          } catch (Exception $e) {
              error_log("Newsletter subscription failed: " . $e->getMessage());
          }
      }


      // faktura pdf
      $invoiceData = $_POST;
      $orderItems = [];
      foreach ($_SESSION["cart"] as $key => $value) {
          $parts = explode('|', $key);
          $productName = $parts[0];
          $variantName = isset($parts[1]) ? $parts[1] : null;
          $product = selectSingleProduct($pdo, $productName)[0];
          $itemName = $productName;
          if ($variantName) $itemName .= ' (' . $variantName . ')';
          $orderItems[] = [
              'name' => $itemName,
              'quantity' => $value,
              'price' => $product["Price"],
              'total' => $product["Price"] * $value
          ];
      }
      
      define('INVOICE_FOR_EMAIL', true);
      ob_start();
      try {
          include 'InvoiceGenerator.php';
          $pdfContent = ob_get_clean();
      } catch (Exception $e) {
          ob_end_clean();
          error_log("Chyba při generování PDF: " . $e->getMessage());
          $pdfContent = null;
      }

      // send email
      $mail = new PHPMailer(true);
      try {
        $mail->isSMTP();
        $mail->Host = $_ENV['MAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['MAIL_USERNAME'];
        $mail->Password = $_ENV['MAIL_PASSWORD'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8';

        $mail->setFrom($_ENV['MAIL_FROM'], $_ENV['MAIL_FROM_NAME']);
        $mail->addAddress($_POST['Email']);
        $mail->addCC('info@drackov.cz');

        $mail->isHTML(true);
        $mail->Subject = 'Potvrzení objednávky #' . $_POST['id'] . ' a faktura - Dráčkov';
        $mail->Body = '
              <div style="width: 100%; text-align: center;">
          <div style="display: inline-block; background-color: #000000; color: #ffffff; padding: 40px; font-family: Montserrat, Arial, sans-serif; text-align: left; max-width: 600px; border-radius: 20px;">
              <div style="text-align: center;">
                  <img src="cid:logo-icon" style="max-width: 65px;">
              </div>
              <h1>Děkujeme za Vaši objednávku!</h1>
              <p>Vaše objednávka číslo <strong>' . $_POST['id'] . '</strong> byla úspěšně přijata.</p>
              <p><strong>V příloze najdete fakturu k této objednávce.</strong></p>
              <p>Jakmile bude objednávka připravena k odeslání, budeme Vás informovat dalším emailem.</p>
              <p>Pěkný den přeje Dráčkov.</p>
              <div style="text-align: center;">
                  <a href="https://drackov.cz/order.php?order=' . $_POST['id'] . '" style="display: inline-block; background-color: #198754; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin-top: 20px;">Zobrazit stav objednávky</a>
              <div style="text-align: center;">
                  <img src="cid:logo" style="margin-top: 20px; max-width: 300px;">
              </div>
              <br>
              <p style="color: #888888; font-size: 14px; text-align: center;">&copy; ' . date('Y') . ' Dráčkov. Všechna práva vyhrazena.</p>
          </div>
      </div>';

        $mail->addEmbeddedImage('img/icons/drackov logo icon.png', 'logo-icon', 'logo-icon.png');
        $mail->addEmbeddedImage('img/icons/drackov logo.png', 'logo', 'logo.png');
        
        if ($pdfContent && !empty($pdfContent)) {
            $mail->addStringAttachment($pdfContent, 'faktura-' . $_POST['id'] . '.pdf', 'base64', 'application/pdf');
        }
        
        $mail->send();
      } catch (Exception $e) {
        error_log("Chyba při odesílání emailu pro objednávku " . $_POST['id'] . ": " . $e->getMessage());
      }

      unset($_SESSION["cart"]);
      unset($_SESSION["discountCode"]);
      unset($_SESSION["discount"]);

      // redirect
      header("Location: $comgateRedirect");
      exit();
    } // konec else bloku - validace prošla
  } // konec if (isset($_POST["order"]))
  
  // Inicializace pro zobrazení formuláře
  if (!isset($formData)) {
    $formData = [];
  }
  if (!isset($validationErrors)) {
    $validationErrors = [];
  }
  // Inicializace GDPR checkboxu
  if (!isset($formData['GDPR'])) {
    $formData['GDPR'] = false;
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
                <h3 class="pt-3" data-aos="fade-up"><a class=" btn-light btn btn-lg " href="index.php">Domů
                  </a><a class=" btn-success btn btn-lg m-3" href="products.php">Produkty
                  </a>
                </h3>
              </div>
            </div>
          </div>
        </div>

      </div>

    <?php else: ?>
      <div class="container">
        <div class="row d-flex justify-content-center py-vh-5 pb-0" data-aos="fade-down">
          <div class="col-12 col-lg-10 col-xl-8">
            <div class="row">
              <div class="col-12">
                <h1 class="display-1 fw-bold lead border-bottom pt-3">Dodací údaje
                </h1>
              </div>
            </div>
          </div>

          <div class="col-12 col-lg-10 col-xl-8">
            <div class="row d-flex align-items-start" data-aos="fade-up">
              <form class="row mx-0" method="post" id="checkoutForm" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="col-12 col-lg-8 mt-5 order-sm-2 order-lg-1 px-0 px-lg-3" data-aos="fade-right">
                  <div class="d-flex align-items-center">
                    <div class="mb-2 col-5">
                      <label for="name" class="form-label">Jméno*</label>
                      <input type="text" class="form-control form-control-lg text-secondary bg-gray-900 <?= isset($validationErrors['Name']) ? 'border-danger' : 'border-dark' ?>" required id="name" name="Name" value="<?= isset($formData['Name']) ? htmlspecialchars($formData['Name']) : '' ?>" aria-describedby="name">
                      <?php if (isset($validationErrors['Name'])): ?>
                        <small class="text-danger"><?= htmlspecialchars($validationErrors['Name']) ?></small>
                      <?php endif; ?>
                    </div>
                    <div class="mb-2 offset-1 col-6">
                      <label for="surname" class="form-label">Příjmení*</label>
                      <input type="text" class="form-control form-control-lg text-secondary bg-gray-900 <?= isset($validationErrors['Surname']) ? 'border-danger' : 'border-dark' ?>" required id="surname" name="Surname" value="<?= isset($formData['Surname']) ? htmlspecialchars($formData['Surname']) : '' ?>" aria-describedby="surname">
                      <?php if (isset($validationErrors['Surname'])): ?>
                        <small class="text-danger"><?= htmlspecialchars($validationErrors['Surname']) ?></small>
                      <?php endif; ?>
                    </div>
                  </div>
                  <div class="mb-2">
                    <label for="Email" class="form-label">Emailová adresa*</label>
                    <input type="email" class="form-control form-control-lg text-secondary bg-gray-900 <?= isset($validationErrors['Email']) ? 'border-danger' : 'border-dark' ?>" required id="Email" name="Email" value="<?= isset($formData['Email']) ? htmlspecialchars($formData['Email']) : '' ?>" aria-describedby="email">
                    <?php if (isset($validationErrors['Email'])): ?>
                      <small class="text-danger"><?= htmlspecialchars($validationErrors['Email']) ?></small>
                    <?php endif; ?>
                  </div>
                  <div class="mb-2">
                    <label for="phoneNumber" class="form-label">Telefon*</label>
                    <input type="text" class="form-control form-control-lg text-secondary bg-gray-900 <?= isset($validationErrors['phoneNumber']) ? 'border-danger' : 'border-dark' ?>" required id="phoneNumber" name="phoneNumber" value="<?= isset($formData['phoneNumber']) ? htmlspecialchars($formData['phoneNumber']) : '' ?>">
                    <?php if (isset($validationErrors['phoneNumber'])): ?>
                      <small class="text-danger"><?= htmlspecialchars($validationErrors['phoneNumber']) ?></small>
                    <?php endif; ?>
                  </div>
                  <div class="mb-2">
                    <label for="Address" class="form-label">Ulice a číslo domu*</label>
                    <input type="text" class="form-control form-control-lg text-secondary bg-gray-900 <?= isset($validationErrors['Address']) ? 'border-danger' : 'border-dark' ?>" required id="Address" name="Address" value="<?= isset($formData['Address']) ? htmlspecialchars($formData['Address']) : '' ?>">
                    <?php if (isset($validationErrors['Address'])): ?>
                      <small class="text-danger"><?= htmlspecialchars($validationErrors['Address']) ?></small>
                    <?php endif; ?>
                  </div>
                  <div class="d-flex align-items-center">
                    <div class="mb-2 col-6">
                      <label for="City" class="form-label">Město*</label>
                      <input type="text" class="form-control form-control-lg text-secondary bg-gray-900 <?= isset($validationErrors['City']) ? 'border-danger' : 'border-dark' ?>" required id="City" name="City" value="<?= isset($formData['City']) ? htmlspecialchars($formData['City']) : '' ?>">
                      <?php if (isset($validationErrors['City'])): ?>
                        <small class="text-danger"><?= htmlspecialchars($validationErrors['City']) ?></small>
                      <?php endif; ?>
                    </div>
                    <div class="mb-2 offset-1 col-5">
                      <label for="ZIP" class="form-label">PSČ*</label>
                      <input type="text" class="form-control form-control-lg text-secondary bg-gray-900 <?= isset($validationErrors['ZIP']) ? 'border-danger' : 'border-dark' ?>" required id="ZIP" name="ZIP" value="<?= isset($formData['ZIP']) ? htmlspecialchars($formData['ZIP']) : '' ?>">
                      <?php if (isset($validationErrors['ZIP'])): ?>
                        <small class="text-danger"><?= htmlspecialchars($validationErrors['ZIP']) ?></small>
                      <?php endif; ?>
                    </div>
                  </div>
                  <div class="mb-2">
                    <label for="Note" class="form-label">Poznámka</label>
                    <textarea class="form-control form-control-lg text-secondary bg-gray-900 <?= isset($validationErrors['Note']) ? 'border-danger' : 'border-dark' ?>" id="Note" name="Note"><?= isset($formData['Note']) ? htmlspecialchars($formData['Note']) : '' ?></textarea>
                    <?php if (isset($validationErrors['Note'])): ?>
                      <small class="text-danger"><?= htmlspecialchars($validationErrors['Note']) ?></small>
                    <?php endif; ?>
                  </div>
                  <span>Pole označená * jsou povinná.</span>
                  <div class="form-check mt-3">
                    <input type="checkbox" class="form-check-input" id="newsletter_opt_out" name="newsletter_opt_out">
                    <label class="form-check-label" for="newsletter_opt_out">Nepřeji si dostávat reklamní sdělení</label>
                  </div>
                  <div class="mb-2 form-check py-3">
                    <input type="checkbox" class="form-check-input " required id="GDPR" name="GDPR" <?= isset($formData['GDPR']) && $formData['GDPR'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="GDPR">Zaškrtnutím tohoto tlačítka vyjadřujete souhlas s <a href="./legal-documents.php" target="_blank"><strong><u>obchodními podmínkami, reklamačním řádem a GDPR</u></strong></a>.</label>
                  </div>

                </div>
                <div class="col-12 col-lg-4 order-sm-1 order-lg-2 px-0 px-lg-3" data-aos="fade-left">
                  <div class="bg-gray-900 rounded-5 p-4  mt-5">
                    <h3 class="h4 text-center mb-4">Rekapitulace</h3>
                    <div class="d-flex">
                      <p class="text-secondary col text-start">
                        Doprava
                      </p>
                      <p class="text-right col text-end"><b><?= $shipmentType ?></b><small></small></p>
                    </div>
                    <div class="d-flex">
                      <p class="text-secondary col text-start">
                        Platba
                      </p>
                      <p class="text-right col text-end"><b><?= $_SESSION["payment"] ?></b></p>
                    </div>
                    <h3 class="h4 text-center mt-5 mb-3">Součet</h3>
                    <div class="d-flex">
                      <p class="text-secondary col text-start">
                        Produkty
                      </p>
                      <p class="text-right col text-end"><?= $cartSum ?> Kč</p>
                    </div>

                    <div class="d-flex">
                      <p class="text-secondary text-gray-900 col text-start">
                        Sleva
                      </p>
                      <p class="text-right col text-end">- <?= $priceDiscount ?> Kč</p>
                    </div>

                    <div class="d-flex mb-3">
                      <p class="text-secondary col text-start">
                        Doprava
                      </p>
                      <p class="text-right col text-end"><?= $shipmentFee ?> <?php if ($shipmentFee != "Zdarma") {
                                                                                echo "Kč";
                                                                              } ?></p>
                    </div>

                    <div class="d-flex border-top">
                      <p class="text-secondary col text-start mt-2">
                        Celkem
                      </p>
                      <p class="text-right col text-end mt-2"><b><?= $cartSumDiscount ?> Kč</b></p>
                    </div>
                  </div>
                </div>
                <div class="order-sm-3 px-0">
                  <div class="col-4 my-3 p-0 float-start">
                    <a href="cart.php" class="btn btn-light btn-xl float-start">Zpět</a>
                  </div>
                  <div class="col-4 my-3 p-0 float-end">
                    <button type="submit" name="order" class="btn btn-success btn-xl float-end">Objednat</button>
                  </div>
                </div>
              </form>
              
              <script>
              document.getElementById('checkoutForm').addEventListener('submit', function(e) {
                  let valid = true;
                  const validationRules = {
                      'name': {
                          pattern: /^[a-zA-ZáčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ\s\-]{2,50}$/i,
                          error: 'Jméno může obsahovat pouze písmena, pomlčky a mezery (2-50 znaků).'
                      },
                      'surname': {
                          pattern: /^[a-zA-ZáčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ\s\-]{2,50}$/i,
                          error: 'Příjmení může obsahovat pouze písmena, pomlčky a mezery (2-50 znaků).'
                      },
                      'Email': {
                          pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
                          error: 'Zadejte platnou emailovou adresu.'
                      },
                      'phoneNumber': {
                          pattern: /^(\+420|00420)?[1-9][0-9]{8}$/,
                          error: 'Zadejte platné české telefonní číslo (např. +420123456789).',
                          transform: val => val.replace(/\s+/g, '')
                      },
                      'Address': {
                          pattern: /^[a-zA-ZáčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ]+[\s\-]+[0-9]+[a-zA-ZáčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ0-9\s\-\/\.]*$/i,
                          error: 'Adresa musí začínat názvem ulice, pak mezera a číslo popisné (např. Hlavní 123).'
                      },
                      'City': {
                          pattern: /^[a-zA-ZáčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ0-9\s\-]{2,50}$/i,
                          error: 'Město může obsahovat písmena, čísla, pomlčky a mezery (2-50 znaků).'
                      },
                      'ZIP': {
                          pattern: /^[0-9]{3}\s?[0-9]{2}$/,
                          error: 'Zadejte platné PSČ ve formátu 123 45 nebo 12345.'
                      }
                  };

                  // Reset errors
                  document.querySelectorAll('.text-danger').forEach(el => el.textContent = '');
                  document.querySelectorAll('.border-danger').forEach(el => {
                      el.classList.remove('border-danger');
                      el.classList.add('border-dark');
                  });

                  for (let id in validationRules) {
                      const input = document.getElementById(id);
                      if (!input) continue;
                      
                      let value = input.value.trim();
                      if (validationRules[id].transform) {
                          value = validationRules[id].transform(value);
                      }

                      if (!value.match(validationRules[id].pattern)) {
                          valid = false;
                          input.classList.remove('border-dark');
                          input.classList.add('border-danger');
                          
                          let errorEl = input.nextElementSibling;
                          while (errorEl && errorEl.tagName !== 'SMALL') {
                              errorEl = errorEl.nextElementSibling;
                          }
                          
                          if (errorEl && errorEl.className.includes('text-danger')) {
                              errorEl.textContent = validationRules[id].error;
                          } else {
                              const small = document.createElement('small');
                              small.className = 'text-danger';
                              small.textContent = validationRules[id].error;
                              input.parentNode.appendChild(small);
                          }
                      }
                  }

                  // gdpr check 
                  if (!document.getElementById('GDPR').checked) {
                      valid = false;
                  }

                  if (!valid) {
                      e.preventDefault();
                      // scroll
                      const firstError = document.querySelector('.border-danger');
                      if (firstError) {
                          firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                      }
                  }
              });
              </script>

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