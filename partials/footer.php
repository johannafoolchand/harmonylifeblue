<footer class="site-footer">
  <div class="footer-inner">
    <div class="footer-intro">
      <a class="footer-brand" href="index.php">Blue Life <strong>Harmony</strong></a>
      <p>Un espace pour mieux comprendre l’autisme, respecter les singularités et faire progresser l’inclusion au quotidien.</p>
      <span class="footer-signature">COMPRENDRE · ACCUEILLIR · INCLURE</span>
    </div>
    <div class="footer-column">
      <h2>Explorer</h2>
      <a href="parcours.php">Choisir mon parcours</a><a href="blog.php">Centre de ressources</a><a href="faq.php">Questions fréquentes</a><a href="about.php">Notre démarche</a>
    </div>
    <div class="footer-column">
      <h2>Ressources utiles</h2>
      <a href="https://www.autismeinfoservice.fr/" target="_blank" rel="noopener noreferrer">Autisme et TND Info Service ↗</a>
      <a href="https://www.has-sante.fr/" target="_blank" rel="noopener noreferrer">Haute Autorité de Santé ↗</a>
      <a href="https://maisondelautisme.gouv.fr/" target="_blank" rel="noopener noreferrer">Maison de l’autisme ↗</a>
      <a href="contact.php">Nous écrire</a>
    </div>
    <div class="footer-bottom">
      <span>© <?= date('Y') ?> Blue Life Harmony</span>
      <span>Un projet indépendant de sensibilisation. Les contenus ne remplacent pas un avis professionnel.</span>
    </div>
  </div>
</footer>

<?php
$currentMusicPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
if (in_array($currentMusicPage, ['index.php', 'about.php'], true)):
?>
<iframe
  class="ambient-audio"
  src="https://www.youtube-nocookie.com/embed/EyAK6lywxvk?autoplay=1&loop=1&playlist=EyAK6lywxvk&controls=0&playsinline=1&rel=0"
  title="Musique d’ambiance"
  aria-hidden="true"
  tabindex="-1"
  allow="autoplay; encrypted-media"
  referrerpolicy="strict-origin-when-cross-origin">
</iframe>
<style>
.ambient-audio {
  position: fixed;
  width: 1px;
  height: 1px;
  left: -10000px;
  bottom: 0;
  border: 0;
  opacity: 0;
  pointer-events: none;
}
</style>
<?php endif; ?>
