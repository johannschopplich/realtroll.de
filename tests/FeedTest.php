<?php

declare(strict_types = 1);

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\Attributes\Test;

#[CoversNothing]
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class FeedTest extends KirbyTestCase
{
    #[Test]
    public function rss_renders_the_image_that_opens_an_article(): void
    {
        $app = self::bootApp([
            'roots' => ['snippets' => dirname(__DIR__) . '/site/snippets'],
            'site'  => [
                'children' => [
                    [
                        'slug'     => 'artikel',
                        'template' => 'article',
                        'files'    => [['filename' => 'opener.png']],
                        'content'  => [
                            'title' => 'Artikel',
                            'date'  => '2026-01-01',
                            'text'  => json_encode([
                                ['type' => 'image', 'content' => ['image' => ['opener.png']]],
                            ]),
                        ],
                    ],
                ],
            ],
        ]);
        // PHPUnit lowers the level, which would hide an undefined variable in a snippet.
        error_reporting(E_ALL);

        $feed = snippet('feed/rss', [
            'url'         => 'https://realtroll.de',
            'feedurl'     => 'https://realtroll.de/feeds/rss',
            'title'       => 'Feed',
            'titlefield'  => 'title',
            'datefield'   => 'date',
            'textfield'   => 'text',
            'modified'    => '',
            'items'       => $app->site()->children(),
        ], true);

        $this->assertStringContainsString('opener.png', $feed);
    }
}
