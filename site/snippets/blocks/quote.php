<?php

/** @var \Kirby\Cms\Block $block */

$text = $block->text();
if ($text->isEmpty()) return;

$citation = $block->citation();

?>
<figure
  class="
    not-prose flex flex-col gap-2xl my-[calc(var(--un-prose-space-y)*2)] text-center text-primary-700
    md:-mx-3xl
  "
>
  <?php snippet('components/diamond-divider') ?>

  <div>
    <blockquote class="font-heading text-lg leading-heading text-balance text-primary-800 md:text-xl">
      <p><?= $text->permalinksToUrls() ?></p>
    </blockquote>
    <?php if ($citation->isNotEmpty()): ?>
      <figcaption class="mt-1 text-sm font-medium text-contrast-medium"><?= $citation->permalinksToUrls() ?></figcaption>
    <?php endif ?>
  </div>

  <?php snippet('components/diamond-divider') ?>
</figure>
