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
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    if (!$email || $password === '') {
        $error = 'Identifiants incorrects. Vérifiez vos informations.';
    } else {
        $statement = $lien->prepare('SELECT id, email, password, nom, prenom FROM users WHERE email = ? LIMIT 1');
        $statement->bind_param('s', $email);
        $statement->execute();
        $user = $statement->get_result()->fetch_assoc();
        $statement->close();
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
            unset($user['password']);
            $_SESSION['user'] = $user;
            header('Location: espaceperso/index.php');
            exit;
        }
        $error = 'Identifiants incorrects. Vérifiez vos informations.';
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
  <title>Connexion — Blue Life Harmony</title>
  <link rel="icon" type="image/png" href="assets/img/logo.png">
  <link rel="stylesheet" href="assets/css/main.css">
  <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>
<main id="main-content" class="auth-page">
  <section class="auth-card" aria-labelledby="auth-title">
    <span class="eyebrow">Espace personnel</span>
    <h1 id="auth-title">Bon retour parmi nous.</h1>
    <p class="auth-copy">Connectez-vous pour accéder à votre espace personnel.</p>
    <?php if ($error !== null): ?><p class="form-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <form action="login.php" method="post">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
      <div class="form-group"><label for="email">Adresse e-mail</label><input type="email" id="email" name="email" autocomplete="email" required></div>
      <div class="form-group"><label for="password">Mot de passe</label><input type="password" id="password" name="password" autocomplete="current-password" required></div>
      <button type="submit">Se connecter</button>
    </form>
    <p class="auth-switch">Pas encore de compte ? <a href="signup.php">Créer un compte</a></p>
  </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
