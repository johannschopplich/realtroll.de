<?php

declare(strict_types = 1);

namespace RealTroll\Comments;

use Kirby\Cms\App;
use Kirby\Cms\Page;
use Kirby\Filesystem\F;
use Kirby\Toolkit\Html;
use Kirby\Toolkit\Str;
use Throwable;

/**
 * The single per-comment notification – the load-bearing moderation trigger.
 */
final class CommentNotification
{
    private const PREVIEW_CHARS = 200;

    public static function send(Page $comment): void
    {
        // A developer reply needs no moderation.
        if ($comment->content()->get('author')->isNotEmpty()) {
            return;
        }

        $kirby = $comment->kirby();

        try {
            $article = $comment->parent();

            // Collapsed to one line so the subject header can never carry an
            // injected newline.
            $name = self::singleLine((string)$comment->name()->value());
            $text = (string)$comment->text()->value();
            $html = CommentRenderer::render($text);

            $parent = (new CommentThread($article->comments()))->parentOf($comment);
            $parentText = (string)$parent?->text()->value();

            $moderateUrl = $comment->panel()->url();
            $viewUrl     = $kirby->url('panel') . '/kommentar/' . $article->uuid()->id() . '/' . $comment->slug();

            $kirby->email([
                'template' => 'comment-notification',
                'from'     => env('COMMENTS_FROM'),
                'fromName' => 'realtroll.de Kommentare',
                'to'       => env('COMMENTS_NOTIFY_TO'),
                'subject'  => sprintf('Neuer Kommentar von %s zu %s', $name, $article->title()->value()),
                'data'     => [
                    'article'     => $article,
                    'name'        => $name,
                    'preview'     => Str::excerpt(Html::decode($html), self::PREVIEW_CHARS, strip: false),
                    'text'        => $text,
                    'html'        => $html,
                    'moderateUrl' => $moderateUrl,
                    'viewUrl'     => $viewUrl,
                    // Null for a top-level comment, and for a reply whose parent
                    // was hidden or deleted before the mail sends.
                    'parentName'  => $parent === null ? null : self::singleLine($parent->displayName()),
                    'parentText'  => $parentText,
                    'parentHtml'  => CommentRenderer::render($parentText),
                ],
            ]);
        } catch (Throwable $exception) {
            self::log($kirby, $exception);
        }
    }

    private static function singleLine(string $value): string
    {
        return trim(preg_replace('/\s+/u', ' ', $value) ?? $value);
    }

    private static function log(App $kirby, Throwable $exception): void
    {
        try {
            F::append(
                $kirby->root('logs') . '/comments.log',
                sprintf("[%s] Notification-Mail fehlgeschlagen: %s\n", date('c'), $exception->getMessage())
            );
        } catch (Throwable) {
            // Logging is best-effort; never let it surface.
        }
    }
}
