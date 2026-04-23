<?php session_start(); ?>
<?php include 'gtm.php'; ?>
<!doctype html>
<html class="h-100" lang="en">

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
  <title>Dráčkov | Přihlášení</title>
  <link rel="stylesheet" href="css/theme.css">


</head>

<body class="d-flex h-100 w-100 bg-black text-white" data-bs-spy="scroll" data-bs-target="#navScroll">
  <?php include 'db.php';
  $error = false;
  $formData = [];
  if(isset($_SESSION["User"])){
    header("Location: index.php");
    exit();
  }
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  if (isset($_POST["Login"])) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('CSRF útok detekován');
    }
    $formData = Arrayhtmlspecialchars($_POST);
    $user = selectUser($pdo, $formData["Email"]);
    
    if ($user == NULL) {
      $error = "Účet s tímto Emailem neexistuje.";
    } else if (!password_verify($formData["Password"], $user[0]["Password"])) {
      $error = "Zadali jste nesprávné heslo.";
    }

    if ($error === false) {
      // obnova session
      session_regenerate_id(true);
      $_SESSION["User"] = $user[0];

      // remember me
      if (isset($_POST['Remember']) && $_POST['Remember'] === 'on') {
        $lifetime = 60 * 60 * 24 * 30; // 30 dní
        $params = session_get_cookie_params();
        // session cookie
        setcookie(
          session_name(),
          session_id(),
          [
            'expires' => time() + $lifetime,
            'path' => $params['path'] ?: '/',
            'domain' => $params['domain'] ?: '',
            'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            'httponly' => true,
            'samesite' => 'Lax'
          ]
        );
        // maxlife
        @ini_set('session.gc_maxlifetime', (string)$lifetime);
      }

      header("Location: index.php");
      exit();
    }
  }
  ?>
  <div class="h-100 container-fluid">
    <div class="h-100 row d-flex align-items-stretch">

      <div class="col-12 col-md-7 col-lg-6 col-xl-5 d-flex align-items-start flex-column px-vw-5">

        <header class="mb-auto py-vh-2 col-12">
          <a class="navbar-brand pe-md-4 fs-4 col-12 col-md-auto text-center" href="index.php">
            <img src="img/icons/drackov logo white.png" width="40" height="40" fill="currentColor" class="bi bi-stack"
              viewBox="0 0 16 16">

            <span class="ms-md-1 mt-1 fw-bolder me-md-5">Dráčkov</span>
          </a>

        </header>
        <main class="mb-auto col-12">
          <h1>Přihlášení</h1>
          <form class="row" method="POST" id="loginForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <div class="col-12">
              <div class="mb-3">
                <label for="email" class="form-label">Emailová adresa</label>
                <input type="email" name="Email" class="form-control form-control-lg bg-gray-800 border-dark <?= ($error && strpos($error, 'Email') !== false) ? 'border-danger' : '' ?>" id="email"
                  value="<?= isset($formData['Email']) ? htmlspecialchars($formData['Email']) : '' ?>" aria-describedby="emailHelp">
              </div>
              <div class="mb-3">
                <label for="password" class="form-label">Heslo</label>
                <input type="password" name="Password" class="form-control form-control-lg bg-gray-800 border-dark <?= ($error && strpos($error, 'heslo') !== false) ? 'border-danger' : '' ?>"
                  id="password">
              </div>
              <div class="mb-2 form-check py-3">
                <input type="checkbox" name="Remember" checked class="form-check-input" id="exampleCheck1">
                <label class="form-check-label" for="exampleCheck1">Zachovat přihlášení</label>
              </div>
              <p class="mb-5">Ještě nemáte účet? <a class="text-secondary" href="register.php">Registrace</a></p>
              <button type="submit" name="Login" class="btn btn-white btn-xl mb-4">Přihlásit se</button>
              <div class="mb-3">
                <?php if ($error != false): ?>
                  <h5 class="text-danger"><?= $error ?></h5>
                <?php endif; ?>
              </div>
            </div>
          </form>
          
          <script>
          document.getElementById('loginForm').addEventListener('submit', function(e) {
              const email = document.getElementById('email');
              const password = document.getElementById('password');
              let valid = true;
              
              // reset errors
              email.classList.remove('border-danger');
              password.classList.remove('border-danger');
              const errorHeader = document.querySelector('.text-danger');
              if (errorHeader) errorHeader.textContent = '';

              if (!email.value.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
                  email.classList.add('border-danger');
                  valid = false;
              }
              
              if (password.value === '') {
                  password.classList.add('border-danger');
                  valid = false;
              }

              if (!valid) {
                  e.preventDefault();
              }
          });
          </script>

        </main>
      </div>

      <div class="col-12 col-md-5 col-lg-6 col-xl-7 p-0">
      <img src="img/products/2b8ff148-23a3-4938-9f1e-4f405b12c9da.jpg" width="100%" height="100%" style="object-fit: cover; filter: blur(5px);
  -webkit-filter: blur(5px);"  >
      </div>

    </div>

  </div>
</body>

</html>