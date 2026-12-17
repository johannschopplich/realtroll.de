<?php

declare(strict_types = 1);

namespace RealTroll\Comments;

use JohannSchopplich\Helpers\Util;
use Kirby\Cms\App;
use Kirby\Cms\Page;
use Kirby\Content\Field;
use Kirby\Filesystem\F;
use Throwable;

/**
 * The single per-comment notification – the load-bearing moderation trigger.
 */
final class CommentNotification
{
    private const PREVIEW_CHARS = 200;
    private const PARENT_EXCERPT_CHARS = 300;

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

            $moderateUrl = $comment->panel()->url();
            $viewUrl     = $kirby->url('panel') . '/kommentar/' . $article->uuid()->id() . '/' . $comment->slug();

            $kirby->email([
                'template' => 'comment-notification',
                'from'     => env('COMMENTS_FROM'),
                'fromName' => 'realtroll.de Kommentare',
                'to'       => env('COMMENTS_NOTIFY_TO'),
                'subject'  => sprintf(
                    '%s von %s zu %s',
                    $parent === null ? 'Neuer Kommentar' : 'Neue Antwort',
                    $name,
                    $article->title()->value()
                ),
                'data'     => [
                    'article'       => $article,
                    'name'          => $name,
                    'preview'       => self::excerpt($html, self::PREVIEW_CHARS),
                    'text'          => $text,
                    'commentHtml'   => $html,
                    'moderateUrl'   => $moderateUrl,
                    'viewUrl'       => $viewUrl,
                    'parentName'    => $parent === null ? null : self::singleLine($parent->displayName()),
                    'parentExcerpt' => $parent === null ? null : self::excerpt(
                        CommentRenderer::render((string)$parent->text()->value()),
                        self::PARENT_EXCERPT_CHARS
                    ),
                ],
            ]);
        } catch (Throwable $exception) {
            self::log($kirby, $exception);
        }
    }

    private static function excerpt(string $html, int $chars): string
    {
        return Util::excerpt(new Field(null, 'text', $html), $chars);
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
