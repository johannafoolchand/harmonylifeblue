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
<aside class="ambient-music" aria-label="Ambiance sonore">
  <div class="ambient-music-heading">
    <span class="ambient-music-dot" aria-hidden="true"></span>
    <span>Ambiance sonore</span>
  </div>
  <iframe
    src="https://www.youtube-nocookie.com/embed/EyAK6lywxvk?autoplay=1&loop=1&playlist=EyAK6lywxvk&controls=1&playsinline=1&rel=0"
    title="Musique d’ambiance Blue Life Harmony"
    width="200"
    height="200"
    allow="autoplay; encrypted-media; picture-in-picture"
    referrerpolicy="strict-origin-when-cross-origin"
    loading="lazy"
    allowfullscreen>
  </iframe>
  <p>La lecture peut nécessiter un clic selon les réglages du navigateur.</p>
</aside>
<style>
.ambient-music {
  position: fixed;
  z-index: 1000;
  right: 18px;
  bottom: 18px;
  width: 220px;
  padding: 10px;
  border: 1px solid rgba(216, 196, 158, .55);
  border-radius: 16px;
  background: rgba(20, 43, 58, .96);
  color: #fff;
  box-shadow: 0 10px 32px rgba(10, 25, 35, .24);
  font: inherit;
}
.ambient-music-heading {
  display: flex;
  align-items: center;
  gap: 8px;
  margin: 0 0 8px;
  font-size: 12px;
  letter-spacing: .04em;
}
.ambient-music-dot {
  width: 7px;
  height: 7px;
  flex: 0 0 7px;
  border-radius: 50%;
  background: #d8c49e;
  box-shadow: 0 0 10px rgba(216, 196, 158, .7);
}
.ambient-music iframe {
  display: block;
  width: 200px;
  height: 200px;
  max-width: 100%;
  border: 0;
  border-radius: 10px;
}
.ambient-music p {
  margin: 8px 2px 0;
  color: rgba(255,255,255,.72);
  font-size: 10px;
  line-height: 1.4;
}
@media (max-width: 600px) {
  .ambient-music {
    right: 10px;
    bottom: 10px;
    width: 210px;
    padding: 8px;
  }
  .ambient-music iframe {
    width: 190px;
    height: 190px;
  }
}
</style>
<?php endif; ?>
