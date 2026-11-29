<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Blue Life Harmony : mieux comprendre l'autisme, valoriser la neurodiversité et encourager une société plus inclusive.">
  <meta name="theme-color" content="#173b55">
  <title>Blue Life Harmony — Comprendre, accueillir, inclure</title>
  <link rel="icon" type="image/png" href="assets/img/logo.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="assets/css/main.css">
  <link rel="stylesheet" href="assets/css/home.css">
</head>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>
<main id="main-content">
  <section class="hero" aria-labelledby="home-title">
    <div class="container hero-content">
      <p class="eyebrow">Comprendre les différences · Faire place à chacun</p>
      <h1 class="hero-title" id="home-title">Une société plus inclusive commence par l’écoute.</h1>
      <p class="hero-copy">Blue Life Harmony souhaite contribuer à une meilleure compréhension de l’autisme et de la neurodiversité, pour faire grandir le respect, l’acceptation et l’inclusion au quotidien.</p>
      <div class="hero-actions">
        <a class="button button-secondary" href="about.php">Découvrir notre démarche <span aria-hidden="true">→</span></a>
        <a class="button button-primary" href="blog.php">Explorer les ressources</a>
      </div>
    </div>
  </section>

  <section class="section" aria-labelledby="autism-title">
    <div class="container">
      <div class="section-heading">
        <span class="eyebrow">Mieux comprendre</span>
        <h2 id="autism-title">L’autisme : des expériences, des façons d’être, des besoins différents.</h2>
        <p>Il n’existe pas une seule manière d’être autiste. Chaque personne a son propre fonctionnement, ses forces, ses préférences et ses besoins de soutien.</p>
      </div>
      <div class="description-content">
        <p class="description-text">L’autisme est une condition du neurodéveloppement qui peut influencer la communication, les interactions sociales, les perceptions sensorielles et les centres d’intérêt. Ces caractéristiques s’expriment différemment d’une personne à l’autre et peuvent évoluer selon les contextes. Comprendre cette diversité aide à dépasser les idées reçues et à mieux écouter les personnes concernées.</p>
        <div class="key-facts" aria-label="Quelques repères pour comprendre">
          <div class="fact"><span class="fact-number">Communication</span><span class="fact-label">Des façons variées de s’exprimer, d’échanger et de comprendre les autres.</span></div>
          <div class="fact"><span class="fact-number">Sensorialité</span><span class="fact-label">Une perception parfois différente des sons, lumières, textures ou mouvements.</span></div>
          <div class="fact"><span class="fact-number">Intérêts</span><span class="fact-label">Des passions et centres d’intérêt qui peuvent être particulièrement développés.</span></div>
          <div class="fact"><span class="fact-number">Environnement</span><span class="fact-label">Un cadre adapté et prévisible peut faciliter le quotidien.</span></div>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-soft" aria-labelledby="values-title">
    <div class="container">
      <div class="section-heading">
        <span class="eyebrow">Nos repères</span>
        <h2 id="values-title">L’inclusion se construit dans les gestes du quotidien.</h2>
        <p>Quelques principes simples peuvent aider à créer des environnements plus accueillants.</p>
      </div>
      <div class="values-grid">
        <article class="value-card"><div class="value-icon" aria-hidden="true">♡</div><h3>Écouter sans juger</h3><p>Prendre le temps de comprendre les besoins exprimés, sans présumer de ce que l’autre ressent ou peut faire.</p></article>
        <article class="value-card"><div class="value-icon" aria-hidden="true">◌</div><h3>Respecter les différences</h3><p>Accepter qu’il existe plusieurs façons de communiquer, d’apprendre, de se concentrer et de participer.</p></article>
        <article class="value-card"><div class="value-icon" aria-hidden="true">✧</div><h3>Adapter l’environnement</h3><p>Réduire les obstacles et rendre les espaces, les informations et les échanges plus accessibles.</p></article>
      </div>
    </div>
  </section>

  <section class="video-section" aria-labelledby="video-title">
    <div class="container video-layout">
      <div class="video-copy">
        <span class="eyebrow">Pour aller plus loin</span>
        <h2 id="video-title">Prendre le temps de s’informer et de comprendre.</h2>
        <p>Cette vidéo est proposée comme point de départ pour ouvrir la réflexion autour de l’autisme et de l’inclusion.</p>
      </div>
      <div class="video-container">
        <iframe src="https://www.youtube.com/embed/-eHtZHH1AYQ" title="Vidéo de sensibilisation à l’autisme" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
      </div>
    </div>
  </section>

  <section class="cta-band">
    <div class="container cta-inner">
      <h2>Envie d’en savoir plus ou de partager une idée ?</h2>
      <a class="button button-primary" href="contact.php">Prendre contact <span aria-hidden="true">→</span></a>
    </div>
  </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
