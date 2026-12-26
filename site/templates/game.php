<?php

/** @var \Kirby\Cms\Page $page */

snippet('layouts/default', slots: true);

$logo = $page->logo()->toFile();

?>
<div class="md:content-lg">
  <div
    class="
      relative overflow-hidden
      md:flex md:flex-col md:justify-center
      md:aspect-[2/1] md:rounded-[var(--spacing-sm)/var(--spacing-2xl)]
      md:border-2 md:border-primary-700
    "
  >
    <?php if ($heroScreenshot = ($page->heroScreenshot()->toFile() ?? $page->screenshots()->first())): ?>
      <img class="pixelated absolute inset-0 size-full object-cover" src="<?= $heroScreenshot->url() ?>" alt="" aria-hidden="true" fetchpriority="high">
    <?php endif ?>
    <div class="absolute inset-0 bg-primary-950/65" aria-hidden="true"></div>
    <div class="crt-overlay absolute inset-0 shadow-[inset_0_0_4rem_rgb(0_0_0_/_0.7)] pointer-events-none" aria-hidden="true"></div>
    <div class="relative py-8xl px-3xl text-center">
      <h1 class="<?php e($logo, 'sr-only', 'display-title hyphenate') ?>"><?= $page->title()->escape() ?></h1>
      <?php if ($logo): ?>
        <img <?= attr([
          'class' => trim('pixelated mx-auto max-w-full h-auto' . ($page->darkLogo()->isTrue() ? ' brightness-0 invert' : '')),
          'src' => $logo->url(),
          'width' => $logo->width() * 2,
          'height' => $logo->height() * 2,
          'alt' => ''
        ]) ?>>
      <?php endif ?>
      <div class="mt-xl">
        <?php snippet('components/game-chips', ['game' => $page, 'classes' => 'justify-center', 'appearance' => 'glass', 'size' => 'lg']) ?>
      </div>
    </div>
  </div>
</div>

<div class="content-lg mt-5xl text-center">
  <div class="flex flex-wrap items-center justify-center gap-lg">
    <?php if ($page->gameFolder()->isNotEmpty()): ?>
      <a href="/play/?game=<?= $page->gameFolder() ?>" class="button-primary" target="_blank">
        <span class="i-dinkie-icons-right-black-triangle-filled translate-y-[-1px]" aria-hidden="true"></span>
        Im Browser starten
      </a>
    <?php endif ?>
    <a href="<?= $page->downloadLink() ?>" class="<?php e($page->gameFolder()->isNotEmpty(), 'button-primary-outlined', 'button-primary') ?>">
      <span class="i-dinkie-icons-windows-alt translate-y-[-1px]" aria-hidden="true"></span>
      Download
    </a>
  </div>
  <?php if ($page->downloadNote()->isNotEmpty()): ?>
    <p class="mt-lg mx-auto max-w-prose text-sm text-balance"><?= $page->downloadNote()->permalinksToUrls() ?></p>
  <?php endif ?>
</div>

<div class="mt-8xl">
  <?php snippet('components/prose-blocks', ['blocks' => $page->text()->toBlocks()]) ?>
</div>

<?php snippet('components/section-divider') ?>

<div class="flex justify-center">
  <a href="<?= url() ?>" class="button-primary">
    <span class="i-dinkie-icons-white-left-backhand-index translate-y-[-1px]" aria-hidden="true"></span>
    Zurück zur Spieleliste
  </a>
</div>

<?php endsnippet() ?>
