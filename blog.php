<?php
declare(strict_types=1);
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Des ressources pour mieux comprendre la neurodiversité, les environnements sensoriels et l'inclusion.">
  <meta name="theme-color" content="#173b55">
  <title>Ressources — Blue Life Harmony</title>
  <link rel="icon" type="image/png" href="assets/img/logo.png">
  <link rel="stylesheet" href="assets/css/main.css">
  <link rel="stylesheet" href="assets/css/blog.css">
</head>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>
<main id="main-content">
  <section class="resources-hero">
    <div class="container">
      <span class="eyebrow">Le blog · Comprendre et partager</span>
      <h1>Des ressources pour ouvrir le dialogue.</h1>
      <p>Des pistes de réflexion pour mieux comprendre les différences, s’informer et contribuer à des environnements plus inclusifs.</p>
    </div>
  </section>
  <section class="resources-section">
    <div class="container">
      <div class="article-grid">
        <article class="resource-card">
          <span class="card-kicker">Neurodiversité</span>
          <h2>Changer de regard sur l’autisme</h2>
          <p>La neurodiversité invite à reconnaître que les cerveaux humains ne fonctionnent pas tous de la même manière. Cette perspective encourage à considérer les différences sans réduire une personne à un diagnostic.</p>
          <details class="resource-more"><summary>Lire la suite</summary><p>Changer de regard commence souvent par de petites attentions : écouter les personnes concernées, éviter les généralisations et reconnaître que les besoins de soutien peuvent varier d’une personne à l’autre. L’objectif n’est pas de nier les difficultés, mais de mieux comprendre le contexte dans lequel elles apparaissent et les adaptations qui peuvent aider.</p></details>
        </article>
        <article class="resource-card">
          <span class="card-kicker">Environnement</span>
          <h2>Penser aux sensibilités sensorielles</h2>
          <p>Les sons, les lumières, les odeurs ou certaines textures peuvent être vécus différemment selon les personnes et les situations.</p>
          <details class="resource-more"><summary>Lire la suite</summary><p>Un environnement plus attentif peut proposer des espaces calmes, prévenir des changements lorsque c’est possible et demander à la personne ce qui lui convient. Il n’existe pas de solution universelle : le plus utile reste de ne pas supposer et de prendre en compte les préférences exprimées.</p></details>
        </article>
        <article class="resource-card">
          <span class="card-kicker">Communication</span>
          <h2>Respecter le rythme de chacun</h2>
          <p>La communication ne passe pas toujours par les mêmes codes. Le temps de réponse, le regard ou la manière de s’exprimer peuvent varier.</p>
          <details class="resource-more"><summary>Lire la suite</summary><p>Donner du temps pour répondre, utiliser des consignes claires et vérifier que le message a été compris peut faciliter les échanges. Il est important de respecter les modes de communication de chacun et de ne pas interpréter trop vite un comportement.</p></details>
        </article>
        <article class="resource-card">
          <span class="card-kicker">Inclusion</span>
          <h2>Construire des espaces accueillants</h2>
          <p>L’inclusion se joue dans les lieux que nous partageons : à l’école, au travail, dans les loisirs et dans la vie quotidienne.</p>
          <details class="resource-more"><summary>Lire la suite</summary><p>Des informations préparées à l’avance, des consignes explicites, des choix possibles et une attitude ouverte aux ajustements peuvent réduire certains obstacles. Les personnes concernées doivent pouvoir participer aux décisions qui touchent leur quotidien.</p></details>
        </article>
      </div>
      <p class="resources-note">Ces contenus sont proposés à titre informatif et ne remplacent pas les conseils d’un professionnel de santé ou d’un accompagnement adapté à chaque situation.</p>
    </div>
  </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
