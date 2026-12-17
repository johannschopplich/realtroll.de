<?php
/**
 * Plain-text alternative part (Kirby renders both templates multipart). No esc
 * (text/plain); the names arrive already single-lined, the comments as their
 * raw Markdown. Raw URLs stay tappable in every mail client.
 *
 * @var \Kirby\Cms\Page $article
 * @var string $name
 * @var string $text
 * @var string $moderateUrl
 * @var string $viewUrl
 * @var string|null $parentName
 * @var string $parentText
 */
?>
<?= $name ?> hat <?= $parentName === null ? 'kommentiert' : 'geantwortet' ?>

zu „<?= $article->title()->value() ?>“

<?= $text ?>


Im Artikel ansehen:
<?= $viewUrl ?>


Im Panel moderieren:
<?= $moderateUrl ?>
<?php if ($parentName !== null): ?>


<?= $parentName ?> schrieb zuvor:

<?= $parentText ?>
<?php endif ?>
