<?php declare(strict_types=1);

/**
 * JSON Request Check Bundle
 *
 * @package   JsonRequestCheckBundle
 * @author    IWF Web Solutions <web-solutions@iwf.ch>
 * @copyright Copyright (c) 2024-2026 IWF Web Solutions <web-solutions@iwf.ch>
 * @license   https://github.com/iwf-web/json-request-check-bundle/blob/main/LICENSE.txt MIT License
 * @link      https://github.com/iwf-web/json-request-check-bundle
 */

namespace IWFWeb\JsonRequestCheckBundle\Tests\Functional;

use PHPUnit\Framework\Attributes\TestWith;

/**
 * The kinds of requests a browser application sends.
 *
 * @internal
 */
final class RequestTypesTest extends KernelTestCase
{
    /**
     * A fetch() with a JSON string as body and no Content-Type header goes out as text/plain.
     */
    public function testJsonSentAsPlainTextIsChecked(): void
    {
        $contentType = 'text/plain;charset=UTF-8';

        self::assertSame(200, self::statusCode('/limited', self::jsonOfSize(100), contentType: $contentType));
        self::assertSame(413, self::statusCode('/limited', self::jsonOfSize(101), contentType: $contentType));
    }

    public function testPlainTextThatIsNotJsonIsNotChecked(): void
    {
        self::assertSame(200, self::statusCode('/limited', str_repeat('a', 500), contentType: 'text/plain;charset=UTF-8'));
    }

    public function testJsonWithCharsetIsChecked(): void
    {
        self::assertSame(413, self::statusCode('/limited', self::jsonOfSize(101), contentType: 'application/json; charset=utf-8'));
    }

    /**
     * json_decode() skips leading whitespace, so it must not hide the JSON from the check.
     */
    public function testLeadingWhitespaceDoesNotSkipTheCheck(): void
    {
        self::assertSame(413, self::statusCode('/limited', " \t\r\n".self::jsonOfSize(101), contentType: 'text/plain'));
    }

    #[TestWith(['application/JSON'])]
    #[TestWith(['Text/Plain'])]
    public function testContentTypeIsCaseInsensitive(string $contentType): void
    {
        self::assertSame(413, self::statusCode('/limited', self::jsonOfSize(101), contentType: $contentType));
    }

    public function testMultipartUploadIsNotChecked(): void
    {
        $body = "--boundary\r\nContent-Disposition: form-data; name=\"file\"; filename=\"a.txt\"\r\n\r\n"
            .str_repeat('a', 500)."\r\n--boundary--\r\n";

        self::assertSame(200, self::statusCode('/limited', $body, contentType: 'multipart/form-data; boundary=boundary'));
    }

    /**
     * PHP leaves the raw body of an upload empty, so checking it would always end in a mismatch.
     */
    public function testBoundaryThatContainsJsonDoesNotMakeAnUploadJson(): void
    {
        self::assertSame(200, self::statusCode('/limited', '', contentType: 'multipart/form-data; boundary=----WebKitFormBoundaryabcdjSoNefgh1234', server: ['CONTENT_LENGTH' => '500']));
        self::assertSame(200, self::statusCode('/limited', str_repeat('a', 500), contentType: 'multipart/related; type="application/json"; boundary=b'));
    }

    public function testConfiguredDefaultLimitAppliesToRoutesWithoutAttribute(): void
    {
        self::assertSame(200, self::statusCode('/default', self::jsonOfSize(2000), defaultMaxContentLength: 2000));
        self::assertSame(413, self::statusCode('/default', self::jsonOfSize(2001), defaultMaxContentLength: 2000));
    }

    public function testConfiguredDefaultLimitDoesNotOverrideTheAttribute(): void
    {
        self::assertSame(413, self::statusCode('/limited', self::jsonOfSize(101), defaultMaxContentLength: 2000));
    }
}
