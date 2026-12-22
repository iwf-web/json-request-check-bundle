<?php
/*
 * This file is part of the IWFJsonRequestCheckBundle package.
 *
 * (c) IWF AG / IWF Web Solutions <info@iwf.ch>
 * Author: Nick Steinwand <n.steinwand@iwf.ch>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

/**
 * JSON Request Check Bundle
 *
 * @package   JsonRequestCheckBundle
 * @author    IWF Web Solutions <web-solutions@iwf.ch>
 * @copyright Copyright (c) 2024-2026 IWF Web Solutions <web-solutions@iwf.ch>
 * @license   https://github.com/iwf-web/json-request-check-bundle/blob/main/LICENSE.txt MIT License
 * @link      https://github.com/iwf-web/json-request-check-bundle
 */

namespace IWFWeb\JsonRequestCheckBundle;

use IWFWeb\JsonRequestCheckBundle\DependencyInjection\Compiler\JsonRequestCheckersPass;
use IWFWeb\JsonRequestCheckBundle\DependencyInjection\Compiler\LegacyServiceIdsPass;
use IWFWeb\JsonRequestCheckBundle\DependencyInjection\Compiler\MaxContentLengthValuePass;
use IWFWeb\JsonRequestCheckBundle\DependencyInjection\IWFJsonRequestCheckExtension;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\Compiler\PassConfig;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\HttpKernel\Bundle\Bundle;

/**
 * Named by Symfony's rule for bundles, vendor and package. Symfony Flex derives this name from the namespace; under
 * another one it does not enable the bundle on install.
 */
class IWFWebJsonRequestCheckBundle extends Bundle
{
    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        foreach ($container->getCompilerPassConfig()->getBeforeOptimizationPasses() as $pass) {
            if ($pass instanceof LegacyServiceIdsPass) {
                return; // Already built: Flex can register this class next to the one from before 1.2
            }
        }

        // After Symfony has read attributes such as #[AsDecorator], and again after the passes of the app
        $container->addCompilerPass(new LegacyServiceIdsPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, 50);
        $container->addCompilerPass(new LegacyServiceIdsPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, -1000);

        $this->addCompilerPasses($container, [
            new MaxContentLengthValuePass(),
            new JsonRequestCheckersPass(),
        ]);
    }

    public function getContainerExtension(): ExtensionInterface
    {
        return new IWFJsonRequestCheckExtension();
    }

    /**
     * @param array<CompilerPassInterface> $compilerPasses
     */
    public function addCompilerPasses(ContainerBuilder $container, array $compilerPasses): void
    {
        foreach ($compilerPasses as $compilerPass) {
            $container->addCompilerPass($compilerPass);
        }
    }
}
