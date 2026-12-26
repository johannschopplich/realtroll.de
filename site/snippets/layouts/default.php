<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \Kirby\Cms\Page $page */
/** @var array|null $header */
/** @var string|null $bottomEdge `divider` | `border` | `none` */
/** @var \Kirby\Template\Slot|null $slot */

$bottomEdge ??= 'divider';

?>
<!doctype html>
<html lang="de">
<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title><?= $page->customTitle()->or($page->title() . ' [' . $site->title() . ']') ?></title>

  <?php $meta = $page->meta() ?>
  <?= $meta->robots() ?>
  <?= $meta->jsonld() ?>
  <?= $meta->social() ?>

  <link rel="icon" href="/assets/img/icons/favicon.svg" type="image/svg+xml">

  <link rel="alternate" type="application/rss+xml" title="Trollspiele aus dem RPG Maker" href="<?= url('feeds/rss') ?>">
  <link rel="alternate" type="application/json" title="Trollspiele aus dem RPG Maker" href="<?= url('feeds/json') ?>">

  <?= vite()->css('styles/main.css') ?>
  <?= vite()->js('main.ts') ?>

  <?= css([
    'assets/fonts/PPMondwest.css',
    'assets/fonts/IosevkaSlab.css'
  ]) ?>
  <link rel="preload" href="/assets/fonts/PPMondwest-Bold.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/assets/fonts/woff2/iosevka-slab-regular.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/assets/fonts/woff2/iosevka-slab-extended.woff2" as="font" type="font/woff2" crossorigin>

</head>
<body class="overflow-x-clip min-h-dvh" data-template="<?= $page->intendedTemplate()->name() ?>">

  <a href="#main" class="absolute top-4 left-4 z-40 px-3 py-2 text-white bg-primary-600 hover:bg-primary-800 not-focus:sr-only">Zum Inhalt springen</a>

  <div
    class="
      relative z-1 min-h-dvh
      bg-theme-background bg-[radial-gradient(var(--un-color-primary-200)_1px,var(--un-color-background)_1px)] bg-[length:50px_50px]
      <?php e($bottomEdge === 'border', 'border-b-2 border-primary-700') ?>
    "
  >
    <?php snippet('components/navbar') ?>

    <?php if ($header ?? null): ?>
      <?php snippet('components/page-header', $header) ?>
    <?php endif ?>

    <main id="main" class="<?php e(!($header ?? null), 'mt-5xl') ?>" tabindex="-1">
      <?= $slot ?>
    </main>

    <div class="pt-7xl"></div>
    <?php if ($bottomEdge === 'divider'): ?>
      <div class="absolute inset-x-0 bottom-0 translate-y-1/2">
        <?php snippet('components/diamond-divider') ?>
      </div>
    <?php endif ?>
  </div>

  <?php snippet('components/footer') ?>

</body>
</html>
