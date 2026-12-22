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

namespace IWFWeb\JsonRequestCheckBundle\Tests\Unit;

use IWFWeb\JsonRequestCheckBundle\EventSubscriber\JsonRequestValidationExceptionSubscriber;
use IWFWeb\JsonRequestCheckBundle\Exception\ContentLengthMismatchException;
use IWFWeb\JsonRequestCheckBundle\Exception\PayloadTooLargeException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;

/**
 * @internal
 */
final class JsonRequestValidationExceptionSubscriberTest extends TestCase
{
    #[DataProvider('provideHeadersOfTheExceptionReachTheResponseCases')]
    public function testHeadersOfTheExceptionReachTheResponse(\Throwable $exception, int $expectedStatusCode): void
    {
        $event = new ExceptionEvent(
            self::createStub(HttpKernelInterface::class),
            Request::create('/', 'POST'),
            HttpKernelInterface::MAIN_REQUEST,
            $exception,
        );

        (new JsonRequestValidationExceptionSubscriber())->onKernelException($event);

        self::assertSame($expectedStatusCode, $event->getResponse()?->getStatusCode());
        self::assertSame('1', $event->getResponse()->headers->get('X-Test'));
    }

    /**
     * @return iterable<string, array{\Throwable, int}>
     */
    public static function provideHeadersOfTheExceptionReachTheResponseCases(): iterable
    {
        yield 'content length mismatch' => [new ContentLengthMismatchException(headers: ['X-Test' => '1']), 400];
        yield 'payload too large' => [new PayloadTooLargeException(headers: ['X-Test' => '1']), 413];
    }
}
