<?php

declare(strict_types = 1);

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\Attributes\Test;

#[CoversNothing]
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class CommentRoutesTest extends KirbyTestCase
{
    #[Test]
    public function serves_a_csrf_token_with_no_store_caching(): void
    {
        $response = self::bootApp()->router()->call('kommentare/token', 'GET');

        $this->assertSame('no-store', $response->header('Cache-Control'));
        $this->assertArrayHasKey('csrf', json_decode($response->body(), true));
    }
}
