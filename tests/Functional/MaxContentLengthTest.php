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

/**
 * @internal
 */
final class MaxContentLengthTest extends KernelTestCase
{
    public function testBodyWithinTheRouteLimitPasses(): void
    {
        self::assertSame(200, self::statusCode('/limited', self::jsonOfSize(100)));
    }

    public function testBodyOverTheRouteLimitIsRejected(): void
    {
        self::assertSame(413, self::statusCode('/limited', self::jsonOfSize(101)));
    }

    public function testRouteWithoutAttributeUsesTheDefaultLimit(): void
    {
        self::assertSame(200, self::statusCode('/default', self::jsonOfSize(10240)));
        self::assertSame(413, self::statusCode('/default', self::jsonOfSize(10241)));
    }

    public function testDeclaredLengthThatDoesNotMatchTheBodyIsRejected(): void
    {
        $response = self::send('/limited', self::jsonOfSize(50), server: ['CONTENT_LENGTH' => '10']);

        self::assertSame(400, $response->getStatusCode());
        self::assertSame(
            '{"error":"Content-Length header does not match actual content length"}',
            $response->getContent(),
        );
    }

    public function testBodyThatIsNotJsonIsNotChecked(): void
    {
        $form = 'data='.str_repeat('a', 500);

        self::assertSame(200, self::statusCode('/limited', $form, contentType: 'application/x-www-form-urlencoded'));
    }

    public function testRequestThatIsNotPostIsNotChecked(): void
    {
        self::assertSame(200, self::statusCode('/default', self::jsonOfSize(20000), method: 'PUT'));
        self::assertSame(200, self::statusCode('/default', self::jsonOfSize(20000), method: 'PATCH'));
    }
}
