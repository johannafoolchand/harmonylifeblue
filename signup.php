<?php
declare(strict_types=1);
require_once __DIR__ . '/scripts/session.php';
require_once __DIR__ . '/scripts/config.php';
if (isset($_SESSION['user'])) {
    header('Location: espaceperso/index.php');
    exit;
}
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $error = 'Votre session a expiré. Actualisez la page puis réessayez.';
    } else {
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    if ($firstname === '' || $lastname === '' || mb_strlen($firstname) > 200 || mb_strlen($lastname) > 200 || !$email || strlen($password) < 12 || strlen($password) > 72 || strlen($email) > 100) {
        $error = 'Vérifiez les champs. Le mot de passe doit contenir entre 12 et 72 octets et l’adresse e-mail ne doit pas dépasser 100 caractères.';
    } else {
        $check = $lien->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $check->bind_param('s', $email);
        $check->execute();
        $exists = $check->get_result()->fetch_assoc();
        $check->close();
        if ($exists) {
            $error = 'Cette adresse e-mail est déjà utilisée.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $lien->prepare('INSERT INTO users (prenom, nom, email, password) VALUES (?, ?, ?, ?)');
            $insert->bind_param('ssss', $firstname, $lastname, $email, $hash);
            try {
                $insert->execute();
                $userId = $insert->insert_id;
                $insert->close();
                session_regenerate_id(true);
                $_SESSION['user'] = ['id' => $userId, 'prenom' => $firstname, 'nom' => $lastname, 'email' => $email];
                $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
                header('Location: espaceperso/index.php');
                exit;
            } catch (mysqli_sql_exception $exception) {
                $insert->close();
                if ((int) $exception->getCode() === 1062) {
                    $error = 'Cette adresse e-mail est déjà utilisée.';
                } else {
                    error_log('Blue Life Harmony registration failed: ' . $exception->getMessage());
                    $error = 'La création du compte est momentanément impossible. Réessayez plus tard.';
                }
            }
        }
    }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#173b55">
  <title>Créer un compte — Blue Life Harmony</title>
  <link rel="icon" type="image/png" href="assets/img/logo.png">
  <link rel="stylesheet" href="assets/css/main.css">
  <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>
<main id="main-content" class="auth-page">
  <section class="auth-card" aria-labelledby="auth-title">
    <span class="eyebrow">Espace personnel</span>
    <h1 id="auth-title">Créer un compte.</h1>
    <p class="auth-copy">Quelques informations pour rejoindre votre espace personnel.</p>
    <?php if ($error !== null): ?><p class="form-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <form action="signup.php" method="post">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
      <div class="form-group"><label for="firstname">Prénom</label><input type="text" id="firstname" name="firstname" maxlength="200" autocomplete="given-name" required></div>
      <div class="form-group"><label for="lastname">Nom</label><input type="text" id="lastname" name="lastname" maxlength="200" autocomplete="family-name" required></div>
      <div class="form-group"><label for="email">Adresse e-mail</label><input type="email" id="email" name="email" maxlength="100" autocomplete="email" required></div>
      <div class="form-group"><label for="password">Mot de passe (12 caractères minimum)</label><input type="password" id="password" name="password" minlength="12" maxlength="72" autocomplete="new-password" required></div>
      <button type="submit">Créer mon compte</button>
    </form>
    <p class="auth-switch">Déjà inscrit ? <a href="login.php">Se connecter</a></p>
  </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
