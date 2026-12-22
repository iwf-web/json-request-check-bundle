<?php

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

namespace IWFWeb\JsonRequestCheckBundle\DependencyInjection\Compiler;

use IWFWeb\JsonRequestCheckBundle\Check\JsonRequestCheckersChain;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Reference;

class JsonRequestCheckersPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        $chainDefinition = $this->findChainDefinition($container);
        $checkerIds = $this->collectJsonRequestCheckerIds($container);

        $this->appendToChain($chainDefinition, $checkerIds);
    }

    private function findChainDefinition(ContainerBuilder $container): Definition
    {
        if (!$container->hasDefinition(JsonRequestCheckersChain::class)) {
            throw new \LogicException(
                \sprintf('No definition found for %s', JsonRequestCheckersChain::class),
            );
        }

        return $container->getDefinition(JsonRequestCheckersChain::class);
    }

    /**
     * @return list<string>
     */
    private function collectJsonRequestCheckerIds(ContainerBuilder $container): array
    {
        $checkerIds = array_keys($container->findTaggedServiceIds('iwf.jsonRequestChecker'));
        if ($checkerIds === []) {
            throw new \LogicException('No checkers found');
        }

        return $checkerIds;
    }

    /**
     * @param list<string> $checkerIds
     */
    private function appendToChain(Definition $chainDefinition, array $checkerIds): void
    {
        foreach ($checkerIds as $id) {
            $chainDefinition->addMethodCall('addChecker', [new Reference($id)]);
        }
    }
}
