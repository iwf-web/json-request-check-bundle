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

use IWFWeb\JsonRequestCheckBundle\Check\Checks\MaxContentLengthChecker;
use IWFWeb\JsonRequestCheckBundle\DependencyInjection\IWFJsonRequestCheckExtension;
use IWFWeb\JsonRequestCheckBundle\IWFWebJsonRequestCheckBundle;
use IWFWeb\JsonRequestCheckBundle\Provider\MaxContentLengthValueProvider;
use IWFWeb\JsonRequestCheckBundle\Tests\Fixtures\Controller\JsonController;
use IWFWeb\JsonRequestCheckBundle\Tests\Fixtures\LegacyIdDecorator;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\Compiler\PassConfig;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

/**
 * @internal
 */
final class LegacyServiceIdsPassTest extends TestCase
{
    private const LEGACY_PROVIDER = 'IWF\JsonRequestCheckBundle\Provider\MaxContentLengthValueProvider';

    public function testServiceReplacedUnderItsOldIdIsUsed(): void
    {
        $container = $this->compile(static function (ContainerBuilder $container): void {
            $container->register(self::LEGACY_PROVIDER, MaxContentLengthValueProvider::class)->setArguments(['$defaultMaxContentLength' => 77]);
        });

        self::assertSame(77, $this->getLimit($container));
    }

    public function testServiceAliasedUnderItsOldIdIsUsed(): void
    {
        $container = $this->compile(static function (ContainerBuilder $container): void {
            $container->register('app.checker', MaxContentLengthChecker::class)
                ->setArguments([new Reference(MaxContentLengthValueProvider::class)])
                ->addTag('iwf.jsonRequestChecker')
                ->setPublic(true)
            ;
            $container->setAlias('IWF\JsonRequestCheckBundle\Check\Checks\MaxContentLengthChecker', 'app.checker');
        });

        $reader = $container->get('test.reader');
        self::assertInstanceOf(\ArrayObject::class, $reader);
        self::assertSame($container->get('app.checker'), $reader[1]);
    }

    public function testServiceDecoratedUnderItsOldIdIsUsed(): void
    {
        $container = $this->compile(static function (ContainerBuilder $container): void {
            $container->register('app.provider', MaxContentLengthValueProvider::class)
                ->setArguments([[], 77])
                ->setDecoratedService(self::LEGACY_PROVIDER)
            ;
        });

        self::assertSame(77, $this->getLimit($container));
    }

    public function testServiceDecoratedByAttributeUnderItsOldIdIsUsed(): void
    {
        $container = $this->compile(static function (ContainerBuilder $container): void {
            $container->register(LegacyIdDecorator::class)->setAutowired(true);
        });

        self::assertSame(77, $this->getLimit($container));
    }

    public function testServiceDecoratedInACompilerPassUnderItsOldIdIsUsed(): void
    {
        $container = $this->compile(static function (ContainerBuilder $container): void {
            $container->addCompilerPass(new class implements CompilerPassInterface {
                public function process(ContainerBuilder $container): void
                {
                    $container->register('app.provider', MaxContentLengthValueProvider::class)
                        ->setArguments([[], 77])
                        ->setDecoratedService('IWF\JsonRequestCheckBundle\Provider\MaxContentLengthValueProvider')
                    ;
                }
            });
        });

        self::assertSame(77, $this->getLimit($container));
    }

    public function testServiceReplacedInACompilerPassKeepsTheRouteLimits(): void
    {
        $container = $this->compile(static function (ContainerBuilder $container): void {
            $container->register(JsonController::class)->addTag('controller.service_arguments');
            $container->addCompilerPass(new class implements CompilerPassInterface {
                public function process(ContainerBuilder $container): void
                {
                    $container->register('IWF\JsonRequestCheckBundle\Provider\MaxContentLengthValueProvider', MaxContentLengthValueProvider::class)
                        ->setArguments(['$defaultMaxContentLength' => 77])
                    ;
                }
            }, PassConfig::TYPE_BEFORE_OPTIMIZATION, 10);
        });

        self::assertSame(77, $this->getLimit($container));
        self::assertSame(100, $this->getLimit($container, JsonController::class.'::limited'));
    }

    public function testPublicServiceUnderItsOldIdStaysPublic(): void
    {
        $container = $this->compile(static function (ContainerBuilder $container): void {
            $container->register(self::LEGACY_PROVIDER, MaxContentLengthValueProvider::class)->setArguments([[], 77])->setPublic(true);
        });

        self::assertInstanceOf(MaxContentLengthValueProvider::class, $container->get(self::LEGACY_PROVIDER));
    }

    public function testServicesWithNumericIdsAreLeftAlone(): void
    {
        $container = $this->compile(static function (ContainerBuilder $container): void {
            $container->register('404', \ArrayObject::class)->setPublic(true);
            $container->setAlias('405', '404')->setPublic(true);
        }, 0);

        self::assertSame($container->get('404'), $container->get('405'));
    }

    /**
     * In its own process, because a class that another test has loaded does not report its deprecation again.
     */
    #[RunInSeparateProcess]
    public function testNothingIsReportedWhenTheOldIdsAreNotUsed(): void
    {
        self::assertSame(10240, $this->getLimit($this->compile(static function (): void {}, 0)));
    }

    /**
     * @param \Closure(ContainerBuilder): void $configureApp
     */
    private function compile(\Closure $configureApp, int $expectedDeprecations = 1): ContainerBuilder
    {
        $container = new ContainerBuilder();
        $container->registerExtension(new IWFJsonRequestCheckExtension());
        $container->loadFromExtension('iwf_json_request_check');
        (new IWFWebJsonRequestCheckBundle())->build($container);
        $configureApp($container);
        $container->register('test.reader', \ArrayObject::class)
            ->setArguments([[new Reference(MaxContentLengthValueProvider::class), new Reference(MaxContentLengthChecker::class)]])
            ->setPublic(true)
        ;

        $deprecations = [];
        set_error_handler(static function (int $level, string $message) use (&$deprecations): bool {
            $deprecations[] = $message;

            return true;
        }, E_USER_DEPRECATED);

        try {
            $container->compile();
        } finally {
            restore_error_handler();
        }

        self::assertCount($expectedDeprecations, $deprecations, implode("\n", $deprecations));

        return $container;
    }

    private function getLimit(ContainerBuilder $container, string $controller = 'App\Controller::action'): int
    {
        $reader = $container->get('test.reader');
        self::assertInstanceOf(\ArrayObject::class, $reader);
        self::assertInstanceOf(MaxContentLengthValueProvider::class, $reader[0]);

        return $reader[0]->getMaxContentLengthValue($controller);
    }
}
