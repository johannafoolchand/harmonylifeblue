<?php
$activePage = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$navItems = [
    'index.php' => 'Accueil',
    'parcours.php' => 'Parcours',
    'blog.php' => 'Ressources',
    'faq.php' => 'FAQ',
    'about.php' => 'Le projet',
];
?>
<a class="skip-link" href="#main-content">Passer au contenu</a>
<header class="site-header">
  <div class="header-inner">
    <a class="brand" href="index.php" aria-label="Blue Life Harmony, accueil">
      <img src="assets/img/logo.png" alt="" width="48" height="48">
      <span class="brand-name">Blue Life <strong>Harmony</strong><small>COMPRENDRE · ACCUEILLIR · INCLURE</small></span>
    </a>
    <button class="nav-toggle" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="primary-navigation"><span></span><span></span><span></span></button>
    <nav class="main-nav" id="primary-navigation" aria-label="Navigation principale">
      <ul>
        <?php foreach ($navItems as $page => $label): ?>
          <li><a href="<?= htmlspecialchars($page, ENT_QUOTES, 'UTF-8') ?>" <?= $activePage === $page ? 'aria-current="page"' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></a></li>
        <?php endforeach; ?>
      </ul>
      <a class="nav-contact" href="contact.php">Nous contacter <span aria-hidden="true">↗</span></a>
    </nav>
    <details class="accessibility-menu">
      <summary aria-label="Options d’accessibilité" title="Options d’accessibilité"><span aria-hidden="true">Aa</span></summary>
      <div class="accessibility-panel">
        <p class="accessibility-title">Confort de lecture</p>
        <button type="button" data-font-toggle aria-pressed="false">Agrandir le texte</button>
        <button type="button" data-contrast-toggle aria-pressed="false">Contraste renforcé</button>
        <button type="button" data-motion-toggle aria-pressed="false">Réduire les animations</button>
        <button type="button" data-accessibility-reset>Réinitialiser</button>
        <span class="sr-only" data-accessibility-status aria-live="polite"></span>
      </div>
    </details>
  </div>
</header>
<script src="assets/js/index.js" defer></script>
<script src="assets/js/platform.js" defer></script>
