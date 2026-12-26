<?php

/**
 * @var \Kirby\Cms\Page $page
 * @var \Kirby\Cms\Page $game
 * @var string $classes additional classes for the list, e.g. `justify-center`
 * @var string $appearance `bevel` (opaque, for light surfaces) | `glass` (translucent, for dark surfaces)
 * @var string $size `base` | `lg`
 */

$classes ??= '';
$appearance ??= 'bevel';
$size ??= 'base';

$releaseStatusLabels = [
  'demo' => 'Demo',
  'full-version' => 'Vollversion',
  'in-progress' => 'In Arbeit',
];

$chips = [];

if ($status = $releaseStatusLabels[$game->releaseStatus()->value()] ?? null) {
  $chips[] = ['label' => $status];
}
if ($game->published()->isNotEmpty()) {
  $chips[] = ['label' => $game->published()->toDate('Y')];
}
if (!$page->isHomePage() && $game->engine()->isNotEmpty()) {
  $chips[] = ['label' => $game->engine()->value(), 'icon' => 'i-dinkie-icons-wrench-filled'];
}

if ($chips === []) return;

$listClass = 'flex flex-wrap items-center ps-0 list-none ' . ($size === 'lg' ? 'gap-2.5 text-sm' : 'gap-2 text-xs') . ' font-medium';
$chipClass = ($appearance === 'bevel' ? 'chip-bevel ' : '')
  . ($size === 'lg' ? 'px-2.5 py-1.5 ' : 'px-2 py-1 ')
  . 'leading-none'
  . ($appearance === 'glass' ? ' text-primary-50 bg-white/10 border-2 border-t-white/30 border-l-white/30 border-b-primary-950/60 border-r-primary-950/60 backdrop-blur-[1px]' : '');

?>
<ul class="<?= $listClass ?> <?= $classes ?>" role="list">
  <?php foreach ($chips as $chip): ?>
    <li class="<?= $chipClass ?><?php e($chip['icon'] ?? null, ' inline-flex items-center gap-2') ?>">
      <?php if ($chip['icon'] ?? null): ?>
        <span class="<?= $chip['icon'] ?> translate-y-[-1px]" aria-hidden="true"></span>
      <?php endif ?>
      <?= esc($chip['label']) ?>
    </li>
  <?php endforeach ?>
</ul>
