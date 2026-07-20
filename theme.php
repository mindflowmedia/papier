<?php global $Wcms ?>
<!DOCTYPE html>
<html lang="<?= $Wcms->getSiteLanguage() ?>">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= $Wcms->page('description') ?>">
  <meta name="keywords" content="<?= $Wcms->page('keywords') ?>">
  <meta property="og:title" content="<?= $Wcms->get('config', 'siteTitle') ?> – <?= $Wcms->page('title') ?>">
  <meta property="og:description" content="<?= $Wcms->page('description') ?>">
  <meta property="og:type" content="website">
  <title><?= $Wcms->get('config', 'siteTitle') ?> – <?= $Wcms->page('title') ?></title>

  <?= $Wcms->css() ?>
  <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
  <link href="https://fonts.bunny.net/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $Wcms->asset('css/style.css') ?>">
</head>
<body>

<?= $Wcms->settings() ?>
<?= $Wcms->alerts() ?>

<!-- Grain Texture Overlay -->
<div class="grain" aria-hidden="true"></div>

<!-- ══════════════════════════════════════
     STICKY HEADER
══════════════════════════════════════ -->
<header class="site-header" id="site-header">
  <div class="header-inner">

    <a href="<?= $Wcms->url() ?>" class="site-logo">
      <span class="logo-ornament">❧</span>
      <span class="logo-text"><?= $Wcms->get('config', 'siteTitle') ?></span>
    </a>

    <nav class="site-nav" aria-label="Hauptnavigation">
      <?= $Wcms->menu() ?>
    </nav>

    <button class="nav-toggle" id="navToggle" aria-label="Menü öffnen" aria-expanded="false" aria-controls="mobileMenu">
      <span class="toggle-bar"></span>
      <span class="toggle-bar"></span>
      <span class="toggle-bar"></span>
    </button>

  </div>

  <nav class="mobile-nav" id="mobileMenu" aria-label="Mobile Navigation" aria-hidden="true">
    <div class="mobile-nav-inner">
      <?= $Wcms->menu() ?>
    </div>
  </nav>
</header>


<!-- ══════════════════════════════════════
     MAIN CONTENT
══════════════════════════════════════ -->
<main class="site-main" id="content">

  <div class="content-wrap">

    <article class="content-body reveal-up">
      <?= $Wcms->page('content') ?>
    </article>

    <aside class="content-sidebar reveal-up delay-1">
      <div class="sidebar-card">
        <?= $Wcms->block('subside') ?>
      </div>
    </aside>

  </div>

</main>


<!-- ══════════════════════════════════════
     FOOTER
══════════════════════════════════════ -->
<footer class="site-footer">
  <div class="footer-inner">

    <div class="footer-brand">
      <span class="logo-ornament">❧</span>
      <span class="footer-title"><?= $Wcms->get('config', 'siteTitle') ?></span>
    </div>

    <nav class="footer-nav" aria-label="Footer-Navigation">
      <?= $Wcms->menu() ?>
    </nav>

    <div class="footer-meta">
      <?= $Wcms->footer() ?>
    </div>

  </div>

  <div class="footer-rule" aria-hidden="true">
    <span>✦ &nbsp; ✦ &nbsp; ✦</span>
  </div>
</footer>


<?= $Wcms->js() ?>
<script src="<?= $Wcms->asset('js/theme.js') ?>"></script>

</body>
</html>
