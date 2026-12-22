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

namespace IWFWeb\JsonRequestCheckBundle\Tests\Fixtures;

use IWFWeb\JsonRequestCheckBundle\IWFWebJsonRequestCheckBundle;
use IWFWeb\JsonRequestCheckBundle\Tests\Fixtures\Controller\JsonController;
use IWFWeb\JsonRequestCheckBundle\Tests\Fixtures\LegacyController\LegacyJsonController;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\BundleInterface;
use Symfony\Component\HttpKernel\Kernel;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

final class TestKernel extends Kernel
{
    use MicroKernelTrait;

    /**
     * @param class-string<BundleInterface> $bundleClass
     */
    public function __construct(
        private readonly string $cacheRoot,
        private readonly string $bundleClass = IWFWebJsonRequestCheckBundle::class,
        private readonly ?int $defaultMaxContentLength = null,
        private readonly bool $withLegacyController = false,
    ) {
        parent::__construct('test', false);
    }

    public function registerBundles(): iterable
    {
        yield new FrameworkBundle();
        yield new ($this->bundleClass)();
    }

    public function getProjectDir(): string
    {
        return __DIR__;
    }

    public function getCacheDir(): string
    {
        return $this->cacheRoot.'/'.$this->variant().'/cache';
    }

    public function getLogDir(): string
    {
        return $this->cacheRoot.'/'.$this->variant().'/log';
    }

    protected function configureContainer(ContainerConfigurator $container): void
    {
        $container->extension('framework', [
            'secret' => 'test',
            'test' => true,
            'http_method_override' => false,
            'handle_all_throwables' => true,
            'php_errors' => ['log' => true],
        ]);

        if ($this->defaultMaxContentLength !== null) {
            $container->extension('iwf_json_request_check', [
                'default_max_content_length' => $this->defaultMaxContentLength,
            ]);
        }

        foreach ($this->controllerDirectories() as $directory) {
            $container->services()
                ->load(__NAMESPACE__.'\\'.$directory.'\\', __DIR__.'/'.$directory.'/')
                ->autowire()
                ->autoconfigure()
                ->tag('controller.service_arguments')
            ;
        }

        $container->services()
            ->set('test.json_controller', JsonController::class)
            ->tag('controller.service_arguments')
        ;
    }

    protected function configureRoutes(RoutingConfigurator $routes): void
    {
        // Defined here, because the namespace of the Route attribute depends on the Symfony version
        $routes->add('limited', '/limited')->controller(JsonController::class.'::limited')->methods(['POST']);
        $routes->add('default', '/default')->controller(JsonController::class.'::default')->methods(['POST', 'PUT', 'PATCH']);
        $routes->add('limited_array', '/limited-array')->controller([JsonController::class, 'limited'])->methods(['POST']);
        $routes->add('limited_service', '/limited-service')->controller('test.json_controller::limited')->methods(['POST']);

        if ($this->withLegacyController) {
            $routes->add('legacy_limited', '/legacy-limited')->controller(LegacyJsonController::class.'::limited')->methods(['POST']);
            $routes->add('legacy_checker', '/legacy-checker')->controller(LegacyJsonController::class.'::checker')->methods(['GET']);
            $routes->add('legacy_provider', '/legacy-provider')->controller(LegacyJsonController::class.'::provider')->methods(['GET']);
        }
    }

    /**
     * @return list<string>
     */
    private function controllerDirectories(): array
    {
        return $this->withLegacyController ? ['Controller', 'LegacyController'] : ['Controller'];
    }

    private function variant(): string
    {
        return md5($this->bundleClass.'|'.$this->defaultMaxContentLength.'|'.(int) $this->withLegacyController);
    }
}
