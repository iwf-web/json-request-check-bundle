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
 * Symfony Flex derives this name from the namespace; under another name it does not enable the bundle on install.
 */
class JsonRequestCheckBundle extends Bundle
{
    public function __construct()
    {
        // The name from before 1.2, for "@IWFJsonRequestCheckBundle/..." and Kernel::getBundle()
        // TODO: Remove in v2.0
        $this->name = 'IWFJsonRequestCheckBundle';
    }

    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        // Before Symfony resolves classes, autoconfiguration and decoration
        $container->addCompilerPass(new LegacyServiceIdsPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, 1000);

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
