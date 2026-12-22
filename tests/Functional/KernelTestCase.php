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

use IWFWeb\JsonRequestCheckBundle\IWFJsonRequestCheckBundle;
use IWFWeb\JsonRequestCheckBundle\Tests\Fixtures\TestKernel;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Bundle\BundleInterface;

abstract class KernelTestCase extends TestCase
{
    private static ?string $cacheRoot = null;

    public static function tearDownAfterClass(): void
    {
        if (self::$cacheRoot !== null) {
            (new Filesystem())->remove(self::$cacheRoot);
            self::$cacheRoot = null;
        }
    }

    /**
     * Sends a request through a freshly booted test kernel and returns the response's status code.
     *
     * @param array<string, string>         $server      Server parameters on top of the content type and length
     * @param class-string<BundleInterface> $bundleClass
     */
    protected static function statusCode(
        string $path,
        string $content,
        string $method = 'POST',
        string $contentType = 'application/json',
        array $server = [],
        string $bundleClass = IWFJsonRequestCheckBundle::class,
    ): int {
        self::$cacheRoot ??= sys_get_temp_dir().'/json-request-check-bundle-tests-'.bin2hex(random_bytes(4));

        $kernel = new TestKernel(self::$cacheRoot, $bundleClass);
        $request = Request::create($path, $method, [], [], [], [
            'CONTENT_TYPE' => $contentType,
            'CONTENT_LENGTH' => (string) \strlen($content),
            'HTTP_CONTENT_LENGTH' => (string) \strlen($content),
            ...$server,
        ], $content);

        $statusCode = $kernel->handle($request)->getStatusCode();
        $kernel->shutdown();

        return $statusCode;
    }

    protected static function jsonOfSize(int $bytes): string
    {
        $envelope = \strlen('{"data":""}');

        return '{"data":"'.str_repeat('a', $bytes - $envelope).'"}';
    }
}
