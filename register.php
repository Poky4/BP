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
  <title>Dráčkov | Registrace</title>
  <link rel="stylesheet" href="css/theme.css">


</head>

<body class="d-flex h-100 w-100 bg-black text-white" data-bs-spy="scroll" data-bs-target="#navScroll">
  <?php include 'db.php';
  $validationErrors = [];
  $formData = [];
  if (isset($_SESSION["User"])) {
    header("Location: index.php");
    exit();
  }
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  if (isset($_POST["Register"])) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('CSRF útok detekován');
    }
    
    $formData = Arrayhtmlspecialchars($_POST);
    
    // check if email exists
    $existingUser = selectUser($pdo, $formData["Email"]);
    if (!empty($existingUser)) {
      $validationErrors["Email"] = "Tento Email už někdo používá.";
    }

    if ($formData["Password"] != $formData["CheckPassword"]) {
      $validationErrors["CheckPassword"] = "Hesla se neshodují.";
    }

    if (!preg_match('/^(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z]).{8,16}$/', $formData["Password"])) {
      $validationErrors["Password"] = "Heslo musí mít 8-16 znaků, velká a malá písmena a čísla.";
    }

    if (empty($validationErrors)) {
      registerUser($pdo, $formData);
      $successMessage = "Registrace proběhla úspěšně.";
      // complete
      $formData = [];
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
          <h1>Registrace</h1>

          <form class="row" method="post" id="registerForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <div class="col-12">
              <div class="mb-3 mt-3">
                <label for="Email" class="form-label">Emailová adresa</label>
                <input type="email" class="form-control form-control-lg bg-gray-800 border-dark <?= isset($validationErrors['Email']) ? 'border-danger' : '' ?>" required id="Email" name="Email"
                  value="<?= isset($formData['Email']) ? htmlspecialchars($formData['Email']) : '' ?>" aria-describedby="email">
                <?php if (isset($validationErrors['Email'])): ?>
                  <small class="text-danger"><?= $validationErrors['Email'] ?></small>
                <?php endif; ?>
              </div>
              <div class="mb-3">
                <label for="name" class="form-label">Jméno</label>
                <input type="text" class="form-control form-control-lg bg-gray-800 border-dark" required id="name" name="Name"
                  value="<?= isset($formData['Name']) ? htmlspecialchars($formData['Name']) : '' ?>" aria-describedby="name">
              </div>
              <div class="mb-3">
                <label for="surname" class="form-label">Příjmení</label>
                <input type="text" class="form-control form-control-lg bg-gray-800 border-dark" required id="surname" name="Surname"
                  value="<?= isset($formData['Surname']) ? htmlspecialchars($formData['Surname']) : '' ?>" aria-describedby="surname">
              </div>
              <div class="mb-3">
                <label for="password" class="form-label">Heslo</label>
                <input type="password" class="form-control form-control-lg bg-gray-800 border-dark <?= isset($validationErrors['Password']) ? 'border-danger' : '' ?>" required id="password" name="Password">
                <?php if (isset($validationErrors['Password'])): ?>
                  <small class="text-danger"><?= $validationErrors['Password'] ?></small>
                <?php endif; ?>
              </div>
              <div class="mb-3">
                <label for="checkPassword" class="form-label">Heslo znovu</label>
                <input type="password" class="form-control form-control-lg bg-gray-800 border-dark <?= isset($validationErrors['CheckPassword']) ? 'border-danger' : '' ?>" required id="checkPassword" name="CheckPassword">
                <?php if (isset($validationErrors['CheckPassword'])): ?>
                  <small class="text-danger"><?= $validationErrors['CheckPassword'] ?></small>
                <?php endif; ?>
              </div>
              <div class="mb-2 form-check py-3">
                <input type="checkbox" class="form-check-input" required id="GDPR">
                <label class="form-check-label" for="GDPR">Zaškrtnutím toho políčka a odesláním formuláře
                  souhlasíte se <strong>zpracováním osobních údajů</strong>.</label>
              </div>
              <p class="mb-5">Už máte účet? <a class="text-secondary" href="login.php">Přihlášení</a></p>
              <button type="submit" name="Register" class="btn btn-white btn-xl mb-4">Registrovat</button>
              <div class="mb-3">
                <?php if (isset($successMessage)): ?>
                  <h5 class="text-success"><?= $successMessage ?></h5>
                <?php endif; ?>
              </div>
            </div>
          </form>
          
          <script>
          document.getElementById('registerForm').addEventListener('submit', function(e) {
              let valid = true;
              const errors = {
                  'Email': '',
                  'Password': '',
                  'CheckPassword': ''
              };
              
              // reset errors
              document.querySelectorAll('.text-danger').forEach(el => el.textContent = '');
              document.querySelectorAll('.border-danger').forEach(el => el.classList.remove('border-danger'));

              const email = document.getElementById('Email');
              const password = document.getElementById('password');
              const checkPassword = document.getElementById('checkPassword');
              const name = document.getElementById('name');
              const surname = document.getElementById('surname');
              const gdpr = document.getElementById('GDPR');

              if (!email.value.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
                  errors['Email'] = 'Zadejte platnou emailovou adresu.';
                  valid = false;
              }

              if (!password.value.match(/^(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z]).{8,16}$/)) {
                  errors['Password'] = 'Heslo musí mít 8-16 znaků, velká a malá písmena a čísla.';
                  valid = false;
              }

              if (password.value !== checkPassword.value) {
                  errors['CheckPassword'] = 'Hesla se neshodují.';
                  valid = false;
              }

              if (!gdpr.checked) {
                  valid = false;
              }

              if (!valid) {
                  e.preventDefault();
                  for (let id in errors) {
                      if (errors[id]) {
                          const input = document.getElementById(id.charAt(0).toLowerCase() + id.slice(1)) || document.getElementById(id);
                          input.classList.add('border-danger');
                          let errorEl = input.nextElementSibling;
                          if (errorEl && errorEl.tagName === 'SMALL') {
                              errorEl.textContent = errors[id];
                          } else {
                              // If small doesn't exist, create it (for password/checkPassword if not there)
                              const small = document.createElement('small');
                              small.className = 'text-danger';
                              small.textContent = errors[id];
                              input.parentNode.appendChild(small);
                          }
                      }
                  }
              }
          });
          </script>

        </main>
      </div>

      <div class="col-12 col-md-5 col-lg-6 col-xl-7 p-0">
      <img src="img/products/b123c8c7-e488-4e5c-8b7f-480254f777bf.jpg" width="100%" height="100%" style="object-fit: cover; filter: blur(8px);
  -webkit-filter: blur(8px);" >
      </div>

    </div>

  </div>
</body>

</html>