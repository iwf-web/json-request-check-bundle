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

use IWFWeb\JsonRequestCheckBundle\DependencyInjection\IWFJsonRequestCheckExtension;
use IWFWeb\JsonRequestCheckBundle\IWFWebJsonRequestCheckBundle;
use IWFWeb\JsonRequestCheckBundle\Provider\MaxContentLengthValueProvider;
use IWFWeb\JsonRequestCheckBundle\Tests\Fixtures\Controller\JsonController;
use IWFWeb\JsonRequestCheckBundle\Tests\Fixtures\LegacyController\LegacyJsonController;
use IWFWeb\JsonRequestCheckBundle\Tests\Fixtures\MisplacedAttributeController;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Exception\ServiceCircularReferenceException;

/**
 * @internal
 */
final class MaxContentLengthValuePassTest extends TestCase
{
    /**
     * @param class-string $controller
     */
    #[TestWith([JsonController::class], 'attribute')]
    #[TestWith([LegacyJsonController::class], 'attribute from before 1.2')]
    public function testLimitAppliesToAControllerThatSymfonyDoesNotTag(string $controller): void
    {
        $limits = $this->compileLimits(static function (ContainerBuilder $container) use ($controller): void {
            $container->register($controller)->setAutoconfigured(true);
        });

        self::assertSame(100, $limits[$controller.'::limited'] ?? null);
    }

    /**
     * The attribute belongs on a method; on the class it has never had an effect, but must not break the container.
     */
    public function testAttributeOnTheClassIsIgnored(): void
    {
        $limits = $this->compileLimits(static function (ContainerBuilder $container): void {
            $container->register(MisplacedAttributeController::class)->setAutoconfigured(true);
        });

        self::assertSame([], $limits);
    }

    public function testLimitAppliesToAliasesOfTheController(): void
    {
        $limits = $this->compileLimits(static function (ContainerBuilder $container): void {
            $container->register('app.controller', JsonController::class)->addTag('controller.service_arguments');
            $container->setAlias('app.alias', 'app.controller');
            $container->setAlias('app.alias_of_alias', 'app.alias');
        });

        self::assertSame(100, $limits['app.controller::limited'] ?? null);
        self::assertSame(100, $limits['app.alias::limited'] ?? null);
        self::assertSame(100, $limits['app.alias_of_alias::limited'] ?? null);
    }

    public function testLimitAppliesToAControllerWithANumericId(): void
    {
        $limits = $this->compileLimits(static function (ContainerBuilder $container): void {
            $container->register('404', JsonController::class)->addTag('controller.service_arguments');
        });

        self::assertSame(100, $limits['404::limited'] ?? null);
    }

    public function testAliasesThatPointAtEachOtherAreReportedBySymfony(): void
    {
        $this->expectException(ServiceCircularReferenceException::class);

        $this->compileLimits(static function (ContainerBuilder $container): void {
            $container->setAlias('app.a', 'app.b')->setPublic(true);
            $container->setAlias('app.b', 'app.a')->setPublic(true);
        });
    }

    /**
     * @param \Closure(ContainerBuilder): void $configureApp
     *
     * @return array<mixed>
     */
    private function compileLimits(\Closure $configureApp): array
    {
        $container = new ContainerBuilder();
        $container->registerExtension(new IWFJsonRequestCheckExtension());
        $container->loadFromExtension('iwf_json_request_check');
        (new IWFWebJsonRequestCheckBundle())->build($container);
        $container->setAlias('test.provider', MaxContentLengthValueProvider::class)->setPublic(true);
        $configureApp($container);

        set_error_handler(static fn (): bool => true, E_USER_DEPRECATED);

        try {
            $container->compile();
        } finally {
            restore_error_handler();
        }

        $limits = $container->findDefinition('test.provider')->getArgument(0);
        self::assertIsArray($limits);

        return $limits;
    }
}
