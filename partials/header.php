<?php
$activePage = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$navItems = [
    'index.php' => 'Accueil',
    'about.php' => 'Notre démarche',
    'blog.php' => 'Ressources',
    'contact.php' => 'Contact',
];
?>
<a class="skip-link" href="#main-content">Passer au contenu</a>
<header class="site-header">
  <div class="header-inner">
    <a class="brand" href="index.php" aria-label="Blue Life Harmony, accueil">
      <img src="assets/img/logo.png" alt="" width="52" height="52">
      <span class="brand-name">Blue Life <strong>Harmony</strong></span>
    </a>
    <button class="nav-toggle" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="primary-navigation">
      <span></span><span></span><span></span>
    </button>
    <nav class="main-nav" id="primary-navigation" aria-label="Navigation principale">
      <ul>
        <?php foreach ($navItems as $page => $label): ?>
          <li>
            <a href="<?= htmlspecialchars($page, ENT_QUOTES, 'UTF-8') ?>"
               <?= $activePage === $page ? 'aria-current="page"' : '' ?>>
              <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
      <a class="nav-account" href="login.php">Espace personnel <span aria-hidden="true">↗</span></a>
    </nav>
  </div>
</header>
<script src="assets/js/index.js" defer></script>
