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

use IWFWeb\JsonRequestCheckBundle\JsonRequestCheckBundle;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\Bundle\BundleInterface;

/**
 * @internal
 */
final class BundleClassNameTest extends TestCase
{
    /**
     * Symfony Flex enables a bundle on install only if its class is named after the last part of the namespace.
     */
    public function testSymfonyFlexFindsTheBundleClass(): void
    {
        $composer = json_decode((string) file_get_contents(\dirname(__DIR__, 2).'/composer.json'), true, flags: JSON_THROW_ON_ERROR);
        self::assertIsArray($composer);
        self::assertIsArray($composer['autoload']);
        self::assertIsArray($composer['autoload']['psr-4']);

        $namespace = (string) array_key_first($composer['autoload']['psr-4']);
        $class = $namespace.basename(str_replace('\\', '/', $namespace));

        self::assertTrue(is_subclass_of($class, BundleInterface::class), \sprintf('"%s" is not a bundle.', $class));
    }

    public function testBundleKeepsItsNameOf11(): void
    {
        self::assertSame('IWFJsonRequestCheckBundle', (new JsonRequestCheckBundle())->getName());
    }
}
