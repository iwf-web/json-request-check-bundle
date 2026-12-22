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

namespace IWFWeb\JsonRequestCheckBundle\DependencyInjection\Compiler;

use IWF\JsonRequestCheckBundle\Attribute\JsonRequestCheck as LegacyJsonRequestCheck;
use IWFWeb\JsonRequestCheckBundle\Attribute\JsonRequestCheck;
use IWFWeb\JsonRequestCheckBundle\EventSubscriber\JsonRequestCheckSubscriber;
use IWFWeb\JsonRequestCheckBundle\Provider\MaxContentLengthValueProvider;
use ReflectionClass;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Exception\ServiceNotFoundException;

/**
 * CompilerPass to collect all controllers with JsonRequestCheck attributes.
 * Scans all registered controllers and collects JsonRequestCheck attribute settings
 * to make them available for runtime processing.
 */
final class MaxContentLengthValuePass implements CompilerPassInterface
{
    /** Set by the bundle on every autoconfigured service that uses the attribute */
    public const CONTROLLER_TAG = 'iwf.json_request_check.controller';

    private const SYMFONY_CONTROLLER_TAG = 'controller.service_arguments';

    /**
     * Processes the compiler pass to collect all JsonRequestCheck attribute values
     * and provide them to the JsonRequestCheckMaxContentLengthValueProvider.
     *
     * @throws \LogicException                               If the JsonRequestCheckSubscriber is not registered
     * @throws \ReflectionException|ServiceNotFoundException If a required service cannot be found
     */
    public function process(ContainerBuilder $container): void
    {
        $this->validateRequiredServices($container);

        $jsonRequestCheckClassMap = $this->collectJsonRequestCheckAttributes($container);

        $this->registerClassMap($container, $jsonRequestCheckClassMap);
    }

    /**
     * Checks if all required services are registered in the container.
     *
     * @throws \LogicException If a required service is missing
     */
    private function validateRequiredServices(ContainerBuilder $container): void
    {
        if (!$container->hasDefinition(JsonRequestCheckSubscriber::class)) {
            throw new \LogicException(
                \sprintf('No definition found for %s', JsonRequestCheckSubscriber::class),
            );
        }
    }

    /**
     * Collects all JsonRequestCheck attribute settings from registered controllers.
     *
     * @return array<string, int> Map of class::method, service ID::method and alias::method to maximum content length value
     *
     * @throws \ReflectionException|ServiceNotFoundException If a service cannot be found
     */
    private function collectJsonRequestCheckAttributes(ContainerBuilder $container): array
    {
        $jsonRequestCheckClassMap = [];
        $aliases = $this->getAliasesByServiceId($container);
        $controllerIds = array_unique([
            ...array_keys($container->findTaggedServiceIds(self::SYMFONY_CONTROLLER_TAG)),
            ...array_keys($container->findTaggedServiceIds(self::CONTROLLER_TAG)),
        ]);

        foreach ($controllerIds as $controllerId) {
            $controllerId = (string) $controllerId; // PHP turns numeric IDs into integers
            $className = $container->getDefinition($controllerId)->getClass();

            if ($className === null) {
                continue;
            }

            $reflClass = $container->getReflectionClass($className);

            if (!$reflClass instanceof \ReflectionClass) {
                continue;
            }

            // A route can name its controller by class, by service ID or by an alias of it.
            foreach (array_unique([$className, $controllerId, ...$aliases[$controllerId] ?? []]) as $controllerName) {
                $this->processClassMethods($reflClass, $controllerName, $jsonRequestCheckClassMap);
            }
        }

        return $jsonRequestCheckClassMap;
    }

    /**
     * @return array<list<string>>
     */
    private function getAliasesByServiceId(ContainerBuilder $container): array
    {
        $aliases = [];

        foreach (array_keys($container->getAliases()) as $alias) {
            $serviceId = $alias = (string) $alias;
            $visited = [];

            // Symfony reports aliases that point at each other later
            while ($container->hasAlias($serviceId) && !isset($visited[$serviceId])) {
                $visited[$serviceId] = true;
                $serviceId = (string) $container->getAlias($serviceId);
            }

            $aliases[$serviceId][] = $alias;
        }

        return $aliases;
    }

    /**
     * Processes the methods of a controller class to find JsonRequestCheck attributes.
     *
     * @param \ReflectionClass<object> $reflClass                The ReflectionClass instance of the controller class
     * @param string                   $controllerName           The class name or service ID of the controller
     * @param array<string, int>       $jsonRequestCheckClassMap The map of controller to content length
     *
     * @throws ServiceNotFoundException If a service cannot be found
     */
    private function processClassMethods(
        \ReflectionClass $reflClass,
        string $controllerName,
        array &$jsonRequestCheckClassMap,
    ): void {
        $publicNonStaticMethods = $reflClass->getMethods(\ReflectionMethod::IS_PUBLIC | ~\ReflectionMethod::IS_STATIC);

        foreach ($publicNonStaticMethods as $reflMethod) {
            $attributes = [
                ...$reflMethod->getAttributes(JsonRequestCheck::class),
                ...$reflMethod->getAttributes(LegacyJsonRequestCheck::class), // TODO: Remove in v2.0
            ];

            if (empty($attributes)) {
                continue;
            }

            $this->addMethodConfigToClassMap($attributes[0], $controllerName, $reflMethod->getName(), $jsonRequestCheckClassMap);
        }
    }

    /**
     * Adds the method configuration to the class map.
     *
     * @param \ReflectionAttribute<JsonRequestCheck|LegacyJsonRequestCheck> $attribute                The JsonRequestCheck attribute
     * @param string                                                        $controllerName           The class name or service ID of the controller
     * @param string                                                        $methodName               The method name
     * @param array<string, int>                                            $jsonRequestCheckClassMap The map of controller to content length
     *
     * @throws ServiceNotFoundException If a service cannot be found
     */
    private function addMethodConfigToClassMap(
        \ReflectionAttribute $attribute,
        string $controllerName,
        string $methodName,
        array &$jsonRequestCheckClassMap,
    ): void {
        try {
            $classMapKey = \sprintf('%s::%s', $controllerName, $methodName);
            $attributeInstance = $attribute->newInstance();

            if ($attributeInstance instanceof LegacyJsonRequestCheck) {
                $attributeInstance = $attributeInstance->toCurrent();
            }

            $jsonRequestCheckClassMap[$classMapKey] = $attributeInstance->getMaxJsonContentSize();
        } catch (ServiceNotFoundException $e) {
            $this->throwServiceNotFoundException($e, $classMapKey);
        } catch (\Exception $e) {
            throw new \RuntimeException(
                \sprintf('Error processing JsonRequestCheck attribute for %s: %s', $classMapKey, $e->getMessage()),
                0,
                $e,
            );
        }
    }

    /**
     * Registers the class map in the container.
     *
     * @param array<string, int> $jsonRequestCheckClassMap The map of controller to content length
     */
    private function registerClassMap(ContainerBuilder $container, array $jsonRequestCheckClassMap): void
    {
        $container->getDefinition(MaxContentLengthValueProvider::class)
            ->setArgument('$jsonRequestCheckClassMap', $jsonRequestCheckClassMap)
        ;
    }

    /**
     * Throws an enhanced ServiceNotFoundException with additional context.
     *
     * @throws ServiceNotFoundException
     */
    private function throwServiceNotFoundException(ServiceNotFoundException $e, string $calledFrom): never
    {
        throw new ServiceNotFoundException(
            id: $e->getId(),
            msg: $e->getMessage().' '.\sprintf('Called from %s ', $calledFrom),
        );
    }
}
