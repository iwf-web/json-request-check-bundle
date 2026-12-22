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

use IWFWeb\JsonRequestCheckBundle\IWFWebJsonRequestCheckBundle;
use IWFWeb\JsonRequestCheckBundle\Tests\Fixtures\TestKernel;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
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
     * Sends a request through a freshly booted test kernel.
     *
     * @param array<string, string>         $server                  Server parameters on top of the content type and length
     * @param class-string<BundleInterface> $bundleClass
     * @param null|int                      $defaultMaxContentLength The bundle's `default_max_content_length`, if configured
     * @param bool                          $withLegacyController    Also load the controller that uses the deprecated attribute
     */
    protected static function send(
        string $path,
        string $content,
        string $method = 'POST',
        string $contentType = 'application/json',
        array $server = [],
        string $bundleClass = IWFWebJsonRequestCheckBundle::class,
        ?int $defaultMaxContentLength = null,
        bool $withLegacyController = false,
    ): Response {
        self::$cacheRoot ??= sys_get_temp_dir().'/json-request-check-bundle-tests-'.bin2hex(random_bytes(4));

        $kernel = new TestKernel(self::$cacheRoot, $bundleClass, $defaultMaxContentLength, $withLegacyController);
        $request = Request::create($path, $method, [], [], [], [
            'CONTENT_TYPE' => $contentType,
            'CONTENT_LENGTH' => (string) \strlen($content),
            ...$server,
        ], $content);

        $response = $kernel->handle($request);
        $kernel->shutdown();

        return $response;
    }

    /**
     * @param array<string, string>         $server
     * @param class-string<BundleInterface> $bundleClass
     */
    protected static function statusCode(
        string $path,
        string $content,
        string $method = 'POST',
        string $contentType = 'application/json',
        array $server = [],
        string $bundleClass = IWFWebJsonRequestCheckBundle::class,
        ?int $defaultMaxContentLength = null,
        bool $withLegacyController = false,
    ): int {
        return self::send($path, $content, $method, $contentType, $server, $bundleClass, $defaultMaxContentLength, $withLegacyController)->getStatusCode();
    }

    protected static function jsonOfSize(int $bytes): string
    {
        $envelope = \strlen('{"data":""}');

        return '{"data":"'.str_repeat('a', $bytes - $envelope).'"}';
    }
}
