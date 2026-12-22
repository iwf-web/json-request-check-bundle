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

use IWF\JsonRequestCheckBundle\IWFJsonRequestCheckBundle;
use IWFWeb\JsonRequestCheckBundle\Check\JsonRequestCheckersChain;
use IWFWeb\JsonRequestCheckBundle\IWFWebJsonRequestCheckBundle;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\BundleInterface;

/**
 * @internal
 */
final class BundleClassNameTest extends TestCase
{
    /**
     * Symfony Flex enables a bundle on install only if it can derive the class name from the namespace.
     */
    public function testSymfonyFlexFindsTheBundleClass(): void
    {
        $composer = json_decode((string) file_get_contents(\dirname(__DIR__, 2).'/composer.json'), true, flags: JSON_THROW_ON_ERROR);
        self::assertIsArray($composer);
        self::assertIsArray($composer['autoload']);
        self::assertIsArray($composer['autoload']['psr-4']);

        $namespace = (string) array_key_first($composer['autoload']['psr-4']);
        $class = $namespace.str_replace('\\', '', $namespace);

        self::assertTrue(is_subclass_of($class, BundleInterface::class), \sprintf('"%s" is not a bundle.', $class));
    }

    public function testOldBundleClassKeepsItsNameAndPath(): void
    {
        $bundle = $this->createLegacyBundle();

        self::assertSame('IWFJsonRequestCheckBundle', $bundle->getName());
        self::assertSame((new IWFWebJsonRequestCheckBundle())->getPath(), $bundle->getPath());
    }

    /**
     * "composer recipes:install" adds the new class to an app that still has the old one.
     */
    public function testBothBundleClassesCanBeRegistered(): void
    {
        $container = new ContainerBuilder();
        $bundles = [$this->createLegacyBundle(), new IWFWebJsonRequestCheckBundle()];

        foreach ($bundles as $bundle) {
            $container->registerExtension($bundle->getContainerExtension());
            $bundle->build($container);
        }

        $container->loadFromExtension('iwf_json_request_check');
        $container->addCompilerPass(new class implements CompilerPassInterface {
            public function process(ContainerBuilder $container): void
            {
                $container->getDefinition(JsonRequestCheckersChain::class)->setPublic(true);
            }
        });
        $container->compile();

        self::assertNotSame($bundles[0]->getName(), $bundles[1]->getName());
        self::assertCount(1, $container->getDefinition(JsonRequestCheckersChain::class)->getMethodCalls());
    }

    private function createLegacyBundle(): IWFWebJsonRequestCheckBundle
    {
        set_error_handler(static fn (): bool => true, E_USER_DEPRECATED);

        try {
            return new IWFJsonRequestCheckBundle();
        } finally {
            restore_error_handler();
        }
    }
}
