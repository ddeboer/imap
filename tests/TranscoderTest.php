<?php

declare(strict_types=1);

namespace Ddeboer\Imap\Tests;

use Ddeboer\Imap\Message\Transcoder;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Transcoder::class)]
final class TranscoderTest extends TestCase
{
    public function testLegacyAsciiCharset(): void
    {
        self::assertSame('Hello', Transcoder::decode('Hello', 'us=ascii'));
        self::assertSame('Hello', Transcoder::decode('Hello', 'US=ASCII'));
    }
}
