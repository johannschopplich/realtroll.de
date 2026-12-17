<?php
/**
 * Plain-text part, so no `esc()`. The quote marks keep a comment from forging
 * the links below it.
 *
 * @var \Kirby\Cms\Page $article
 * @var string $name
 * @var string $text
 * @var string $moderateUrl
 * @var string $viewUrl
 * @var string|null $parentName
 * @var string|null $parentExcerpt
 */
?>
<?= $name ?> hat <?= $parentName === null ? 'kommentiert' : 'geantwortet' ?>

zu „<?= $article->title()->value() ?>“
<?php if ($parentName !== null): ?>


Ursprünglicher Kommentar von <?= $parentName ?>:
<?= $parentExcerpt ?>



Antwort von <?= $name ?>:
<?php endif ?>

> <?= preg_replace('/\R/u', "\n> ", $text) ?>


Im Artikel ansehen:
<?= $viewUrl ?>


Im Panel moderieren:
<?= $moderateUrl ?>
