<?php

declare(strict_types = 1);

use Kirby\Cms\App;
use Kirby\Email\PHPMailer;
use Kirby\Exception\Exception;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\Attributes\Test;
use RealTroll\Comments\CommentNotification;

if (function_exists('env') === false) {
    function env(string $key, mixed $default = null): mixed
    {
        return $_SERVER[$key] ?? $default;
    }
}

final class MailSpy
{
    public static array|null $props = null;
    public static Throwable|null $exception = null;
}

#[CoversClass(CommentNotification::class)]
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class CommentNotificationTest extends KirbyTestCase
{
    private const LONG_TEXT = "Drei Dinge, die mir **besonders** gefallen haben & ein <Zeichen>.\n\n"
        . "- Das Rätsel im Maschinenraum, an dem ich erst geflucht und dann gegrinst habe.\n"
        . "- Die Nachbarn, die alle einen Knall haben, und zwar jeder einen anderen als der nächste.\n"
        . "- Die Kaffeemaschine, die man dreimal ansprechen kann, und zwar mit Folgen.\n"
        . "- Die Schiebeaufgaben, um etwas zusammenzubauen, bei denen ich die Zeit vergessen habe.\n"
        . "- Die Musik im Treppenhaus, die mir seit drei Tagen nicht mehr aus dem Kopf geht.\n"
        . "- Das Ende der Demo, nach dem ich sofort wissen wollte, wie es weitergeht.\n\n"
        . 'Pixelhut ab!';

    private App $app;

    protected function setUp(): void
    {
        MailSpy::$props = null;
        MailSpy::$exception = null;
        $_SERVER['COMMENTS_FROM']      = 'kommentare@realtroll.de';
        $_SERVER['COMMENTS_NOTIFY_TO'] = 'ops@yahoo.example';

        $now = date('c');

        $this->app = self::bootApp([
            'roots'      => ['templates' => dirname(__DIR__) . '/site/templates'],
            'users'      => [
                // A user's UUID derives from its account id, so this is `user://troll`.
                [
                    'id'    => 'troll',
                    'email' => 'troll@realtroll.de',
                    'role'  => 'admin',
                    'name'  => 'real Troll',
                ],
            ],
            'components' => [
                'email' => static function (App $kirby, array $props, bool $debug = false): PHPMailer {
                    MailSpy::$props = $props;

                    if (MailSpy::$exception !== null) {
                        throw MailSpy::$exception;
                    }

                    return new PHPMailer($props, debug: true);
                },
            ],
            'site'       => [
                'children' => [
                    [
                        'slug'     => 'blog',
                        'children' => [
                            [
                                'slug'     => 'artikel-a',
                                'template' => 'article',
                                'content'  => ['uuid' => 'article-a', 'title' => 'Artikel A'],
                                'children' => [
                                    [
                                        'slug'     => 'comment-top',
                                        'template' => 'comment',
                                        'content'  => ['uuid' => 'c-top', 'title' => 'K', 'name' => 'Anna', 'text' => 'Der erste Kommentar zum Artikel.', 'parentId' => '', 'date' => $now],
                                    ],
                                    [
                                        'slug'     => 'comment-troll',
                                        'template' => 'comment',
                                        'content'  => ['uuid' => 'c-troll', 'title' => 'K', 'name' => '<script>alert(1)</script>', 'text' => 'Ein ganz normaler Kommentar.', 'parentId' => '', 'date' => $now],
                                    ],
                                    [
                                        'slug'     => 'comment-reply',
                                        'template' => 'comment',
                                        'content'  => ['uuid' => 'c-reply', 'title' => 'K', 'name' => 'Ben', 'text' => 'Meine Antwort darauf.', 'parentId' => 'page://c-top', 'date' => $now],
                                    ],
                                    [
                                        'slug'     => 'comment-script',
                                        'template' => 'comment',
                                        'content'  => ['uuid' => 'c-script', 'title' => 'K', 'name' => 'Anna', 'text' => 'Hallo <script>alert(1)</script>', 'parentId' => '', 'date' => $now],
                                    ],
                                    [
                                        'slug'     => 'comment-long',
                                        'template' => 'comment',
                                        'content'  => ['uuid' => 'c-long', 'title' => 'K', 'name' => 'Clara', 'text' => self::LONG_TEXT, 'parentId' => '', 'date' => $now],
                                    ],
                                    [
                                        'slug'     => 'comment-reply-to-long',
                                        'template' => 'comment',
                                        'content'  => ['uuid' => 'c-reply-long', 'title' => 'K', 'name' => 'Ben', 'text' => 'Sehe ich auch so.', 'parentId' => 'page://c-long', 'date' => $now],
                                    ],
                                    [
                                        'slug'     => 'comment-dev',
                                        'template' => 'comment',
                                        'content'  => ['uuid' => 'c-dev', 'title' => 'K', 'name' => 'Veralteter Name', 'text' => 'Eine Entwickler-Antwort.', 'parentId' => '', 'author' => 'user://troll', 'date' => $now],
                                    ],
                                    [
                                        'slug'     => 'comment-reply-to-dev',
                                        'template' => 'comment',
                                        'content'  => ['uuid' => 'c-reply-dev', 'title' => 'K', 'name' => 'Ben', 'text' => 'Frage an den Entwickler.', 'parentId' => 'page://c-dev', 'date' => $now],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }

    private function comment(string $slug): Kirby\Cms\Page
    {
        return $this->app->page('blog/artikel-a/' . $slug);
    }

    private function logFile(): string
    {
        return $this->app->root('logs') . '/comments.log';
    }

    #[Test]
    public function builds_the_subject_from_name_and_article_title(): void
    {
        CommentNotification::send($this->comment('comment-top'));

        $this->assertSame('Neuer Kommentar von Anna zu Artikel A', MailSpy::$props['subject']);
    }

    #[Test]
    public function sends_a_long_comment_in_full_in_the_html_part(): void
    {
        CommentNotification::send($this->comment('comment-long'));

        $this->assertStringContainsString('<p>Pixelhut ab!</p>', MailSpy::$props['body']['html']);
    }

    #[Test]
    public function shortens_a_long_parent_to_plain_text_in_both_parts(): void
    {
        CommentNotification::send($this->comment('comment-reply-to-long'));

        ['html' => $html, 'text' => $text] = MailSpy::$props['body'];

        $this->assertStringContainsString('Drei Dinge, die mir besonders gefallen haben &amp; ein &lt;Zeichen&gt;. Das', $html);
        $this->assertStringContainsString('Drei Dinge, die mir besonders gefallen haben & ein <Zeichen>. Das', $text);
        $this->assertStringNotContainsString('Pixelhut ab!', $html);
        $this->assertStringNotContainsString('Pixelhut ab!', $text);
    }

    #[Test]
    public function puts_the_parent_before_the_reply_and_the_links_after_it_in_both_parts(): void
    {
        CommentNotification::send($this->comment('comment-reply'));

        foreach (MailSpy::$props['body'] as $body) {
            $this->assertMatchesRegularExpression(
                '/Der erste Kommentar.*Meine Antwort darauf.*Im Artikel ansehen.*Im Panel moderieren/s',
                $body
            );
        }
    }

    #[Test]
    public function quotes_every_line_of_the_comment_in_the_text_part(): void
    {
        CommentNotification::send($this->comment('comment-long'));

        $this->assertStringContainsString("weitergeht.\n> \n> Pixelhut ab!", MailSpy::$props['body']['text']);
    }

    #[Test]
    public function opens_the_inbox_preview_with_the_comment_as_plain_text(): void
    {
        CommentNotification::send($this->comment('comment-long'));

        $this->assertStringContainsString(
            '>Drei Dinge, die mir besonders gefallen haben &amp; ein &lt;Zeichen&gt;.',
            strstr(MailSpy::$props['body']['html'], 'hat kommentiert', true)
        );
    }

    #[Test]
    public function escapes_script_tags_in_the_comment_in_the_html_body(): void
    {
        CommentNotification::send($this->comment('comment-script'));

        $this->assertStringContainsString(
            '<p>Hallo &lt;script&gt;alert(1)&lt;/script&gt;</p>',
            MailSpy::$props['body']['html']
        );
    }

    #[Test]
    public function escapes_the_name_in_the_html_body(): void
    {
        CommentNotification::send($this->comment('comment-troll'));

        $html = MailSpy::$props['body']['html'];

        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }

    #[Test]
    public function links_to_the_comment_through_the_panel_login(): void
    {
        CommentNotification::send($this->comment('comment-top'));

        $this->assertStringContainsString(
            '/panel/kommentar/article-a/comment-top',
            MailSpy::$props['body']['html']
        );
    }

    #[Test]
    public function quotes_the_parent_of_a_reply(): void
    {
        CommentNotification::send($this->comment('comment-reply'));

        $this->assertStringContainsString(
            'Ursprünglicher Kommentar von Anna:',
            MailSpy::$props['body']['html']
        );
    }

    #[Test]
    public function names_a_developer_parent_by_its_live_account_name(): void
    {
        // The site renders the parent through `CommentPage::displayName()`, which
        // prefers the live account name.
        CommentNotification::send($this->comment('comment-reply-to-dev'));

        $html = MailSpy::$props['body']['html'];

        $this->assertStringContainsString('real Troll', $html);
        $this->assertStringNotContainsString('Veralteter Name', $html);
    }

    #[Test]
    public function quotes_no_parent_for_a_top_level_comment(): void
    {
        CommentNotification::send($this->comment('comment-top'));

        $html = MailSpy::$props['body']['html'];

        $this->assertStringContainsString('hat kommentiert', $html);
        $this->assertStringNotContainsString('Ursprünglicher Kommentar', $html);
    }

    #[Test]
    public function sends_no_mail_for_a_developer_reply(): void
    {
        CommentNotification::send($this->comment('comment-dev'));

        $this->assertNull(MailSpy::$props);
    }

    #[Test]
    public function logs_a_failed_send_with_the_reason_the_transport_gives(): void
    {
        MailSpy::$exception = new Exception(message: 'Resend rejected the message (HTTP 403): domain not verified');

        CommentNotification::send($this->comment('comment-top'));

        $this->assertStringContainsString(
            'Notification-Mail fehlgeschlagen: Resend rejected the message (HTTP 403): domain not verified',
            file_get_contents($this->logFile())
        );
    }

    #[Test]
    public function writes_no_log_for_a_delivered_notification(): void
    {
        CommentNotification::send($this->comment('comment-top'));

        $this->assertFileDoesNotExist($this->logFile());
    }
}
