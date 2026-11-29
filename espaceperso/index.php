<?php
declare(strict_types=1);
require_once __DIR__ . '/../scripts/session.php';
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}
$user = $_SESSION['user'];
$firstname = htmlspecialchars($user['prenom'] ?? '', ENT_QUOTES, 'UTF-8');
$lastname = htmlspecialchars($user['nom'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#173b55">
  <title>Espace personnel — Blue Life Harmony</title>
  <link rel="stylesheet" href="assets/css/main.css">
  <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
<header class="dashboard-header">
  <a class="logo" href="../index.php">
    <img src="assets/img/logo.png" alt="" width="48" height="48">
    <p>Blue <span>Life</span> <span>Harmony</span></p>
  </a>
  <nav class="user-info" aria-label="Compte"><form action="../logout.php" method="post"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>"><button type="submit" class="logout-button">Déconnexion</button></form></nav>
</header>
<main id="main-content" class="dashboard">
  <span style="color:#477d9e;font-size:.75rem;font-weight:800;letter-spacing:.14em;text-transform:uppercase">Espace personnel</span>
  <h1>Espace personnel</h1>
  <p>Bienvenue <?= $firstname ?> <?= $lastname ?>.</p>
  <section class="dashboard-card">
    <h2>Votre espace</h2>
    <p>Votre compte est actif. De nouvelles fonctionnalités pourront être ajoutées ici au fil de l’évolution du projet.</p>
  </section>
</main>
<footer class="footer"><p>© <?= date('Y') ?> Blue Life Harmony. Tous droits réservés.</p></footer>
</body>
</html>
