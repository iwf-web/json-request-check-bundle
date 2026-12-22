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

use IWFWeb\JsonRequestCheckBundle\Exception\ContentLengthMismatchException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class ContentLengthMismatchExceptionTest extends TestCase
{
    /**
     * @param \Closure(\Throwable): ContentLengthMismatchException $create
     */
    #[DataProvider('provideArgumentsOf11StillWorkCases')]
    public function testArgumentsOf11StillWork(\Closure $create): void
    {
        $previous = new \RuntimeException('previous');
        set_error_handler(static fn (): bool => true, E_USER_DEPRECATED);

        try {
            $exception = $create($previous);
        } finally {
            restore_error_handler();
        }

        self::assertSame(400, $exception->getStatusCode());
        self::assertSame('mismatch', $exception->getMessage());
        self::assertSame($previous, $exception->getPrevious());
        self::assertSame(['X-Test' => '1'], $exception->getHeaders());
        self::assertSame(7, $exception->getCode());
        self::assertSame([], $exception->getErrorContext());
    }

    /**
     * @return iterable<string, array{\Closure(\Throwable): ContentLengthMismatchException}>
     */
    public static function provideArgumentsOf11StillWorkCases(): iterable
    {
        yield 'positional' => [static fn (\Throwable $e) => new ContentLengthMismatchException('mismatch', $e, ['X-Test' => '1'], 7)];

        yield 'named' => [static fn (\Throwable $e) => new ContentLengthMismatchException(message: 'mismatch', previous: $e, headers: ['X-Test' => '1'], code: 7)];

        yield 'mixed' => [static fn (\Throwable $e) => new ContentLengthMismatchException('mismatch', $e, headers: ['X-Test' => '1'], code: 7)];
    }

    public function testCurrentArguments(): void
    {
        $previous = new \RuntimeException('previous');
        $exception = new ContentLengthMismatchException(null, ['key' => 'value'], $previous);

        self::assertSame('Content-Length header does not match actual content length', $exception->getMessage());
        self::assertSame(['key' => 'value'], $exception->getErrorContext());
        self::assertSame($previous, $exception->getPrevious());
    }
}
