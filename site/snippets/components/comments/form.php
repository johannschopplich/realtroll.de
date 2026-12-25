<?php

$turnstileSitekey = kirby()->option('realtroll.comments.turnstile.sitekey');

// Author state is server-owned. A logged-in operator always gets an uncached
// render (`cache.pages.ignore` in config.php excludes them).
$user = kirby()->user();
$author = $user?->name()->isNotEmpty() === true ? $user->name()->value() : null;

?>
<div
  class="
    [--frame:var(--tw-color-stone-300)]
    max-md:-mx-lg max-md:w-[calc(100%+2*var(--spacing-lg))]
  "
>
  <div
    class="
      flex items-stretch
      after:content-[''] after:flex-1 after:self-stretch after:border-b-2 after:border-[color:var(--frame)]
      max-md:before:content-[''] max-md:before:w-[var(--spacing-lg)] max-md:before:self-stretch max-md:before:border-b-2 max-md:before:border-[color:var(--frame)]
    "
  >
    <h3
      class="
        px-3 py-2
        font-heading text-lg leading-none text-primary-700
        bg-white border-2 border-b-0 border-[color:var(--frame)]
        shadow-[inset_3px_3px_0_var(--tw-color-stone-100)]
      "
    >Vorsicht, Troll liest mit!</h3>
  </div>
  <form
    data-comment-form
    method="post"
    class="
      relative flex flex-col
      gap-lg px-lg py-lg
      bg-white border-b-2 border-[color:var(--frame)]
      md:p-xl md:border-x-2 md:shadow-[inset_3px_0_0_var(--tw-color-stone-100)]
    "
    novalidate
  >
    <!-- Reply target -->
    <input type="hidden" name="parentId" value="" data-reply-input>
    <div
      data-reply-chip
      role="status"
      class="
        flex items-center gap-2 self-start px-2 py-1
        text-sm bg-primary-100 border-2 border-primary-700
      "
      hidden
    >
      <span>Antwort auf <strong data-reply-name></strong></span>
      <button
        type="button"
        data-reply-cancel
        class="inline-flex items-center justify-center min-w-6 min-h-6 text-primary-700"
        aria-label="Antwort verwerfen"
      >
        <span class="i-dinkie-icons-diagonal-cross-small size-[round(1.1em,4px)]" aria-hidden="true"></span>
      </button>
    </div>

    <?php if ($author !== null): ?>
      <!-- Operator mode, rendered server-side for the logged-in author. -->
      <p class="text-sm text-contrast-medium">
        Angemeldet als <strong><?= esc($author) ?></strong> – deine Antwort erscheint unter diesem Namen.
      </p>
    <?php endif ?>

    <!-- The guard chain validates a non-empty `name` in the POST even for the
         operator, so the (hidden) row still carries it. -->
    <div <?= attr([
      'data-name-row' => true,
      'class' => 'flex flex-col gap-1',
      'hidden' => $author !== null
    ]) ?>>
      <label for="comment-name" class="text-sm font-medium">Name</label>
      <input
        id="comment-name"
        name="name"
        type="text"
        required
        maxlength="60"
        autocomplete="nickname"
        value="<?= esc($author ?? '') ?>"
        aria-invalid="false"
        aria-describedby="comment-name-error"
        class="
          px-2 py-1.5 max-w-xs bg-white border-2 border-[color:var(--tw-color-stone-400)] transition-colors
          focus-visible:border-primary-700 focus-visible:outline-hidden aria-[invalid=true]:border-red-600 aria-[invalid=true]:focus-visible:border-red-600
        "
      >
      <p id="comment-name-error" data-error-for="name" class="text-sm text-red-700" hidden></p>
    </div>

    <div class="flex flex-col gap-1">
      <label for="comment-text" class="text-sm font-medium">Kommentar</label>
      <textarea
        id="comment-text"
        name="text"
        required
        maxlength="4000"
        rows="4"
        aria-invalid="false"
        aria-describedby="comment-text-error"
        class="
          px-2 py-1.5 min-h-[calc(4lh+0.75rem+4px)] max-h-[70svh] resize-y [field-sizing:content] bg-white border-2 border-[color:var(--tw-color-stone-400)] transition-colors
          focus-visible:border-primary-700 focus-visible:outline-hidden aria-[invalid=true]:border-red-600 aria-[invalid=true]:focus-visible:border-red-600
        "
      ></textarea>
      <p id="comment-text-error" data-error-for="text" class="text-sm text-red-700" hidden></p>

      <details>
        <summary
          class="
            flex items-center gap-1 w-fit min-h-6
            text-xs font-medium text-contrast-medium cursor-pointer select-none
            list-none [&::-webkit-details-marker]:hidden
          "
        >
          <span
            class="inline-block shrink-0 text-[1.2em] leading-none motion-safe:transition-transform [details[open]_&]:rotate-90"
            aria-hidden="true"
          >&#x25B8;</span>
          Formatier-Spickzettel
        </summary>
        <dl class="grid grid-cols-[auto_1fr] items-baseline gap-x-4 gap-y-1 mt-2 text-sm">
          <dt class="font-mono text-xs whitespace-nowrap text-contrast-medium">**fett**</dt>
          <dd><strong>fett</strong></dd>
          <dt class="font-mono text-xs whitespace-nowrap text-contrast-medium">*kursiv*</dt>
          <dd><em>kursiv</em></dd>
          <dt class="font-mono text-xs whitespace-nowrap text-contrast-medium">~~quatsch~~</dt>
          <dd><del class="line-through">quatsch</del></dd>
          <dt class="font-mono text-xs whitespace-nowrap text-contrast-medium">[Text](URL)</dt>
          <dd><span class="text-primary-700 underline">Link</span></dd>
          <dt class="font-mono text-xs whitespace-nowrap text-contrast-medium">- Punkt</dt>
          <dd>&bull;&nbsp;Liste</dd>
          <dt class="font-mono text-xs whitespace-nowrap text-contrast-medium">&gt; Zitat</dt>
          <dd class="ps-2 text-contrast-medium border-s-2 border-[color:var(--tw-color-stone-300)]">Zitat</dd>
        </dl>
      </details>
    </div>

    <div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
      <label for="hp_referrer">Bitte dieses Feld leer lassen</label>
      <input id="hp_referrer" name="hp_referrer" type="text" tabindex="-1" autocomplete="off">
    </div>

    <?php if ($turnstileSitekey && $author === null): ?>
      <div data-turnstile-mount data-sitekey="<?= esc($turnstileSitekey) ?>"></div>
    <?php endif ?>

    <div class="flex flex-col">
      <!-- aria-live regions: rejects speak through status (red), the accept
           confirmation through success (primary) – only one is ever set. -->
      <p data-form-status role="status" aria-live="polite" class="text-sm text-red-700 [&:not(:empty)]:mb-lg"></p>
      <p data-form-success role="status" aria-live="polite" class="text-sm text-primary-700 [&:not(:empty)]:mb-lg"></p>
      <button type="submit" data-comment-submit class="button-primary self-start">Kommentar absenden</button>
    </div>
  </form>
</div>
